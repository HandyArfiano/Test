<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\{AdminAction,PaymentMethod};
use Illuminate\Http\Request;
class PaymentMethodController extends Controller {
 public function index(){return view('admin.payment-methods',['methods'=>PaymentMethod::latest()->paginate(15)]);}
 private function valid(Request $r):array{return $r->validate(['name'=>'required|string|max:120','type'=>'required|in:bank,ewallet','account_name'=>'required|string|max:120','account_number'=>'required|string|max:100','instructions'=>'nullable|string|max:2000','is_active'=>'nullable|boolean']);}
 public function store(Request $r){$m=PaymentMethod::create(array_merge($this->valid($r),['is_active'=>$r->boolean('is_active')]));$this->audit($r,'method.created',$m);return back()->with('success','Metode pembayaran dibuat.');}
 public function update(Request $r,PaymentMethod $paymentMethod){$paymentMethod->update(array_merge($this->valid($r),['is_active'=>$r->boolean('is_active')]));$this->audit($r,'method.updated',$paymentMethod);return back()->with('success','Metode diperbarui.');}
 public function destroy(Request $r,PaymentMethod $paymentMethod){$this->audit($r,'method.deleted',$paymentMethod);$paymentMethod->delete();return back()->with('success','Metode dihapus; snapshot pesanan lama tetap tersimpan.');}
 private function audit(Request $r,string $action,PaymentMethod $m):void{AdminAction::create(['admin_id'=>$r->user()->id,'action'=>$action,'subject_type'=>'payment_method','subject_id'=>$m->id]);}
}
