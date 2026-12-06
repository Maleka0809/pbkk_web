<?php

namespace App\Controllers;

use App\Models\BookingModel;
use App\Models\PaymentModel;
use App\Services\PaymentService;

class PaymentController extends BaseController
{
    public function pay()
    {
        $bookingCode = (string) $this->request->getPost('booking_code');
        $method      = (string) ($this->request->getPost('payment_method') ?: 'QRIS');

        $booking = (new BookingModel())->where('booking_code', $bookingCode)->first();
        if (! $booking || (int) $booking['user_id'] !== (int) session()->get('user_id')) {
            return redirect()->to('/customer/bookings')->with('error', 'Data booking tidak valid.');
        }

        // Jika metode Manual Confirmation, simpan metode dan tunggu verifikasi Admin/Organizer
        if ($method === 'Manual Confirmation') {
            $payModel = new PaymentModel();
            $pay      = $payModel->where('booking_id', $booking['id'])->orderBy('id', 'DESC')->first();
            if ($pay) {
                $payModel->update($pay['id'], ['payment_method' => 'Manual Confirmation']);
            }
            return redirect()->to('/customer/bookings/' . $bookingCode)
                ->with('success', 'Konfirmasi pembayaran manual tercatat. Menunggu verifikasi Admin / Organizer.');
        }

        // Simulasi Payment Gateway Sandbox instan (QRIS / Virtual Account / E-Wallet / Transfer Bank)
        $result = (new PaymentService())->markBookingPaid(
            $bookingCode,
            $method,
            (int) session()->get('user_id')
        );

        if (! $result['success']) {
            return redirect()->to('/customer/bookings/' . $bookingCode)->with('error', $result['message']);
        }

        return redirect()->to('/customer/tickets')->with('success', $result['message']);
    }

    public function index(): string
    {
        $isOrganizer = (session()->get('role_name') === 'organizer');
        $organizerId = $isOrganizer ? (int) session()->get('user_id') : null;

        return view('admin/payments/index', [
            'title'     => 'Transaksi & Verifikasi Pembayaran — TIKETIN',
            'payments'  => (new PaymentModel())->getPaymentsWithDetails($organizerId),
            'routeBase' => $isOrganizer ? 'organizer' : 'admin',
        ]);
    }

    public function verify(string $bookingCode)
    {
        $result = (new PaymentService())->markBookingPaid(
            $bookingCode,
            null,
            (int) session()->get('user_id')
        );

        return redirect()->back()->with($result['success'] ? 'success' : 'error', $result['message']);
    }

    /**
     * Endpoint Webhook Payment Gateway (POST /webhooks/payment) — PRD 10.2 & 11.5
     * Memverifikasi HMAC-SHA256 signature & menerapkan idempotency key.
     */
    public function webhook()
    {
        $rawBody   = (string) $this->request->getBody();
        $signature = (string) $this->request->getHeaderLine('X-Tiketin-Signature');

        $paymentService = new PaymentService();
        if (! $paymentService->verifyWebhookSignature($rawBody, $signature)) {
            return $this->response->setStatusCode(401)->setJSON([
                'status'  => 'error',
                'message' => 'Invalid webhook signature.',
            ]);
        }

        $data = json_decode($rawBody, true);
        if (! is_array($data) || empty($data['booking_code']) || empty($data['gateway_event_id'])) {
            return $this->response->setStatusCode(400)->setJSON([
                'status'  => 'error',
                'message' => 'Malformed webhook payload.',
            ]);
        }

        $result = $paymentService->markBookingPaid(
            (string) $data['booking_code'],
            $data['payment_method'] ?? 'QRIS',
            null,
            (string) $data['gateway_event_id'],
            $rawBody
        );

        return $this->response->setStatusCode($result['success'] ? 200 : 422)->setJSON($result);
    }
}
