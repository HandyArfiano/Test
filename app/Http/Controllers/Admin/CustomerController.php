<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
class CustomerController extends Controller {
 public function index(Request $r){$q=User::where('role','customer')->withCount('orders');if($r->filled('q'))$q->where(fn($q)=>$q->where('name','like','%'.substr($r->q,0,100).'%')->orWhere('email','like','%'.substr($r->q,0,100).'%'));return view('admin.customers.index',['customers'=>$q->latest()->paginate(20)->withQueryString()]);}
 public function show(User $user){abort_unless($user->role==='customer',404);return view('admin.customers.show',['customer'=>$user,'orders'=>$user->orders()->latest()->paginate(20)]);}
}
