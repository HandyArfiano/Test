<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRequest;
use App\Models\{AdminAction,Category,Product,StockHistory};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB,Storage};
class ProductController extends Controller {
 public function index(Request $r){$q=Product::with('category')->latest();if($r->filled('q'))$q->where('name','like','%'.substr($r->q,0,100).'%');return view('admin.products.index',['products'=>$q->paginate(15)->withQueryString()]);}
 public function create(){return view('admin.products.form',['product'=>new Product,'categories'=>Category::orderBy('name')->get()]);}
 public function edit(Product $product){return view('admin.products.form',['product'=>$product,'categories'=>Category::orderBy('name')->get()]);}
 public function store(ProductRequest $r){$data=$r->safe()->except('image');$data['is_active']=$r->boolean('is_active');$data['is_demo']=$r->boolean('is_demo');$data['stock']=0;
  if($r->hasFile('image'))$data['image_path']=$r->file('image')->store('products','public');
  $p=Product::create($data);$this->audit($r,'product.created',$p);return redirect()->route('admin.products.index')->with('success','Produk dibuat. Tambahkan stok pada menu Stok.');}
 public function update(ProductRequest $r,Product $product){$data=$r->safe()->except('image');$data['is_active']=$r->boolean('is_active');$data['is_demo']=$r->boolean('is_demo');
  $old=$product->image_path;if($r->hasFile('image'))$data['image_path']=$r->file('image')->store('products','public');$product->update($data);if($old&&$old!==$product->image_path)Storage::disk('public')->delete($old);
  $this->audit($r,'product.updated',$product);return redirect()->route('admin.products.index')->with('success','Produk diperbarui.');}
 public function destroy(Request $r,Product $product){if($product->items()->exists()||StockHistory::where('product_id',$product->id)->exists()){$product->update(['is_active'=>false]);$this->audit($r,'product.archived',$product);return back()->with('success','Produk dengan riwayat pesanan diarsipkan.');}
  $this->audit($r,'product.deleted',$product);$path=$product->image_path;$product->delete();if($path)Storage::disk('public')->delete($path);return back()->with('success','Produk dihapus.');}
 private function audit(Request $r,string $action,Product $p):void{AdminAction::create(['admin_id'=>$r->user()->id,'action'=>$action,'subject_type'=>'product','subject_id'=>$p->id]);}
}
