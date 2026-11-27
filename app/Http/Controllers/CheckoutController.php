<?php
namespace App\Http\Controllers;
use App\Http\Requests\CheckoutRequest;
use App\Models\{PaymentMethod,Product};
use App\Services\OrderService;
use Illuminate\Http\Request;
class CheckoutController extends Controller {
 public function index(Request $request){$cart=$request->session()->get('cart',[]);if(!$cart)return redirect()->route('cart.index');
  $products=Product::whereIn('id',array_keys($cart))->get();$cart=array_intersect_key($cart,array_flip($products->pluck('id')->all()));$request->session()->put('cart',$cart);if(!$cart)return redirect()->route('cart.index');$methods=PaymentMethod::where('is_active',true)->get();return view('checkout.index',compact('cart','products','methods'));}
 public function store(CheckoutRequest $request,OrderService $service){$order=$service->create($request->user(),$request->validated(),$request->session()->get('cart',[]));$request->session()->forget('cart');return redirect()->route('orders.show',$order)->with('success','Pesanan dibuat. Silakan lakukan pembayaran.');}
}
