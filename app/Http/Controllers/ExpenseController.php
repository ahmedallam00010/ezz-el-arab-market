<?php
namespace App\Http\Controllers;
use App\Models\Expense;use Illuminate\Http\Request;use Illuminate\Support\Facades\Auth;
class ExpenseController extends Controller{
 public function index(Request $r){$expenses=Expense::with('user')->when($r->from,fn($q)=>$q->whereDate('expense_date','>=',$r->from))->when($r->to,fn($q)=>$q->whereDate('expense_date','<=',$r->to))->when($r->category,fn($q)=>$q->where('category',$r->category))->latest('expense_date')->paginate(25)->withQueryString();$total=Expense::query()->when($r->from,fn($q)=>$q->whereDate('expense_date','>=',$r->from))->when($r->to,fn($q)=>$q->whereDate('expense_date','<=',$r->to))->sum('amount');return view('expenses.index',compact('expenses','total'));}
 public function store(Request $r){$v=$r->validate(['title'=>'required|string|max:255','category'=>'required|string|max:100','description'=>'nullable|string','amount'=>'required|numeric|gt:0','payment_method'=>'required|in:cash,card,wallet,bank','expense_date'=>'required|date','notes'=>'nullable|string']);$v['user_id']=Auth::id();Expense::create($v);return back()->with('success','تم تسجيل المصروف.');}
 public function destroy(Expense $expense){$expense->delete();return back()->with('success','تم حذف المصروف.');}
}
