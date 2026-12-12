<?php
namespace App\Http\Controllers\Store;
use App\Http\Controllers\Controller; use App\Models\Customer; use Illuminate\Http\Request; use Illuminate\Support\Facades\Hash;
class CustomerAccountController extends Controller {
 public function register(){return view('store.auth.register');}
 public function store(Request $r){$d=$r->validate(['name'=>'required|string|max:255','phone'=>'required|string|max:20','email'=>'nullable|email|max:255','password'=>'required|string|min:8|confirmed']);$existing=Customer::where('phone',$d['phone'])->first();if($existing&&$existing->password)return back()->withErrors(['phone'=>'يوجد حساب مسجل بالفعل بهذا الرقم.'])->withInput($r->except('password','password_confirmation'));$c=$existing??new Customer();$c->fill(['name'=>$d['name'],'phone'=>$d['phone'],'email'=>$d['email']??null,'password'=>Hash::make($d['password']),'is_active'=>true]);$c->save();$r->session()->regenerate();$r->session()->put('store_customer_id',$c->id);return redirect()->route('store.profile');}
 public function loginForm(){return view('store.auth.login');}
 public function login(Request $r){$d=$r->validate(['phone'=>'required|string','password'=>'required|string']);$c=Customer::where('phone',$d['phone'])->whereNotNull('password')->first();if(!$c||!$c->is_active||!Hash::check($d['password'],$c->password))return back()->withErrors(['phone'=>'رقم الهاتف أو كلمة المرور غير صحيحة.'])->onlyInput('phone');$r->session()->regenerate();$r->session()->put('store_customer_id',$c->id);return redirect()->intended(route('store.profile'));}
 public function logout(Request $r){$r->session()->forget('store_customer_id');$r->session()->regenerateToken();return redirect()->route('store.home');}
 public function profile(Request $r){$c=Customer::with(['sales.items'])->findOrFail($r->session()->get('store_customer_id'));return view('store.profile',compact('c'));}
 public function update(Request $r){$c=Customer::findOrFail($r->session()->get('store_customer_id'));$d=$r->validate(['name'=>'required|string|max:255','email'=>'nullable|email|max:255','address'=>'nullable|string|max:2000']);$c->update($d);return back()->with('success','تم تحديث بياناتك.');}
}
