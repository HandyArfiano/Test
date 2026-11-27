<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\{Order,OrderItem};
use Illuminate\Support\Facades\DB;
class DashboardController extends Controller {
 public function index(){
  $revenue=[];foreach(['hari_ini'=>now()->startOfDay(),'minggu_ini'=>now()->startOfWeek(),'bulan_ini'=>now()->startOfMonth()] as $key=>$start)$revenue[$key]=Order::where('payment_status','paid')->where('paid_at','>=',$start)->sum('total');
  $statuses=Order::select('payment_status',DB::raw('count(*) as total'))->groupBy('payment_status')->pluck('total','payment_status');
  $orderStatuses=Order::select('order_status',DB::raw('count(*) as total'))->groupBy('order_status')->pluck('total','order_status');
  $chart=Order::selectRaw('DATE(paid_at) as day, SUM(total) as amount')->where('payment_status','paid')->where('paid_at','>=',now()->subDays(13)->startOfDay())->groupBy('day')->orderBy('day')->get();
  $top=OrderItem::selectRaw('product_name, SUM(quantity) as sold')->whereHas('order',fn($q)=>$q->where('payment_status','paid'))->groupBy('product_name')->orderByDesc('sold')->limit(5)->get();
  return view('admin.dashboard',compact('revenue','statuses','orderStatuses','chart','top'));
 }
}
