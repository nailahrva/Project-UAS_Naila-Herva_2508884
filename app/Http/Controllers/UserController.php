<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Product;
class UserController extends Controller
{
    public function index(){
        if(Auth::check() && Auth::user()->user_type=="user"){
            return redirect()->route('index');
        }
        else if(Auth::check() && Auth::user()->user_type=="admin"){
            $totalPelanggan = User::where('user_type', 'user')->count();
            $totalProduk = Product::count();
            $totalPesanan = Order::count();
            $totalPendapatan = Order::sum('total_harga');
            return view('admin.dashboard', compact('totalPelanggan', 'totalProduk', 'totalPesanan', 'totalPendapatan'));
        }
        return redirect()->route('login');
    }
    public function tambahKeranjang(Request $request, $id){
        $product = Product::findOrFail($id);
        $jumlah = $request->jumlah ?? 1;
        if ($jumlah > $product->stok) {
            return redirect()->back()->with('error', 'Stok tidak mencukupi!');
        }
        $cart = session()->get('cart', []);
        if (isset($cart[$id])) {
            $cart[$id]['jumlah'] += $jumlah;
            } else {
                $cart[$id] = [
                'nama_produk'=> $product->nama_produk,
                'harga_produk'=> $product->harga,
                'jumlah'=> $jumlah,
                'gambar_produk'=> $product->gambar
                ];
            }
            session()->put('cart', $cart);
            return redirect()->back()->with('success', 'Produk masuk ke keranjang!');
        }

    
    public function lihatKeranjang(){ 
        $cart = session()->get('cart', []);
        return view('keranjang', compact('cart'));
    }

    public function hapusKeranjang($id){ 
        $cart= session()->get('cart', []);
        if (isset($cart[$id])){
            unset($cart[$id]);
            session()->put('cart', $cart);}
            return redirect()->back()->with('success', '...');
    }

    public function checkout(){
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
            }
            $cart = session()->get('cart', []);
            if (empty($cart)) {
                return redirect()->back()->with('error', 'Tidak ada barang');
                }
                foreach ($cart as $id => $item) {
                    $product = Product::find($id);
                    if ($product) {
                        $product->stok -= $item['jumlah'];
                        $product->save();
                        Order::create([
                            'user_id'=> Auth::id(),
                            'product_id'=> $id,
                            'jumlah'=> $item['jumlah'],
                            'total_harga'=> $product->harga * $item['jumlah'],
                            ]);
                    }
                }
                
                session()->forget('cart');
                return redirect()->route('index')->with('success', 'Checkout berhasil!');
    }

    public function updateStatus($id){
        $order = Order::findOrFail($id);
        $order->status = ($order->status == 'Selesai') ? 'Belum Selesai' : 'Selesai';
        $order->save();
        return redirect()->back();
    }

}