<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class ProductRequest extends FormRequest {
 public function authorize():bool{return $this->user()?->isAdmin()??false;}
 public function rules():array{return ['category_id'=>['required',Rule::exists('categories','id')],'name'=>'required|string|max:180','slug'=>['required','alpha_dash','max:180',Rule::unique('products','slug')->ignore($this->route('product')?->id)],'description'=>'required|string|max:10000','price'=>'required|integer|min:0|max:1000000000','image'=>'nullable|image|mimes:jpeg,png,webp|max:4096','benefits'=>'nullable|string|max:3000','license_info'=>'nullable|string|max:3000','is_active'=>'nullable|boolean','is_demo'=>'nullable|boolean'];}
}
