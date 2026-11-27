<?php
namespace App\Services;
use App\Models\{Order,PaymentMethod,Product,StockHistory,User};
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
class OrderService {
 public function create(User $buyer,array $data,array $cart):Order {
  return DB::transaction(function()use($buyer,$data,$cart){
   if(!$cart)throw ValidationException::withMessages(['cart'=>'Keranjang kosong.']);
   $method=PaymentMethod::where('is_active',true)->findOrFail($data['payment_method_id']);
   $products=Product::whereIn('id',array_keys($cart))->orderBy('id')->lockForUpdate()->get()->keyBy('id');
   $lines=[];$total=0;
   foreach($cart as $id=>$quantity){
    $p=$products->get($id);
    if(!$p||!$p->is_active||!$p->category?->is_active||$quantity<1||$quantity>50||$p->stock<$quantity)
     throw ValidationException::withMessages(['cart'=>'Produk tidak tersedia atau stok berubah. Periksa keranjang.']);
    $subtotal=$p->price*$quantity;$total+=$subtotal;
    $lines[]=['product_id'=>$p->id,'product_name'=>$p->name,'unit_price'=>$p->price,'quantity'=>$quantity,'subtotal'=>$subtotal];
   }
   $order=Order::create(['number'=>'FT-'.now()->format('ymd').'-'.strtoupper(Str::random(10)),'user_id'=>$buyer->id,
    'buyer_name'=>$data['name'],'buyer_email'=>$data['email'],'buyer_whatsapp'=>$data['whatsapp'],'total'=>$total,'expires_at'=>now()->addHours(24)]);
   foreach($lines as $line){$order->items()->create($line);$p=$products[$line['product_id']];$p->decrement('stock',$line['quantity']);
    StockHistory::create(['product_id'=>$p->id,'order_id'=>$order->id,'actor_id'=>$buyer->id,'change'=>-$line['quantity'],'balance_after'=>$p->stock,'reason'=>'Reservasi checkout']);}
   $order->payment()->create(['payment_method_id'=>$method->id,'method_name'=>$method->name,'account_name'=>$method->account_name,'account_number'=>$method->account_number,'instructions'=>$method->instructions,'amount'=>$total]);
   return $order;
  },3);
 }
 public function release(Order $order,string $reason,?int $actorId=null):void {
  foreach($order->items()->orderBy('product_id')->get() as $item){
   if(!$item->product_id)continue;
   $p=Product::whereKey($item->product_id)->lockForUpdate()->first();
   if(!$p)continue;
   $p->increment('stock',$item->quantity);
   StockHistory::create(['product_id'=>$p->id,'order_id'=>$order->id,'actor_id'=>$actorId,'change'=>$item->quantity,'balance_after'=>$p->stock,'reason'=>$reason]);
  }
 }
 public function expire(int $id):void {
  DB::transaction(function()use($id){$order=Order::whereKey($id)->lockForUpdate()->first();
   if(!$order||$order->payment_status!=='waiting_payment'||$order->expires_at->isFuture())return;
   $this->release($order,'Pesanan kedaluwarsa');$order->update(['payment_status'=>'expired','order_status'=>'cancelled']);
  },3);
 }
 public function cancel(Order $order,int $actorId):void {
  DB::transaction(function()use($order,$actorId){$locked=Order::whereKey($order->id)->lockForUpdate()->firstOrFail();
   if(!in_array($locked->payment_status,['waiting_payment','pending_verification'],true))throw ValidationException::withMessages(['order'=>'Hanya pesanan belum dibayar yang dapat dibatalkan.']);
   $this->release($locked,'Pesanan dibatalkan',$actorId);$locked->update(['payment_status'=>'failed','order_status'=>'cancelled']);
  },3);
 }
}
