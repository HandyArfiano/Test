<?php
namespace App\Services;
use App\Models\{AdminAction,Order};
use Illuminate\Support\Facades\{DB,Storage};
use Illuminate\Validation\ValidationException;
class PaymentService {
 public function submitProof(Order $order,\Illuminate\Http\UploadedFile $file):void {
  // Simpan file pribadi sebelum transaksi; hapus jika transaksi atau status gagal.
  $path=$file->store('proofs','local');
  try {DB::transaction(function()use($order,$path){$locked=Order::whereKey($order->id)->lockForUpdate()->firstOrFail();
   if(!$locked->canSubmitProof())throw ValidationException::withMessages(['proof'=>'Batas pembayaran sudah lewat atau status tidak sesuai.']);
   $locked->payment()->update(['proof_path'=>$path,'submitted_at'=>now(),'review_note'=>null]);
   $locked->update(['payment_status'=>'pending_verification']);
  },3);}catch(\Throwable $e){Storage::disk('local')->delete($path);throw $e;}
 }
 public function review(Order $order,int $adminId,bool $approve,?string $note):void {
  DB::transaction(function()use($order,$adminId,$approve,$note){$locked=Order::whereKey($order->id)->lockForUpdate()->firstOrFail();
   if($locked->payment_status!=='pending_verification'||!$locked->payment?->proof_path)
    throw ValidationException::withMessages(['payment'=>'Tidak ada bukti pembayaran yang menunggu verifikasi.']);
   $locked->payment->update(['reviewed_by'=>$adminId,'reviewed_at'=>now(),'review_note'=>$note]);
   if($approve){$locked->update(['payment_status'=>'paid','order_status'=>'processing','paid_at'=>now()]);}
   else {app(OrderService::class)->release($locked,'Bukti pembayaran ditolak',$adminId);$locked->update(['payment_status'=>'failed','order_status'=>'cancelled']);}
   AdminAction::create(['admin_id'=>$adminId,'action'=>$approve?'payment.approved':'payment.rejected','subject_type'=>'order','subject_id'=>$locked->id,'detail'=>$note]);
  },3);
 }
 public function complete(Order $order,int $adminId):void {
  DB::transaction(function()use($order,$adminId){$locked=Order::whereKey($order->id)->lockForUpdate()->firstOrFail();
   if($locked->payment_status!=='paid'||$locked->order_status!=='processing')throw ValidationException::withMessages(['order'=>'Hanya pesanan dibayar dan diproses yang dapat diselesaikan.']);
   $locked->update(['order_status'=>'completed','fulfilled_at'=>now()]);
   AdminAction::create(['admin_id'=>$adminId,'action'=>'order.fulfilled','subject_type'=>'order','subject_id'=>$locked->id]);
  },3);
 }
}
