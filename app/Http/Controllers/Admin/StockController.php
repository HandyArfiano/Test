<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\{AdminAction,Product,StockHistory};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
class StockController extends Controller {
 public function index(){return view('admin.stock',['products'=>Product::orderBy('name')->get(),'histories'=>StockHistory::with('product','actor')->latest()->paginate(20)]);}
 public function update(Request $r,Product $product){$data=$r->validate(['change'=>'required|integer|between:-100000,100000|not_in:0','reason'=>'required|string|max:255']);
  DB::transaction(function()use($r,$product,$data){$p=Product::whereKey($product->id)->lockForUpdate()->firstOrFail();$new=$p->stock+$data['change'];if($new<0)throw ValidationException::withMessages(['change'=>'Stok tersedia tidak mencukupi.']);
   $p->update(['stock'=>$new]);StockHistory::create(['product_id'=>$p->id,'actor_id'=>$r->user()->id,'change'=>$data['change'],'balance_after'=>$new,'reason'=>$data['reason']]);
   AdminAction::create(['admin_id'=>$r->user()->id,'action'=>'stock.adjusted','subject_type'=>'product','subject_id'=>$p->id,'detail'=>$data['reason'].' ('.$data['change'].')']);
  },3);return back()->with('success','Stok diperbarui.');}
}
