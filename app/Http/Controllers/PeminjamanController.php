<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePeminjamanRequest;
use App\Models\Aset;
use App\Models\Peminjaman;
use App\Models\Perawatan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PeminjamanController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->input('search');
        $status = $request->input('status');
        $user = Auth::user();

        $peminjamans = Peminjaman::with(['aset.kategori', 'peminjam', 'penyetuju'])
            ->when($user->role === 'peminjam', fn ($q) => $q->where('user_id', $user->id))
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('kode_peminjaman', 'like', "%{$search}%")
                      ->orWhereHas('aset', fn ($qa) => $qa->where('nama_aset', 'like', "%{$search}%"))
                      ->orWhereHas('peminjam', fn ($qp) => $qp->where('name', 'like', "%{$search}%"));
                });
            })
            ->when($status, fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(8)
            ->withQueryString();

        return view('peminjaman.index', compact('peminjamans', 'search', 'status'));
    }

    public function create(Request $request): View
    {
        $asets = Aset::with('lokasi')
            ->where('status', 'tersedia')
            ->where('kondisi', '!=', 'rusak_berat')
            ->orderBy('nama_aset')
            ->get();

        $selectedAsetId = $request->input('aset_id');

        return view('peminjaman.create', compact('asets', 'selectedAsetId'));
    }

    public function store(StorePeminjamanRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated) {
            $aset = Aset::where('id', $validated['aset_id'])->lockForUpdate()->firstOrFail();

            // Aturan Bisnis: aset berstatus dipinjam/rusak/perawatan tidak dapat dipinjam
            if ($aset->status !== 'tersedia' || in_array($aset->status, ['dipinjam', 'rusak', 'perawatan'], true)) {
                throw ValidationException::withMessages([
                    'aset_id' => "Aset {$aset->nama_aset} tidak dapat dipinjam karena berstatus {$aset->status}.",
                ]);
            }

            Peminjaman::create([
                'kode_peminjaman' => 'PJM-'.now()->format('Ymd').'-'.strtoupper(Str::random(4)),
                'aset_id' => $aset->id,
                'user_id' => Auth::id(),
                'tanggal_pinjam' => $validated['tanggal_pinjam'],
                'tanggal_kembali_rencana' => $validated['tanggal_kembali_rencana'],
                'keperluan' => $validated['keperluan'],
                'status' => 'menunggu',
            ]);
        });

        return redirect()->route('peminjaman.index')
            ->with('success', 'Pengajuan peminjaman berhasil dikirim dan menunggu persetujuan Admin.');
    }

    public function show(Peminjaman $peminjaman): View
    {
        if (Auth::user()->role === 'peminjam' && $peminjaman->user_id !== Auth::id()) {
            abort(403, 'Anda tidak berhak melihat detail peminjaman milik pengguna lain.');
        }

        $peminjaman->load(['aset.kategori', 'aset.lokasi', 'peminjam', 'penyetuju']);

        return view('peminjaman.show', compact('peminjaman'));
    }

    public function edit(Peminjaman $peminjaman): View
    {
        if (Auth::user()->role === 'peminjam' && $peminjaman->user_id !== Auth::id()) {
            abort(403, 'Anda tidak berhak mengubah peminjaman ini.');
        }

        if ($peminjaman->status !== 'menunggu') {
            abort(403, 'Peminjaman yang sudah diproses tidak dapat diubah.');
        }

        $asets = Aset::where('status', 'tersedia')->orWhere('id', $peminjaman->aset_id)->get();

        return view('peminjaman.edit', compact('peminjaman', 'asets'));
    }

    public function update(StorePeminjamanRequest $request, Peminjaman $peminjaman): RedirectResponse
    {
        if (Auth::user()->role === 'peminjam' && $peminjaman->user_id !== Auth::id()) {
            abort(403);
        }

        if ($peminjaman->status !== 'menunggu') {
            return back()->with('error', 'Peminjaman yang sudah diproses tidak dapat diubah.');
        }

        $validated = $request->validated();

        DB::transaction(function () use ($peminjaman, $validated) {
            $aset = Aset::where('id', $validated['aset_id'])->lockForUpdate()->firstOrFail();

            if ($aset->status !== 'tersedia') {
                throw ValidationException::withMessages([
                    'aset_id' => "Aset {$aset->nama_aset} tidak tersedia (status: {$aset->status}).",
                ]);
            }

            $peminjaman->update([
                'aset_id' => $aset->id,
                'tanggal_pinjam' => $validated['tanggal_pinjam'],
                'tanggal_kembali_rencana' => $validated['tanggal_kembali_rencana'],
                'keperluan' => $validated['keperluan'],
            ]);
        });

        return redirect()->route('peminjaman.index')->with('success', 'Data pengajuan peminjaman berhasil diperbarui.');
    }

    public function destroy(Peminjaman $peminjaman): RedirectResponse
    {
        $user = Auth::user();
        if ($user->role === 'peminjam' && ($peminjaman->user_id !== $user->id || $peminjaman->status !== 'menunggu')) {
            abort(403, 'Anda hanya dapat membatalkan pengajuan milik sendiri yang masih menunggu persetujuan.');
        }

        DB::transaction(function () use ($peminjaman) {
            if ($peminjaman->status === 'disetujui') {
                $peminjaman->aset()->update(['status' => 'tersedia']);
            }
            $peminjaman->delete();
        });

        return redirect()->route('peminjaman.index')->with('success', 'Data peminjaman berhasil dihapus/dibatalkan.');
    }

    // Aturan Bisnis: Persetujuan Peminjaman oleh Admin
    public function setujui(Request $request, Peminjaman $peminjaman): RedirectResponse
    {
        DB::transaction(function () use ($request, $peminjaman) {
            $aset = Aset::where('id', $peminjaman->aset_id)->lockForUpdate()->firstOrFail();

            if ($peminjaman->status !== 'menunggu') {
                throw ValidationException::withMessages(['status' => 'Pengajuan ini sudah diproses sebelumnya.']);
            }

            if ($aset->status !== 'tersedia') {
                throw ValidationException::withMessages([
                    'status' => "Gagal menyetujui: aset {$aset->nama_aset} sedang berstatus {$aset->status}.",
                ]);
            }

            $peminjaman->update([
                'status' => 'disetujui',
                'disetujui_oleh' => Auth::id(),
                'catatan_admin' => $request->input('catatan_admin', 'Disetujui oleh Admin Sarpras.'),
            ]);

            $aset->update(['status' => 'dipinjam']);
        });

        return redirect()->route('peminjaman.show', $peminjaman)
            ->with('success', 'Peminjaman disetujui dan status aset otomatis berubah menjadi dipinjam.');
    }

    // Aturan Bisnis: Penolakan Peminjaman oleh Admin
    public function tolak(Request $request, Peminjaman $peminjaman): RedirectResponse
    {
        if ($peminjaman->status !== 'menunggu') {
            return back()->with('error', 'Pengajuan ini sudah diproses sebelumnya.');
        }

        $peminjaman->update([
            'status' => 'ditolak',
            'disetujui_oleh' => Auth::id(),
            'catatan_admin' => $request->input('catatan_admin', 'Pengajuan peminjaman ditolak.'),
        ]);

        return redirect()->route('peminjaman.show', $peminjaman)
            ->with('success', 'Pengajuan peminjaman telah ditolak.');
    }

    // Aturan Bisnis: Pengembalian Aset & Pencatatan Otomatis Riwayat Perawatan jika Kondisi Berubah
    public function kembalikan(Request $request, Peminjaman $peminjaman): RedirectResponse
    {
        $request->validate([
            'kondisi_kembali' => ['required', 'in:baik,rusak_ringan,rusak_berat'],
            'catatan_kembali' => ['nullable', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($request, $peminjaman) {
            if ($peminjaman->status !== 'disetujui') {
                throw ValidationException::withMessages(['status' => 'Hanya peminjaman aktif yang dapat dikembalikan.']);
            }

            $aset = Aset::where('id', $peminjaman->aset_id)->lockForUpdate()->firstOrFail();
            $kondisiLama = $aset->kondisi;
            $kondisiBaru = $request->input('kondisi_kembali');

            $peminjaman->update([
                'status' => 'dikembalikan',
                'tanggal_kembali_aktual' => now()->toDateString(),
            ]);

            if ($kondisiLama !== $kondisiBaru) {
                Perawatan::create([
                    'aset_id' => $aset->id,
                    'user_id' => Auth::id(),
                    'tanggal_perawatan' => now()->toDateString(),
                    'kondisi_sebelum' => $kondisiLama,
                    'kondisi_sesudah' => $kondisiBaru,
                    'tindakan' => $request->input('catatan_kembali')
                        ?: "Perubahan kondisi saat pengembalian ({$peminjaman->kode_peminjaman}): {$kondisiLama} -> {$kondisiBaru}",
                    'biaya' => 0,
                ]);
            }

            $statusAsetBaru = $kondisiBaru === 'rusak_berat' ? 'rusak' : 'tersedia';
            $aset->update([
                'kondisi' => $kondisiBaru,
                'status' => $statusAsetBaru,
            ]);
        });

        return redirect()->route('peminjaman.show', $peminjaman)
            ->with('success', 'Aset telah dikembalikan dan diperbarui kondisinya.');
    }
}