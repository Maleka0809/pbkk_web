<?php

namespace App\Controllers;

use App\Models\ActivityLogModel;
use App\Models\BookingItemModel;
use App\Models\BookingModel;
use App\Models\ETicketModel;
use App\Models\PaymentModel;
use App\Models\UserModel;
use App\Services\BookingService;

class BookingController extends BaseController
{
    public function customerDashboard(): string
    {
        (new BookingService())->expireOverdueBookings();

        $userId       = (int) session()->get('user_id');
        $bookingModel = new BookingModel();
        $ticketModel  = new ETicketModel();

        $bookings = $bookingModel->getBookingsWithDetails($userId);
        $tickets  = $ticketModel->getTicketsByUser($userId);

        return view('customer/dashboard', [
            'title'         => 'Dashboard Pelanggan — TIKETIN',
            'bookings'      => array_slice($bookings, 0, 5),
            'totalBookings' => count($bookings),
            'paidBookings'  => count(array_filter($bookings, static fn($b) => $b['status'] === 'Paid')),
            'validTickets'  => count(array_filter($tickets, static fn($t) => $t['status'] === 'Valid')),
            'tickets'       => array_slice($tickets, 0, 3),
        ]);
    }

    public function index(): string
    {
        (new BookingService())->expireOverdueBookings();

        $userId = (int) session()->get('user_id');
        return view('customer/bookings/index', [
            'title'    => 'Riwayat Pemesanan Tiket — TIKETIN',
            'bookings' => (new BookingModel())->getBookingsWithDetails($userId),
        ]);
    }

    public function store()
    {
        $eventId    = (int) $this->request->getPost('event_id');
        $quantities = (array) $this->request->getPost('qty');
        $method     = (string) ($this->request->getPost('payment_method') ?: 'QRIS');

        $customerInfo = [
            'name'  => (string) ($this->request->getPost('customer_name') ?: session()->get('user_name')),
            'email' => (string) ($this->request->getPost('customer_email') ?: session()->get('user_email')),
            'phone' => (string) $this->request->getPost('customer_phone'),
        ];

        $result = (new BookingService())->createBooking(
            (int) session()->get('user_id'),
            $eventId,
            $quantities,
            $customerInfo,
            $method
        );

        if (! $result['success']) {
            return redirect()->back()->withInput()->with('error', $result['message']);
        }

        return redirect()->to('/customer/bookings/' . $result['booking_code'])
            ->with('success', $result['message']);
    }

    public function show(string $code)
    {
        (new BookingService())->expireOverdueBookings();

        $bookingModel = new BookingModel();
        $booking      = $bookingModel->getByCodeWithDetails($code);

        if (! $booking) {
            return redirect()->to('/customer/bookings')->with('error', 'Data pemesanan tidak ditemukan.');
        }

        // Otorisasi kepemilikan data (PRD 10.2)
        $role = session()->get('role_name');
        if ($role === 'customer' && (int) $booking['user_id'] !== (int) session()->get('user_id')) {
            return redirect()->to('/customer/bookings')->with('error', 'Anda tidak memiliki akses terhadap pemesanan ini.');
        }

        $items   = (new BookingItemModel())->getItemsByBooking((int) $booking['id']);
        $payment = (new PaymentModel())->where('booking_id', $booking['id'])->orderBy('id', 'DESC')->first();

        return view('customer/bookings/show', [
            'title'   => 'Detail Booking ' . $booking['booking_code'] . ' — TIKETIN',
            'booking' => $booking,
            'items'   => $items,
            'payment' => $payment,
        ]);
    }

    public function cancel(string $code)
    {
        $isStaff = in_array(session()->get('role_name'), ['admin', 'organizer'], true);
        $res     = (new BookingService())->cancelBooking($code, (int) session()->get('user_id'), $isStaff);

        return redirect()->back()->with($res['success'] ? 'success' : 'error', $res['message']);
    }

    public function adminIndex(): string
    {
        (new BookingService())->expireOverdueBookings();

        $isOrganizer = (session()->get('role_name') === 'organizer');
        $organizerId = $isOrganizer ? (int) session()->get('user_id') : null;
        $status      = $this->request->getGet('status');

        return view('admin/bookings/index', [
            'title'      => 'Manajemen Data Pemesanan (Bookings) — TIKETIN',
            'bookings'   => (new BookingModel())->getBookingsWithDetails(null, $organizerId, $status),
            'selStatus'  => $status,
            'routeBase'  => $isOrganizer ? 'organizer' : 'admin',
        ]);
    }

    public function profile(): string
    {
        $userId = (int) session()->get('user_id');
        return view('customer/profile', [
            'title' => 'Profil & Riwayat Aktivitas — TIKETIN',
            'user'  => (new UserModel())->find($userId),
            'logs'  => (new ActivityLogModel())->where('user_id', $userId)->orderBy('id', 'DESC')->limit(15)->findAll(),
        ]);
    }

    public function updateProfile()
    {
        $userId    = (int) session()->get('user_id');
        $userModel = new UserModel();

        $update = [
            'name'  => trim((string) $this->request->getPost('name')),
            'phone' => trim((string) $this->request->getPost('phone')),
        ];

        $newPass = (string) $this->request->getPost('new_password');
        if ($newPass !== '') {
            if (strlen($newPass) < 8) {
                return redirect()->back()->with('error', 'Password baru minimal 8 karakter.');
            }
            $update['password'] = password_hash($newPass, PASSWORD_BCRYPT);
        }

        $userModel->update($userId, $update);
        session()->set('user_name', $update['name']);

        (new ActivityLogModel())->record($userId, 'UPDATE_PROFILE', 'Memperbarui profil akun.');
        return redirect()->to('/customer/profile')->with('success', 'Profil akun berhasil diperbarui.');
    }
}
