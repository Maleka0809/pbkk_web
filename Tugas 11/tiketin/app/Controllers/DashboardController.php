<?php

namespace App\Controllers;

use App\Models\ActivityLogModel;
use App\Models\BookingModel;
use App\Models\CheckInModel;
use App\Models\RoleModel;
use App\Models\UserModel;
use App\Services\BookingService;
use App\Services\ReportService;

class DashboardController extends BaseController
{
    public function admin(): string
    {
        (new BookingService())->expireOverdueBookings();

        $reportService = new ReportService();
        $bookingModel  = new BookingModel();
        $checkInModel  = new CheckInModel();

        return view('admin/dashboard', [
            'title'          => 'Super Admin Dashboard — TIKETIN',
            'portalRole'     => 'admin',
            'metrics'        => $reportService->getDashboardMetrics(null),
            'recentBookings' => array_slice($bookingModel->getBookingsWithDetails(), 0, 6),
            'recentCheckIns' => $checkInModel->getRecentCheckIns(null, null, 5),
        ]);
    }

    public function organizer(): string
    {
        (new BookingService())->expireOverdueBookings();

        $organizerId   = (session()->get('role_name') === 'organizer') ? (int) session()->get('user_id') : null;
        $reportService = new ReportService();
        $bookingModel  = new BookingModel();
        $checkInModel  = new CheckInModel();

        return view('admin/dashboard', [
            'title'          => 'Event Organizer Dashboard — TIKETIN',
            'portalRole'     => 'organizer',
            'metrics'        => $reportService->getDashboardMetrics($organizerId),
            'recentBookings' => array_slice($bookingModel->getBookingsWithDetails(null, $organizerId), 0, 6),
            'recentCheckIns' => $checkInModel->getRecentCheckIns(null, $organizerId, 5),
        ]);
    }

    public function users(): string
    {
        $keyword = $this->request->getGet('q');
        $role    = $this->request->getGet('role');

        $userModel = new UserModel();
        $roleModel = new RoleModel();

        return view('admin/users/index', [
            'title'   => 'Manajemen Pengguna & Role — TIKETIN',
            'users'   => $userModel->getUsersWithRole($keyword, $role),
            'roles'   => $roleModel->findAll(),
            'keyword' => $keyword,
            'selRole' => $role,
        ]);
    }

    public function storeUser()
    {
        $rules = [
            'name'     => 'required|min_length[3]|max_length[120]',
            'email'    => 'required|valid_email|is_unique[users.email]',
            'role_id'  => 'required|is_natural_no_zero',
            'password' => 'required|min_length[8]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userModel = new UserModel();
        $userModel->insert([
            'role_id'  => (int) $this->request->getPost('role_id'),
            'name'     => trim((string) $this->request->getPost('name')),
            'email'    => strtolower(trim((string) $this->request->getPost('email'))),
            'phone'    => trim((string) $this->request->getPost('phone')),
            'password' => password_hash((string) $this->request->getPost('password'), PASSWORD_BCRYPT),
            'status'   => 'active',
        ]);

        (new ActivityLogModel())->record((int) session()->get('user_id'), 'ADMIN_CREATE_USER', 'Admin menambahkan akun pengguna baru: ' . $this->request->getPost('email'));

        return redirect()->to('/admin/users')->with('success', 'Akun pengguna baru berhasil ditambahkan.');
    }

    public function toggleUserStatus(int $id)
    {
        if ($id === (int) session()->get('user_id')) {
            return redirect()->back()->with('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');
        }

        $userModel = new UserModel();
        $user      = $userModel->find($id);
        if (! $user) {
            return redirect()->back()->with('error', 'Pengguna tidak ditemukan.');
        }

        $newStatus = ($user['status'] === 'active') ? 'inactive' : 'active';
        $userModel->update($id, ['status' => $newStatus]);

        (new ActivityLogModel())->record((int) session()->get('user_id'), 'ADMIN_TOGGLE_USER', "Mengubah status akun {$user['email']} menjadi {$newStatus}.");

        return redirect()->to('/admin/users')->with('success', "Status akun {$user['name']} berhasil diubah menjadi {$newStatus}.");
    }

    public function settings(): string
    {
        $logs = (new ActivityLogModel())
            ->select('activity_logs.*, users.name as user_name, users.email as user_email')
            ->join('users', 'users.id = activity_logs.user_id', 'left')
            ->orderBy('activity_logs.id', 'DESC')
            ->limit(40)
            ->findAll();

        return view('admin/settings', [
            'title' => 'Konfigurasi Sistem & Audit Log — TIKETIN',
            'logs'  => $logs,
        ]);
    }
}
