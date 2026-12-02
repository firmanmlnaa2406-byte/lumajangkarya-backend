<?php

namespace App\Http\Controllers;

use App\Models\Jasa;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;

class JasaController extends Controller
{
    public function index(Request $request)
    {
        $query = Jasa::with([
            'umkm:id,nama_usaha,slug,kecamatan,no_whatsapp',
            'kategori:id,nama,slug',
        ])->latest();

        if ($request->filled('kategori')) {
            $query->whereHas('kategori', fn ($q) => $q->where('slug', $request->kategori));
        }

        if ($request->filled('umkm')) {
            $query->whereHas('umkm', fn ($q) => $q->where('slug', $request->umkm));
        }

        if ($request->filled('q')) {
            $kata = $request->q;
            $query->where(function ($w) use ($kata) {
                $w->where('nama', 'ilike', "%{$kata}%")
                  ->orWhere('deskripsi', 'ilike', "%{$kata}%");
            });
        }

        return response()->json($query->paginate(12));
    }

    public function show(string $slug)
    {
        $jasa = Jasa::with(['umkm', 'kategori'])
            ->where('slug', $slug)
            ->firstOrFail();

        return response()->json($jasa);
    }

    public function store(Request $request)
    {
        $umkm = $request->user()->umkm;

        if (! $umkm) {
            return response()->json([
                'message' => 'Buat profil UMKM terlebih dahulu',
            ], 403);
        }

        $data = $request->validate([
            'kategori_id' => ['required', Rule::exists('kategoris', 'id')->where('tipe', 'jasa')],
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'harga_mulai' => 'nullable|integer|min:0',
        ]);

        $data['slug'] = $this->buatSlug($data['nama']);

        $jasa = $umkm->jasas()->create($data);

        return response()->json([
            'message' => 'Jasa berhasil ditambahkan',
            'jasa' => $jasa,
        ], 201);
    }

    public function update(Request $request, int $id)
    {
        $jasa = $this->milikSaya($request, $id);

        $data = $request->validate([
            'kategori_id' => ['sometimes', 'required', Rule::exists('kategoris', 'id')->where('tipe', 'jasa')],
            'nama' => 'sometimes|required|string|max:255',
            'deskripsi' => 'nullable|string',
            'harga_mulai' => 'nullable|integer|min:0',
        ]);

        if (isset($data['nama']) && $data['nama'] !== $jasa->nama) {
            $data['slug'] = $this->buatSlug($data['nama'], $jasa->id);
        }

        $jasa->update($data);

        return response()->json([
            'message' => 'Jasa berhasil diperbarui',
            'jasa' => $jasa,
        ]);
    }

    public function destroy(Request $request, int $id)
    {
        $jasa = $this->milikSaya($request, $id);
            if($jasa->foto){
                Storage::disk('public')->delete($jasa->foto);
            }
        $jasa->delete();

        return response()->json(['message' => 'Jasa berhasil dihapus']);
    }

    public function uploadFoto(Request $request, int $id)
    {
        $jasa = $this->milikSaya($request, $id);

        $request->validate([
            'foto' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($jasa->foto) {
            Storage::disk('public')->delete($jasa->foto);
        }

        $jasa->foto = $request->file('foto')->store('jasa', 'public');
        $jasa->save();

        return response()->json([
            'message' => 'Foto jasa berhasil diunggah',
            'jasa' => $jasa,
        ]);
    }

    private function milikSaya(Request $request, int $id): Jasa
    {
        $umkm = $request->user()->umkm;

        return Jasa::where('id', $id)
            ->where('umkm_id', $umkm?->id)
            ->firstOrFail();
    }

    private function buatSlug(string $nama, ?int $abaikanId = null): string
    {
        $dasar = Str::slug($nama);
        $slug = $dasar;
        $i = 2;

        while (
            Jasa::where('slug', $slug)
                ->when($abaikanId, fn ($q) => $q->where('id', '!=', $abaikanId))
                ->exists()
        ) {
            $slug = $dasar . '-' . $i++;
        }

        return $slug;
    }
}