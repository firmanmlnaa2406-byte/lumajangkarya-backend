<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller
{
    public function index(Request $request)
    {
        $query = Produk::with([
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
        $produk = Produk::with(['umkm', 'kategori'])
            ->where('slug', $slug)
            ->firstOrFail();

        return response()->json($produk);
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
            'kategori_id' => ['required', Rule::exists('kategoris', 'id')->where('tipe', 'produk')],
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|integer|min:0',
        ]);

        $data['slug'] = $this->buatSlug($data['nama']);

        $produk = $umkm->produks()->create($data);

        return response()->json([
            'message' => 'Produk berhasil ditambahkan',
            'produk' => $produk,
        ], 201);
    }

    public function update(Request $request, int $id)
    {
        $produk = $this->milikSaya($request, $id);

        $data = $request->validate([
            'kategori_id' => ['sometimes', 'required', Rule::exists('kategoris', 'id')->where('tipe', 'produk')],
            'nama' => 'sometimes|required|string|max:255',
            'deskripsi' => 'nullable|string',
            'harga' => 'sometimes|required|integer|min:0',
        ]);

        if (isset($data['nama']) && $data['nama'] !== $produk->nama) {
            $data['slug'] = $this->buatSlug($data['nama'], $produk->id);
        }

        $produk->update($data);

        return response()->json([
            'message' => 'Produk berhasil diperbarui',
            'produk' => $produk,
        ]);
    }

    public function destroy(Request $request, int $id)
    {
        $produk = $this->milikSaya($request, $id);
            if($produk->foto){
                Storage::disk('public')->delete($produk->foto);
            }
        $produk->delete();

        return response()->json(['message' => 'Produk berhasil dihapus']);
    }

    public function uploadFoto(Request $request, int $id)
    {
        $produk = $this->milikSaya($request, $id);

        $request->validate([
            'foto' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($produk->foto) {
            Storage::disk('public')->delete($produk->foto);
        }

        $produk->foto = $request->file('foto')->store('produk', 'public');
        $produk->save();

        return response()->json([
            'message' => 'Foto produk berhasil diunggah',
            'produk' => $produk,
        ]);
    }

    private function milikSaya(Request $request, int $id): Produk
    {
        $umkm = $request->user()->umkm;

        return Produk::where('id', $id)
            ->where('umkm_id', $umkm?->id)
            ->firstOrFail();
    }

    private function buatSlug(string $nama, ?int $abaikanId = null): string
    {
        $dasar = Str::slug($nama);
        $slug = $dasar;
        $i = 2;

        while (
            Produk::where('slug', $slug)
                ->when($abaikanId, fn ($q) => $q->where('id', '!=', $abaikanId))
                ->exists()
        ) {
            $slug = $dasar . '-' . $i++;
        }

        return $slug;
    }
}