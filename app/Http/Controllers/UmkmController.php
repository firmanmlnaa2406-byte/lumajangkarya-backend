<?php

namespace App\Http\Controllers;

use App\Models\Umkm;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class UmkmController extends Controller
{
    public function index(Request $request)
    {
        $query = Umkm::query()->latest();

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($w) use ($q) {
                $w->where('nama_usaha', 'ilike', "%{$q}%")
                  ->orWhere('deskripsi', 'ilike', "%{$q}%");
            });
        }

        if ($request->filled('kecamatan')) {
            $query->where('kecamatan', 'ilike', $request->kecamatan);
        }

        return response()->json($query->paginate(12));
    }

    public function show(string $slug)
    {
        $umkm = Umkm::with(['produks.kategori', 'jasas.kategori'])
            ->where('slug', $slug)
            ->firstOrFail();

        return response()->json($umkm);
    }

    public function saya(Request $request)
    {
        $umkm = $request->user()->umkm;

        if (! $umkm) {
            return response()->json([
                'message' => 'Anda belum memiliki profil UMKM',
            ], 404);
        }

        return response()->json($umkm);
    }

    public function store(Request $request)
    {
        if ($request->user()->umkm) {
            return response()->json([
                'message' => 'Anda sudah memiliki profil UMKM',
            ], 409);
        }

        $data = $request->validate([
            'nama_usaha' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'alamat' => 'required|string|max:255',
            'kecamatan' => 'nullable|string|max:100',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'no_whatsapp' => 'required|string|max:20',
        ]);

        $data['slug'] = $this->buatSlug($data['nama_usaha']);

        $umkm = $request->user()->umkm()->create($data);

        return response()->json([
            'message' => 'Profil UMKM berhasil dibuat',
            'umkm' => $umkm,
        ], 201);
    }

    public function update(Request $request)
    {
        $umkm = $request->user()->umkm;

        if (! $umkm) {
            return response()->json([
                'message' => 'Anda belum memiliki profil UMKM',
            ], 404);
        }

        $data = $request->validate([
            'nama_usaha' => 'sometimes|required|string|max:255',
            'deskripsi' => 'nullable|string',
            'alamat' => 'sometimes|required|string|max:255',
            'kecamatan' => 'nullable|string|max:100',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'no_whatsapp' => 'sometimes|required|string|max:20',
        ]);

        if (isset($data['nama_usaha']) && $data['nama_usaha'] !== $umkm->nama_usaha) {
            $data['slug'] = $this->buatSlug($data['nama_usaha'], $umkm->id);
        }

        $umkm->update($data);

        return response()->json([
            'message' => 'Profil UMKM berhasil diperbarui',
            'umkm' => $umkm,
        ]);
    }

    public function uploadLogo(Request $request)
    {
        $umkm = $request->user()->umkm;

        if (! $umkm) {
            return response()->json([
                'message' => 'Anda belum memiliki profil UMKM',
            ], 404);
        }

        $request->validate([
            'logo' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($umkm->logo) {
            Storage::disk('public')->delete($umkm->logo);
        }

        $umkm->logo = $request->file('logo')->store('logo', 'public');
        $umkm->save();

        return response()->json([
            'message' => 'Logo berhasil diunggah',
            'umkm' => $umkm,
        ]);
    }

    private function buatSlug(string $nama, ?int $abaikanId = null): string
    {
        $dasar = Str::slug($nama);
        $slug = $dasar;
        $i = 2;

        while (
            Umkm::where('slug', $slug)
                ->when($abaikanId, fn ($q) => $q->where('id', '!=', $abaikanId))
                ->exists()
        ) {
            $slug = $dasar . '-' . $i++;
        }

        return $slug;
    }
}