<?php
namespace App\Console\Commands;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Console\Command;
class ExpireOrders extends Command {
 protected $signature='orders:expire';protected $description='Lepaskan stok pesanan yang belum dibayar dan sudah lewat batas waktu';
 public function handle(OrderService $service):int {
  Order::where('payment_status','waiting_payment')->where('expires_at','<=',now())->select('id')->chunkById(100,function($orders)use($service){foreach($orders as $order)$service->expire($order->id);});return self::SUCCESS;
 }
}
