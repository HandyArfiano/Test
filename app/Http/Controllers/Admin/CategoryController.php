<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\{AdminAction,Category};
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
class CategoryController extends Controller {
 public function index(){return view('admin.categories',['categories'=>Category::withCount('products')->paginate(15)]);}
 private function valid(Request $r,?Category $category=null):array{return $r->validate(['name'=>'required|string|max:180','slug'=>['required','alpha_dash','max:180',Rule::unique('categories','slug')->ignore($category?->id)],'description'=>'nullable|string|max:2000','is_active'=>'nullable|boolean']);}
 public function store(Request $r){$data=$this->valid($r);$c=Category::create(array_merge($data,['is_active'=>$r->boolean('is_active')]));$this->audit($r,'category.created',$c);return back()->with('success','Kategori ditambahkan.');}
 public function update(Request $r,Category $category){$data=$this->valid($r,$category);$category->update(array_merge($data,['is_active'=>$r->boolean('is_active')]));$this->audit($r,'category.updated',$category);return back()->with('success','Kategori diperbarui.');}
 public function destroy(Request $r,Category $category){if($category->products()->exists())return back()->withErrors(['category'=>'Pindahkan atau nonaktifkan produk terlebih dahulu.']);$this->audit($r,'category.deleted',$category);$category->delete();return back()->with('success','Kategori dihapus.');}
 private function audit(Request $r,string $action,Category $c):void{AdminAction::create(['admin_id'=>$r->user()->id,'action'=>$action,'subject_type'=>'category','subject_id'=>$c->id]);}
}
