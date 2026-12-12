<?php
namespace App\Http\Controllers;
use App\Models\{Sale,Purchase,ProductVariant,Customer,Supplier,Expense};
class DashboardController extends Controller
{
 public function index(){ $today=now()->toDateString();$stats=['sales'=>Sale::whereDate('sold_at',$today)->whereNotIn('status',['pending','cancelled'])->sum('total'),'purchases'=>Purchase::whereDate('purchased_at',$today)->sum('total'),'expenses'=>Expense::whereDate('expense_date',$today)->sum('amount'),'customers'=>Customer::count(),'suppliers'=>Supplier::count(),'low_stock'=>ProductVariant::whereColumn('stock_quantity','<=','minimum_stock')->where('is_active',true)->count(),'pending_orders'=>Sale::where('status','pending')->count()];$recentSales=Sale::latest('sold_at')->limit(7)->get();return view('dashboard',compact('stats','recentSales')); }
}
