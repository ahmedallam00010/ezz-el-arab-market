<?php
namespace App\Http\Middleware;
use Closure; use Illuminate\Http\Request; use App\Models\Customer;
class EnsureCustomerSession { public function handle(Request $request, Closure $next){$id=$request->session()->get('store_customer_id');if(!$id||!Customer::whereKey($id)->where('is_active',true)->exists())return redirect()->route('store.login.form');return $next($request);} }
