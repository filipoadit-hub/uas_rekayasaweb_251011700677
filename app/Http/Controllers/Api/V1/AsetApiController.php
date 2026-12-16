<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAsetRequest;
use App\Http\Requests\UpdateAsetRequest;
use App\Http\Resources\AsetResource;
use App\Models\Aset;
use App\Models\Perawatan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AsetApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $search = $request->input('search');
        $status = $request->input('status');

        $paginator = Aset::with(['kategori', 'lokasi'])
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama_aset', 'like', "%{$search}%")
                      ->orWhere('kode_aset', 'like', "%{$search}%")
                      ->orWhere('merk', 'like', "%{$search}%");
                });
            })
            ->when($status, fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate($request->integer('per_page', 10));

        return response()->json([
            'success' => true,
            'message' => 'Daftar aset berhasil diambil.',
            'data' => AsetResource::collection($paginator->items()),
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
            ],
        ]);
    }

    public function store(StoreAsetRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $aset = DB::transaction(function () use ($request, $validated) {
            if ($request->hasFile('foto')) {
                $validated['foto'] = $request->file('foto')->store('aset', 'public');
            }
            return Aset::create($validated);
        });

        $aset->load(['kategori', 'lokasi']);

        return response()->json([
            'success' => true,
            'message' => 'Aset baru berhasil ditambahkan melalui API.',
            'data' => new AsetResource($aset),
        ], 201);
    }

    public function show(Aset $aset): JsonResponse
    {
        $aset->load(['kategori', 'lokasi']);

        return response()->json([
            'success' => true,
            'message' => 'Detail aset ditemukan.',
            'data' => new AsetResource($aset),
        ]);
    }

    public function update(UpdateAsetRequest $request, Aset $aset): JsonResponse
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

            if ($kondisiLama !== $validated['kondisi']) {
                Perawatan::create([
                    'aset_id' => $aset->id,
                    'user_id' => Auth::id(),
                    'tanggal_perawatan' => now()->toDateString(),
                    'kondisi_sebelum' => $kondisiLama,
                    'kondisi_sesudah' => $validated['kondisi'],
                    'tindakan' => $validated['catatan_perawatan']
                        ?: "Perubahan kondisi via API dari {$kondisiLama} menjadi {$validated['kondisi']}",
                    'biaya' => 0,
                ]);
            }

            unset($validated['catatan_perawatan']);
            $aset->update($validated);
        });

        $aset->refresh()->load(['kategori', 'lokasi']);

        return response()->json([
            'success' => true,
            'message' => 'Data aset berhasil diperbarui melalui API.',
            'data' => new AsetResource($aset),
        ]);
    }

    public function destroy(Aset $aset): JsonResponse
    {
        if ($aset->status === 'dipinjam') {
            return response()->json([
                'success' => false,
                'message' => 'Aset yang sedang dipinjam tidak dapat dihapus.',
            ], 422);
        }

        DB::transaction(function () use ($aset) {
            if ($aset->foto && Storage::disk('public')->exists($aset->foto)) {
                Storage::disk('public')->delete($aset->foto);
            }
            $aset->delete();
        });

        return response()->json([
            'success' => true,
            'message' => 'Data aset berhasil dihapus melalui API.',
        ]);
    }
}