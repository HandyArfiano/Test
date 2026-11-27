<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\{AdminAction,Order};
use App\Services\{OrderService,PaymentService};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
class AdminOrderController extends Controller {
 public function index(Request $r){$q=Order::with('user')->latest();$r->validate(['q'=>'nullable|string|max:120','status'=>'nullable|in:waiting_payment,pending_verification,paid,failed,expired']);if($r->filled('q'))$q->where(fn($q)=>$q->where('number','like','%'.$r->q.'%')->orWhere('buyer_email','like','%'.$r->q.'%'));if($r->filled('status'))$q->where('payment_status',$r->status);return view('admin.orders.index',['orders'=>$q->paginate(20)->withQueryString()]);}
 public function show(Order $order){return view('admin.orders.show',['order'=>$order->load('items','payment','user')]);}
 public function proof(Order $order){abort_unless($order->payment?->proof_path,404);return Storage::disk('local')->download($order->payment->proof_path);}
 public function review(Request $r,Order $order,PaymentService $service){$data=$r->validate(['decision'=>'required|in:approve,reject','note'=>'nullable|string|max:1000']);$service->review($order,$r->user()->id,$data['decision']==='approve',$data['note']??null);return back()->with('success','Keputusan verifikasi dicatat.');}
 public function complete(Request $r,Order $order,PaymentService $service){$service->complete($order,$r->user()->id);return back()->with('success','Pemenuhan produk ditandai selesai.');}
 public function cancel(Request $r,Order $order,OrderService $service){$service->cancel($order,$r->user()->id);AdminAction::create(['admin_id'=>$r->user()->id,'action'=>'order.cancelled','subject_type'=>'order','subject_id'=>$order->id]);return back()->with('success','Pesanan dibatalkan dan stok dikembalikan.');}
}
