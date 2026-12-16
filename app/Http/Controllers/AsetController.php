<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAsetRequest;
use App\Http\Requests\UpdateAsetRequest;
use App\Models\Aset;
use App\Models\KategoriAset;
use App\Models\Lokasi;
use App\Models\Perawatan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AsetController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->input('search');
        $status = $request->input('status');
        $kategoriId = $request->input('kategori_aset_id');

        $asets = Aset::with(['kategori', 'lokasi'])
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama_aset', 'like', "%{$search}%")
                      ->orWhere('kode_aset', 'like', "%{$search}%")
                      ->orWhere('merk', 'like', "%{$search}%");
                });
            })
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when($kategoriId, fn ($q) => $q->where('kategori_aset_id', $kategoriId))
            ->latest()
            ->paginate(8)
            ->withQueryString();

        $kategoris = KategoriAset::orderBy('nama_kategori')->get();

        return view('aset.index', compact('asets', 'kategoris', 'search', 'status', 'kategoriId'));
    }

    public function create(): View
    {
        $kategoris = KategoriAset::orderBy('nama_kategori')->get();
        $lokasis = Lokasi::orderBy('nama_lokasi')->get();

        return view('aset.create', compact('kategoris', 'lokasis'));
    }

    public function store(StoreAsetRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($request, $validated) {
            if ($request->hasFile('foto')) {
                $validated['foto'] = $request->file('foto')->store('aset', 'public');
            }

            $aset = Aset::create($validated);

            if ($aset->kondisi !== 'baik') {
                Perawatan::create([
                    'aset_id' => $aset->id,
                    'user_id' => Auth::id(),
                    'tanggal_perawatan' => now()->toDateString(),
                    'kondisi_sebelum' => 'baik',
                    'kondisi_sesudah' => $aset->kondisi,
                    'tindakan' => 'Pencatatan awal aset baru dengan kondisi '.$aset->kondisi,
                    'biaya' => 0,
                ]);
            }
        });

        return redirect()->route('aset.index')->with('success', 'Data aset berhasil ditambahkan.');
    }

    public function show(Aset $aset): View
    {
        $aset->load(['kategori', 'lokasi', 'perawatan.pencatat', 'peminjaman.peminjam']);

        return view('aset.show', compact('aset'));
    }

    public function edit(Aset $aset): View
    {
        $kategoris = KategoriAset::orderBy('nama_kategori')->get();
        $lokasis = Lokasi::orderBy('nama_lokasi')->get();

        return view('aset.edit', compact('aset', 'kategoris', 'lokasis'));
    }

    public function update(UpdateAsetRequest $request, Aset $aset): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($request, $aset, $validated) {
            $kondisiLama = $aset->kondisi;

            if ($request->hasFile('foto')) {
                if ($aset->foto && Storage::disk('public')->exists($aset->foto)) {
                    Storage::disk('public')->delete($aset->foto);
                }
                $validated['foto'] = $request->file('foto')->store('aset', 'public');
            }

            // Aturan Bisnis: setiap perubahan kondisi aset otomatis tercatat sebagai riwayat perawatan
            if ($kondisiLama !== $validated['kondisi']) {
                Perawatan::create([
                    'aset_id' => $aset->id,
                    'user_id' => Auth::id(),
                    'tanggal_perawatan' => now()->toDateString(),
                    'kondisi_sebelum' => $kondisiLama,
                    'kondisi_sesudah' => $validated['kondisi'],
                    'tindakan' => $validated['catatan_perawatan']
                        ?: "Perubahan kondisi aset dari {$kondisiLama} menjadi {$validated['kondisi']}",
                    'biaya' => 0,
                ]);

                if ($validated['kondisi'] === 'rusak_berat' && $validated['status'] === 'tersedia') {
                    $validated['status'] = 'rusak';
                }
            }

            unset($validated['catatan_perawatan']);
            $aset->update($validated);
        });

        return redirect()->route('aset.index')->with('success', 'Data aset berhasil diperbarui.');
    }

    public function destroy(Aset $aset): RedirectResponse
    {
        if ($aset->status === 'dipinjam') {
            return back()->with('error', 'Aset yang sedang dipinjam tidak dapat dihapus.');
        }

        DB::transaction(function () use ($aset) {
            if ($aset->foto && Storage::disk('public')->exists($aset->foto)) {
                Storage::disk('public')->delete($aset->foto);
            }
            $aset->delete();
        });

        return redirect()->route('aset.index')->with('success', 'Data aset beserta berkas fotonya berhasil dihapus.');
    }
}