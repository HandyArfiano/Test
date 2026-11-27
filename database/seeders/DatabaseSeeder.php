<?php
namespace Database\Seeders;
use App\Models\Category;
use App\Models\Product;
use App\Models\StockHistory;
use Illuminate\Database\Seeder;
class DatabaseSeeder extends Seeder {
 public function run():void {
  foreach ([['AI Tools','ai-tools'],['Software','software'],['Langganan','langganan'],['Layanan Digital','layanan-digital']] as [$name,$slug]) Category::firstOrCreate(['slug'=>$slug],['name'=>$name,'description'=>'Kategori contoh untuk demonstrasi','is_active'=>true]);
  foreach ([['Paket Contoh AI Writing','paket-contoh-ai-writing','ai-tools',49000],['Paket Contoh Cloud Notes','paket-contoh-cloud-notes','software',29000],['Sesi Konsultasi Digital Demo','sesi-konsultasi-digital-demo','layanan-digital',99000]] as [$name,$slug,$category,$price]) {
   $product=Product::firstOrCreate(['slug'=>$slug],['name'=>$name,'category_id'=>Category::where('slug',$category)->value('id'),'description'=>'PRODUK DEMO untuk menguji alur toko. Belum ada lisensi atau layanan nyata.','price'=>$price,'stock'=>10,'benefits'=>'Simulasi checkout dan verifikasi pembayaran manual.','license_info'=>'Demo saja; tidak termasuk akses produk nyata.','is_demo'=>true,'is_active'=>true]);
   if($product->wasRecentlyCreated)StockHistory::create(['product_id'=>$product->id,'change'=>10,'balance_after'=>10,'reason'=>'Stok awal produk demo']);
  }
}
}
