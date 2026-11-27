<?php
namespace App\Http\Controllers\Auth;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth,Hash};
class AuthController extends Controller {
 public function loginForm(){return view('auth.login');}
 public function registerForm(){return view('auth.register');}
 public function login(Request $request){$data=$request->validate(['email'=>'required|email','password'=>'required|string']);
  if(!Auth::attempt($data,$request->boolean('remember'))){return back()->withErrors(['email'=>'Email atau kata sandi salah.'])->onlyInput('email');}
  $request->session()->regenerate();return redirect()->intended(auth()->user()->isAdmin()?route('admin.dashboard'):route('home'));
 }
 public function register(Request $request){$data=$request->validate(['name'=>'required|string|max:120','email'=>'required|email|max:255|unique:users','password'=>'required|string|min:10|confirmed']);
  $user=User::create(['name'=>$data['name'],'email'=>$data['email'],'password'=>Hash::make($data['password']),'role'=>'customer']);Auth::login($user);$request->session()->regenerate();return redirect()->intended(route('home'));
 }
 public function logout(Request $request){Auth::logout();$request->session()->invalidate();$request->session()->regenerateToken();return redirect()->route('home');}
}
