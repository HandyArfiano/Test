<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Product extends Model {
 protected $guarded=[];
 protected function casts():array{return ['is_active'=>'boolean','is_demo'=>'boolean'];}
 public function category(){return $this->belongsTo(Category::class);}
 public function items(){return $this->hasMany(OrderItem::class);}
}
