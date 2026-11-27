<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Order extends Model {
 protected $guarded=[];
 protected function casts():array{return ['expires_at'=>'datetime','paid_at'=>'datetime','fulfilled_at'=>'datetime'];}
 public function user(){return $this->belongsTo(User::class);}
 public function items(){return $this->hasMany(OrderItem::class);}
 public function payment(){return $this->hasOne(Payment::class);}
 public function canSubmitProof():bool{return $this->payment_status==='waiting_payment' && $this->expires_at->isFuture() && $this->order_status!=='cancelled';}
}
