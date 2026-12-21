<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product; // Panggil model Product
use App\Models\ProductImage; // Panggil model Product
use App\Models\Category; // Panggil model Product
use Illuminate\Support\Facades\Storage;



class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('images');

        // Filter status arsip (default: active)
        $status = $request->input('status', 'active');
        if ($status === 'archived') {
            $query->where('is_archived', true);
        } elseif ($status === 'all') {
            // Semua produk (aktif & arsip)
        } else {
            $query->where('is_archived', false);
            $status = 'active';
        }
    
        // Filter pencarian
        if ($request->has('search') && !empty($request->search)) {
            $query->where('nama_produk', 'like', '%' . $request->search . '%');
        }
    
        // Urutan produk
        if ($request->has('sort')) {
            if ($request->sort == 'latest') {
                $query->orderBy('created_at', 'desc');
            } elseif ($request->sort == 'oldest') {
                $query->orderBy('created_at', 'asc');
            }
        } else {
            $query->latest();
        }
    
        $products = $query->paginate(10)->appends($request->all());

        $countActive = Product::where('is_archived', false)->count();
        $countArchived = Product::where('is_archived', true)->count();
        $countAll = Product::count();
    
        return view('admin.products.index', compact('products', 'status', 'countActive', 'countArchived', 'countAll'));
    }
    


    // Menampilkan form tambah produk
    public function create()
{
    $product = new Product(); // objek kosong
    return view('admin.products.create', compact('product'));
}


    private function normalizeNumericPrice($value): ?float
    {
        if ($value === null) {
            return null;
        }
        $clean = trim((string) $value);
        if ($clean === '') {
            return null;
        }
        $clean = preg_replace('/[^\d.,]/', '', $clean);
        if (preg_match('/^\d{1,3}(\.\d{3})+(,\d+)?$/', $clean)) {
            $clean = str_replace('.', '', $clean);
            $clean = str_replace(',', '.', $clean);
        } elseif (preg_match('/^\d+,\d+$/', $clean)) {
            $clean = str_replace(',', '.', $clean);
        }
        return is_numeric($clean) ? (float) $clean : null;
    }

    // Menyimpan produk beserta gambarnya
    public function store(Request $request)
    {
        if ($request->has('harga')) {
            $request->merge(['harga' => $this->normalizeNumericPrice($request->input('harga'))]);
        }
        $request->validate([
            'nama_produk' => 'nullable|string|max:255',
            'isi_ml' => 'nullable|integer',
            'satuan_isi' => 'nullable|string|max:10',
            'berat'  => 'nullable|numeric|min:0',
            'harga' => 'nullable|numeric|min:0',
            'no_bpom' => 'nullable|string|max:255',
            'no_halal' => 'nullable|string|max:255',
            'isi_karton' => 'nullable|integer',
            'rekom_guna' => 'nullable|string|max:100',
            'images.*' => 'image|mimes:jpeg,png,jpg,webp|max:2048',
             'category_id' => 'nullable|exists:categories,id',
        ]);

        $product =Product::create([
            'nama_produk' => $request->input ('nama_produk'),
            'isi_ml' => $request->input ('isi_ml'),
            'satuan_isi' => $request->input ('satuan_isi', 'ml'),
            'berat' => $request->input ('berat'),
            'harga' => $request->input ('harga'),
            'no_bpom' => $request->input ('no_bpom'),
            'no_halal' => $request->input('no_halal'),
            'isi_karton' => $request->input ('isi_karton'),
            'rekom_guna' => $request->input ('rekom_guna'),
            'category_id' => $request->input('category_id'),
        ]);
      

        if ($request->hasFile ('images')) {
            $isPrimary = true;
            foreach ($request->file ('images') as $image) {
                $imagePath = $image ->store ('product_images', 'public');
                ProductImage::create([
                    'product_id' =>$product->id_product,
                    'image_url' =>$imagePath,
                    'is_primary' => 1

                ]);
                $isPrimary = false;
            }
        }
        // dd($product->getKey());

      
        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil ditambahkan!');
    }

    // Menampilkan produk beserta gambarnya
    public function show($id)
    {
        $product = Product::with('images')->findOrFail($id);
        // return view('admin.products.show', compact('product'));
    }

    public function update(Request $request, $id)
{
    $product = Product::findOrFail($id);    
    

    // Update data produk
    $normalizedHarga = $this->normalizeNumericPrice($request->input('harga'));
    $product->update([
        'nama_produk' => $request->nama_produk,
        'isi_ml' => $request->isi_ml,
        'satuan_isi' => $request->input('satuan_isi', 'ml'),
        'berat' => $request->berat,
        'harga' => $normalizedHarga ?? $product->harga,
        'isi_karton' => $request->isi_karton,
        'no_bpom' => $request->no_bpom,
        'no_halal' => $request->no_halal,
        'rekom_guna' => $request->rekom_guna,
        'category_id' => $request->category_id,
    ]);

    // Sinkronkan harga keranjang aktif agar tidak tertinggal harga lama
    $product->refresh();
    \App\Models\Cart::where('product_id', $product->id_product)
        ->where('unit', 'karton')
        ->update(['price' => $product->harga]);
    \App\Models\Cart::where('product_id', $product->id_product)
        ->where('unit', 'pcs')
        ->update(['price' => $product->harga_pcs]);

    // 🔁 Ganti gambar lama (jika ada input file untuk id gambar tersebut)
    if ($request->has('replace_image') || $request->hasFile('replace_image')) {
        $replaceFiles = $request->file('replace_image', []);
        if (is_array($replaceFiles)) {
            foreach ($replaceFiles as $imgId => $file) {
                if ($file && $file->isValid()) {
                    $oldImage = ProductImage::where('product_id', $product->id_product)->find($imgId);
                    if ($oldImage) {
                        if ($oldImage->image_url && Storage::disk('public')->exists($oldImage->image_url)) {
                            Storage::disk('public')->delete($oldImage->image_url); // Hapus lama
                        }
                        $newPath = $file->store('product_images', 'public');

                        $oldImage->update([
                            'image_url' => $newPath
                        ]);
                    }
                }
            }
        }
    }

    // 🗑️ Hapus gambar jika dicentang
    if ($request->has('hapus')) {
        $hapusIds = (array) $request->input('hapus');
        foreach ($hapusIds as $imgId) {
            if (!empty($imgId)) {
                $image = ProductImage::where('product_id', $product->id_product)->find($imgId);
                if ($image) {
                    if ($image->image_url && Storage::disk('public')->exists($image->image_url)) {
                        Storage::disk('public')->delete($image->image_url);
                    }
                    $image->delete();
                }
            }
        }
    }

    // ➕ Tambah gambar baru (jika diupload)
    if ($request->hasFile('product_images')) {
        foreach ($request->file('product_images') as $file) {
            if ($file && $file->isValid()) {
                $path = $file->store('product_images', 'public');

                ProductImage::create([
                    'product_id' => $product->id_product,
                    'image_url' => $path,
                    'is_primary' => 0,
                ]);
            }
        }
    }

    // Pastikan jika ada gambar tersisa / baru, minimal ada 1 gambar yang is_primary = 1
    if ($product->images()->exists() && !$product->images()->where('is_primary', 1)->exists()) {
        $firstImage = $product->images()->first();
        if ($firstImage) {
            $firstImage->update(['is_primary' => 1]);
        }
    }
    
// ambil halaman aktif dari form (hidden input "page")
    $page = $request->input('page', 1);

    return redirect()
        ->route('admin.products.index', ['page' => $page])
        ->with('success', 'Produk berhasil diperbarui.');
}

    

public function destroy($id)
{
    $product = Product::findOrFail($id);
    
    // Hapus semua gambar terkait dari storage dan database
    foreach ($product->images as $image) {
        Storage::disk('public')->delete($image->image_url);
        $image->delete();
    }

    // Hapus produk dari database
    $product->delete();

    return redirect()->route('admin.products.index')->with('success', 'Produk berhasil dihapus!');
}

public function toggleArchive($id)
{
    $product = Product::findOrFail($id);
    $product->is_archived = !$product->is_archived;
    $product->save();

    $actionText = $product->is_archived ? 'diarsipkan' : 'dipulihkan (aktif kembali)';
    return back()->with('success', "Produk '{$product->nama_produk}' berhasil {$actionText}!");
}
}