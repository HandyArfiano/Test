<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
class ReportController extends Controller {
 private function report(Request $r):array {
  $d=$r->validate(['period'=>'nullable|in:day,week,month,year,range','from'=>'required_if:period,range|nullable|date_format:Y-m-d','to'=>'required_if:period,range|nullable|date_format:Y-m-d|after_or_equal:from']);$period=$d['period']??'month';$now=now();
  [$start,$end]=match($period){'day'=>[$now->copy()->startOfDay(),$now->copy()->endOfDay()],'week'=>[$now->copy()->startOfWeek(),$now->copy()->endOfWeek()],'year'=>[$now->copy()->startOfYear(),$now->copy()->endOfYear()],'range'=>[Carbon::createFromFormat('Y-m-d',$d['from'])->startOfDay(),Carbon::createFromFormat('Y-m-d',$d['to'])->endOfDay()],default=>[$now->copy()->startOfMonth(),$now->copy()->endOfMonth()]};
  $orders=Order::with('items')->where('payment_status','paid')->whereBetween('paid_at',[$start,$end])->orderBy('paid_at')->get();
  return ['orders'=>$orders,'start'=>$start,'end'=>$end,'period'=>$period,'total'=>$orders->sum('total'),'count'=>$orders->count(),'sold'=>$orders->sum(fn($o)=>$o->items->sum('quantity'))];
 }
 public function index(Request $r){return view('admin.reports.index',$this->report($r));}
 public function pdf(Request $r){$data=$this->report($r);return Pdf::loadView('admin.reports.pdf',$data)->setPaper('a4','landscape')->download('funtech-laporan-'.$data['start']->format('Ymd').'-'.$data['end']->format('Ymd').'.pdf');}
 public function excel(Request $r){$data=$this->report($r);$book=new Spreadsheet();$sheet=$book->getActiveSheet();$sheet->setTitle('Pendapatan');
  $meta=[['FunTech.Ai — Laporan Pendapatan'],['Periode',$data['start']->format('Y-m-d H:i'),$data['end']->format('Y-m-d H:i')],['Zona waktu','Asia/Jakarta'],['Definisi','Pesanan dengan payment_status paid, berdasarkan paid_at; total snapshot pesanan'],['Transaksi',$data['count']],['Produk terjual',$data['sold']],['Pendapatan (IDR)',$data['total']],[],['No. pesanan','Dibayar pada','Customer','Email','Jumlah produk','Total (IDR)']];
  foreach($meta as $i=>$line)foreach($line as $j=>$value)$sheet->setCellValueExplicit([$j+1,$i+1],(string)$value,is_numeric($value)?DataType::TYPE_NUMERIC:DataType::TYPE_STRING);
  $row=10;foreach($data['orders'] as $o){foreach([$o->number,$o->paid_at->format('Y-m-d H:i'),$o->buyer_name,$o->buyer_email,$o->items->sum('quantity'),$o->total] as $j=>$value)$sheet->setCellValueExplicit([$j+1,$row],(string)$value,$j>=4?DataType::TYPE_NUMERIC:DataType::TYPE_STRING);$row++;}
  foreach(range('A','F') as $col)$sheet->getColumnDimension($col)->setAutoSize(true);$sheet->getStyle('A9:F9')->getFont()->setBold(true);
  $path=tempnam(sys_get_temp_dir(),'funtech-');(new Xlsx($book))->save($path);$book->disconnectWorksheets();return response()->download($path,'funtech-laporan-'.$data['start']->format('Ymd').'-'.$data['end']->format('Ymd').'.xlsx')->deleteFileAfterSend(true);
 }
}
