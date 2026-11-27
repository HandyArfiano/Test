<?php
namespace Tests\Feature;
use App\Models\{Category,Order,PaymentMethod,Product,User};
use App\Services\{OrderService,PaymentService};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
class StoreFlowTest extends TestCase {
 use RefreshDatabase;
 private function setupStore():array {
  $customer=User::create(['name'=>'Pembeli','email'=>'buyer@example.test','password'=>'password-long','role'=>'customer']);
  $admin=User::create(['name'=>'Admin','email'=>'admin@example.test','password'=>'password-long','role'=>'admin']);
  $category=Category::create(['name'=>'AI','slug'=>'ai','is_active'=>true]);
  $product=Product::create(['category_id'=>$category->id,'name'=>'Demo','slug'=>'demo','description'=>'Produk contoh','price'=>49000,'stock'=>2,'is_active'=>true]);
  $method=PaymentMethod::create(['name'=>'Bank Uji','type'=>'bank','account_name'=>'Pemilik','account_number'=>'123456','is_active'=>true]);
  return [$customer,$admin,$product,$method];
 }
 private function checkout(User $customer,Product $product,PaymentMethod $method):Order {
  return app(OrderService::class)->create($customer,['name'=>'Pembeli','email'=>$customer->email,'whatsapp'=>'628123456789','payment_method_id'=>$method->id],[$product->id=>1]);
 }
 public function test_public_registration_cannot_create_admin_and_customer_cannot_access_admin():void {
  $this->post('/register',['name'=>'Baru','email'=>'new@example.test','password'=>'password-long','password_confirmation'=>'password-long','role'=>'admin'])->assertRedirect();
  $this->assertDatabaseHas('users',['email'=>'new@example.test','role'=>'customer']);$this->get('/admin')->assertForbidden();
 }
 public function test_order_is_private_and_proof_requires_admin_verification():void {
  [$buyer,$admin,$p,$m]=$this->setupStore();$order=$this->checkout($buyer,$p,$m);
  $other=User::create(['name'=>'Orang lain','email'=>'other@example.test','password'=>'password-long','role'=>'customer']);
  $this->actingAs($other)->get('/orders/'.$order->id)->assertForbidden();
  Storage::fake('local');$this->actingAs($buyer)->post('/orders/'.$order->id.'/proof',['proof'=>UploadedFile::fake()->image('bukti.jpg')])->assertRedirect();
  $this->assertSame('pending_verification',$order->fresh()->payment_status);
  $this->actingAs($admin)->post('/admin/orders/'.$order->id.'/review',['decision'=>'approve'])->assertRedirect();
  $this->assertSame('paid',$order->fresh()->payment_status);$this->assertNotNull($order->fresh()->paid_at);
  $this->post('/admin/orders/'.$order->id.'/review',['decision'=>'approve'])->assertSessionHasErrors('payment');
  $this->assertSame(1,Order::where('payment_status','paid')->count());
 }
 public function test_http_checkout_reserves_stock_and_creates_payment_snapshot():void {
  [$buyer,$admin,$p,$m]=$this->setupStore();
  $this->actingAs($buyer)->withSession(['cart'=>[$p->id=>1]])->post('/checkout',['name'=>'Pembeli','email'=>$buyer->email,'whatsapp'=>'628123456789','payment_method_id'=>$m->id])->assertRedirect();
  $this->assertSame(1,$p->fresh()->stock);$this->assertDatabaseHas('orders',['user_id'=>$buyer->id,'total'=>49000,'payment_status'=>'waiting_payment']);
  $this->assertDatabaseHas('payments',['amount'=>49000,'account_number'=>'123456']);
 }
 public function test_reservation_prevents_oversell_and_expiry_releases_once():void {
  [$buyer,$admin,$p,$m]=$this->setupStore();$order=$this->checkout($buyer,$p,$m);
  $this->assertSame(1,$p->fresh()->stock);$this->checkout($buyer,$p,$m);$this->assertSame(0,$p->fresh()->stock);
  try{$this->checkout($buyer,$p,$m);$this->fail('Expected insufficient stock');}catch(\Illuminate\Validation\ValidationException $e){}
  $order->update(['expires_at'=>now()->subMinute()]);app(OrderService::class)->expire($order->id);app(OrderService::class)->expire($order->id);
  $this->assertSame(1,$p->fresh()->stock);$this->assertSame('expired',$order->fresh()->payment_status);
 }
 public function test_rejection_releases_stock_and_reports_only_paid_orders():void {
  [$buyer,$admin,$p,$m]=$this->setupStore();$paid=$this->checkout($buyer,$p,$m);$rejected=$this->checkout($buyer,$p,$m);
  foreach([$paid,$rejected] as $o){$o->update(['payment_status'=>'pending_verification']);$o->payment->update(['proof_path'=>'proofs/test.jpg']);}
  app(PaymentService::class)->review($paid,$admin->id,true,null);app(PaymentService::class)->review($rejected,$admin->id,false,'Tidak cocok');
  $this->assertSame(1,$p->fresh()->stock);
  $this->actingAs($admin)->get('/admin/reports?period=day')->assertOk()->assertSee('49.000');
  $this->get('/admin/reports/excel?period=day')->assertOk()->assertHeader('content-type','application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
  $this->get('/admin/reports/pdf?period=day')->assertOk();
  $this->assertDatabaseHas('orders',['id'=>$rejected->id,'payment_status'=>'failed']);
 }
}
