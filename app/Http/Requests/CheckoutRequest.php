<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class CheckoutRequest extends FormRequest {
 public function authorize():bool{return $this->user()!==null;}
 public function rules():array{return ['name'=>['required','string','max:120'],'email'=>['required','email','max:255'],'whatsapp'=>['required','regex:/^\+?[0-9]{9,16}$/'],'payment_method_id'=>['required',Rule::exists('payment_methods','id')->where('is_active',true)]];}
}
