<?php
namespace App\Http\Controllers;
use App\Models\{Category,Product};
use Illuminate\Http\Request;
class StoreController extends Controller {
 public function home(){return view('home',['featured'=>Product::with('category')->where('is_active',true)->whereHas('category',fn($q)=>$q->where('is_active',true))->latest()->take(6)->get(),'categories'=>Category::where('is_active',true)->get()]);}
 public function index(Request $request){$data=$request->validate(['q'=>'nullable|string|max:100','category'=>'nullable|string|max:180','min'=>'nullable|integer|min:0','max'=>'nullable|integer|min:0','sort'=>'nullable|in:newest,price_asc,price_desc,name']);
  $query=Product::with('category')->where('is_active',true)->whereHas('category',fn($q)=>$q->where('is_active',true));
  if($data['q']??null)$query->where(function($q)use($data){$q->where('name','like','%'.$data['q'].'%')->orWhere('description','like','%'.$data['q'].'%');});
  if($data['category']??null)$query->whereHas('category',fn($q)=>$q->where('slug',$data['category']));
  if(isset($data['min']))$query->where('price','>=',$data['min']);if(isset($data['max']))$query->where('price','<=',$data['max']);
  match($data['sort']??'newest'){'price_asc'=>$query->orderBy('price'),'price_desc'=>$query->orderByDesc('price'),'name'=>$query->orderBy('name'),default=>$query->latest()};
  return view('products.index',['products'=>$query->paginate(12)->withQueryString(),'categories'=>Category::where('is_active',true)->get()]);
 }
 public function show(string $slug){$product=Product::with('category')->where('slug',$slug)->where('is_active',true)->whereHas('category',fn($q)=>$q->where('is_active',true))->firstOrFail();return view('products.show',compact('product'));}
}
