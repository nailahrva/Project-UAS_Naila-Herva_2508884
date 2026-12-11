<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;
use App\Models\Order;

class AdminController extends Controller
{
    public function addCategory()
    {
        return view('admin.addcategory');
    }
    public function postAddCategory(Request $request){
        $category=new Category();
        $category->category=$request->category;
        $category->save();
        return redirect()->back()->with ('category_message', 'Category added  successfully!');
    }
    public function kelolaProduk(){
    $products = Product::all();
    return view('admin.kelolaproduk', compact('products'));
    }
    public function tambahProduk(){
    return view('admin.tambahproduk');
    }
    public function postSimpanProduk(Request $request){
        $namaGambar = null;
        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $namaGambar = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('products'), $namaGambar);
            }
            Product::create([
            'nama_produk'=> $request->nama_produk,
            'harga'=> $request->harga,
            'stok'=> $request->stok,
            'gambar'=> $namaGambar,
            ]);
            return redirect()->route('admin.kelolaproduk');
    }
    public function hapusProduk($id){
        $product = Product::findOrFail($id);
        if ($product->gambar && file_exists(public_path('products/' . $product->gambar))) {
            unlink(public_path('products/' . $product->gambar));
            }
            $product->delete();
            return redirect()->route('admin.kelolaproduk');
    }
    public function editProduk($id){
        $product = Product::findOrFail($id);
        return view('admin.editproduk', compact('product'));
    }
    public function updateProduk(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $request->validate([
            'nama_produk'=>'required',
            'harga'=>'required|numeric',
            'stok'=>'required|int',
            'gambar'=>'image|nullable'
        ]);
        $namaGambar = $product->gambar;
        if ($request->hasFile('gambar')) {
            if ($product->gambar && file_exists(public_path('products/' . $product->gambar))) {
                unlink(public_path('products/' . $product->gambar));
            }
            $file = $request->file('gambar');
            $namaGambar = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('products'), $namaGambar);
        }
        $product->update([
            'nama_produk'=> $request->nama_produk,
            'harga'=> $request->harga,
            'stok' => $request->stok,
            'gambar'=> $namaGambar,
        ]);

        return redirect()->route('admin.kelolaproduk')->with('success', 'Produk berhasil diperbarui!');
    }

    public function kelolaPesanan(){
        $orders = Order::with(['user', 'product'])->latest()->get();
        return view('admin.kelola_pesanan', compact('orders'));
    }

    public function updateStatus($id){
        $order = Order::findOrFail($id);
        $order->status = ($order->status == 'Selesai') ? 'Belum Selesai' : 'Selesai';
        $order->save();
        return redirect()->back();
    }
}