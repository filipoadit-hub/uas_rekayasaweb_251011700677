<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePeminjamanRequest;
use App\Http\Resources\PeminjamanResource;
use App\Models\Aset;
use App\Models\Peminjaman;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PeminjamanApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        $paginator = Peminjaman::with(['aset', 'peminjam', 'penyetuju'])
            ->when($user->role === 'peminjam', fn ($q) => $q->where('user_id', $user->id))
            ->when($request->input('status'), fn ($q, $st) => $q->where('status', $st))
            ->latest()
            ->paginate($request->integer('per_page', 10));

        return response()->json([
            'success' => true,
            'message' => 'Daftar peminjaman berhasil diambil.',
            'data' => PeminjamanResource::collection($paginator->items()),
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
            ],
        ]);
    }

    public function store(StorePeminjamanRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $peminjaman = DB::transaction(function () use ($validated) {
            $aset = Aset::where('id', $validated['aset_id'])->lockForUpdate()->firstOrFail();

            if ($aset->status !== 'tersedia') {
                throw ValidationException::withMessages([
                    'aset_id' => "Aset {$aset->nama_aset} tidak tersedia (status: {$aset->status}).",
                ]);
            }

            return Peminjaman::create([
                'kode_peminjaman' => 'PJM-'.now()->format('Ymd').'-'.strtoupper(Str::random(4)),
                'aset_id' => $aset->id,
                'user_id' => Auth::id(),
                'tanggal_pinjam' => $validated['tanggal_pinjam'],
                'tanggal_kembali_rencana' => $validated['tanggal_kembali_rencana'],
                'keperluan' => $validated['keperluan'],
                'status' => 'menunggu',
            ]);
        });

        $peminjaman->load(['aset', 'peminjam', 'penyetuju']);

        return response()->json([
            'success' => true,
            'message' => 'Pengajuan peminjaman berhasil dibuat melalui API.',
            'data' => new PeminjamanResource($peminjaman),
        ], 201);
    }

    public function setujui(Request $request, Peminjaman $peminjaman): JsonResponse
    {
        DB::transaction(function () use ($request, $peminjaman) {
            $aset = Aset::where('id', $peminjaman->aset_id)->lockForUpdate()->firstOrFail();

            if ($peminjaman->status !== 'menunggu' || $aset->status !== 'tersedia') {
                throw ValidationException::withMessages([
                    'status' => 'Peminjaman tidak dapat disetujui karena status tidak valid.',
                ]);
            }

            $peminjaman->update([
                'status' => 'disetujui',
                'disetujui_oleh' => Auth::id(),
                'catatan_admin' => $request->input('catatan_admin', 'Disetujui via API.'),
            ]);

            $aset->update(['status' => 'dipinjam']);
        });

        $peminjaman->refresh()->load(['aset', 'peminjam', 'penyetuju']);

        return response()->json([
            'success' => true,
            'message' => 'Peminjaman disetujui dan status aset diubah menjadi dipinjam.',
            'data' => new PeminjamanResource($peminjaman),
        ]);
    }
}