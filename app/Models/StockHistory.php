<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class StockHistory extends Model {protected $guarded=[];public function product(){return $this->belongsTo(Product::class);}public function actor(){return $this->belongsTo(User::class,'actor_id');}}
