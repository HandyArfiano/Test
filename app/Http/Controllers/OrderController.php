<?php
namespace App\Http\Controllers;
use App\Models\Order;
use App\Services\{OrderService,PaymentService};
use Illuminate\Http\Request;
class OrderController extends Controller {
 private function owned(Request $request,Order $order):void {abort_unless($order->user_id===$request->user()->id,403);}
 public function index(Request $request){return view('orders.index',['orders'=>$request->user()->orders()->latest()->paginate(12)]);}
 public function show(Request $request,Order $order){$this->owned($request,$order);if($order->payment_status==='waiting_payment' && $order->expires_at->isPast()){app(OrderService::class)->expire($order->id);$order->refresh();}$order->load('items','payment');return view('orders.show',compact('order'));}
 public function proof(Request $request,Order $order,PaymentService $service){$this->owned($request,$order);$data=$request->validate(['proof'=>'required|file|mimes:jpeg,png,webp,pdf|max:4096']);$service->submitProof($order,$data['proof']);return redirect()->route('orders.show',$order)->with('success','Bukti diterima. Admin akan memverifikasi pembayaran.');}
}
