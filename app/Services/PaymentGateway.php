<?php
namespace App\Services;
use App\Models\Order;
/** Integrasi gateway tidak aktif. Implementasi harus memverifikasi tanda tangan callback,
 * nomor pesanan, mata uang dan nominal, lalu mengunci order serta memproses event idempoten.
 * Jangan pernah menerima status paid dari browser atau dari unggahan bukti.
 */
interface PaymentGateway {
 public function createPayment(Order $order):array;
 public function verifyNotification(array $payload,array $headers):array;
}
