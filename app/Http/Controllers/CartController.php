<?php
namespace App\Http\Controllers;
use App\Models\Product;
use Illuminate\Http\Request;
class CartController extends Controller {
 public function index(Request $request){$cart=$request->session()->get('cart',[]);$products=Product::whereIn('id',array_keys($cart))->get();$cart=array_intersect_key($cart,array_flip($products->pluck('id')->all()));$request->session()->put('cart',$cart);return view('cart.index',compact('cart','products'));}
 public function add(Request $request,Product $product){$data=$request->validate(['quantity'=>'required|integer|min:1|max:50']);abort_unless($product->is_active && $product->category->is_active,404);
  $cart=$request->session()->get('cart',[]);$quantity=($cart[$product->id]??0)+$data['quantity'];
  if($quantity>$product->stock||$quantity>50)return back()->withErrors(['cart'=>'Jumlah melebihi stok yang tersedia.']);
  $cart[$product->id]=$quantity;$request->session()->put('cart',$cart);return redirect()->route('cart.index')->with('success','Produk ditambahkan.');}
 public function update(Request $request,Product $product){$data=$request->validate(['quantity'=>'required|integer|min:0|max:50']);$cart=$request->session()->get('cart',[]);
  if($data['quantity']>$product->stock)return back()->withErrors(['cart'=>'Stok tidak cukup.']);
  if($data['quantity']===0)unset($cart[$product->id]);else $cart[$product->id]=$data['quantity'];$request->session()->put('cart',$cart);return back()->with('success','Keranjang diperbarui.');}
}
