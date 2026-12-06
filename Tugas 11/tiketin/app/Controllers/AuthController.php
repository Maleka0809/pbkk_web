<?php

namespace App\Controllers;

use App\Models\ActivityLogModel;
use App\Models\RoleModel;
use App\Models\UserModel;

class AuthController extends BaseController
{
    public function login()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to($this->dashboardByRole(session()->get('role_name')));
        }
        return view('auth/login', ['title' => 'Masuk Akun — TIKETIN']);
    }

    public function processLogin()
    {
        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required|min_length[6]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $email    = strtolower(trim((string) $this->request->getPost('email')));
        $password = (string) $this->request->getPost('password');

        $userModel = new UserModel();
        $user      = $userModel->findByEmailWithRole($email);

        if (! $user || ! password_verify($password, $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Email atau password yang Anda masukkan salah.');
        }

        if ($user['status'] !== 'active') {
            return redirect()->back()->withInput()->with('error', 'Akun Anda sedang dinonaktifkan oleh Administrator.');
        }

        // Regenerasi Session ID untuk mencegah Session Fixation (NFR-002 & Security Best Practice)
        session()->regenerate(true);
        session()->set([
            'isLoggedIn' => true,
            'user_id'    => (int) $user['id'],
            'user_name'  => $user['name'],
            'user_email' => $user['email'],
            'role_id'    => (int) $user['role_id'],
            'role_name'  => $user['role_name'],
            'role_label' => $user['role_label'],
        ]);

        (new ActivityLogModel())->record((int) $user['id'], 'AUTH_LOGIN', "Login berhasil sebagai {$user['role_label']}.");

        return redirect()->to($this->dashboardByRole($user['role_name']))
            ->with('success', 'Selamat datang kembali, ' . $user['name'] . '!');
    }

    public function register()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to($this->dashboardByRole(session()->get('role_name')));
        }
        return view('auth/register', ['title' => 'Daftar Akun Pelanggan — TIKETIN']);
    }

    public function processRegister()
    {
        $rules = [
            'name'             => 'required|min_length[3]|max_length[120]',
            'email'            => 'required|valid_email|is_unique[users.email]',
            'phone'            => 'required|min_length[8]|max_length[25]',
            'password'         => 'required|min_length[8]',
            'password_confirm' => 'required|matches[password]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $roleModel    = new RoleModel();
        $customerRole = $roleModel->where('role_name', 'customer')->first();
        $roleId       = (int) ($customerRole['id'] ?? 4);

        $userModel = new UserModel();
        $userId = $userModel->insert([
            'role_id'  => $roleId,
            'name'     => trim((string) $this->request->getPost('name')),
            'email'    => strtolower(trim((string) $this->request->getPost('email'))),
            'phone'    => trim((string) $this->request->getPost('phone')),
            'password' => password_hash((string) $this->request->getPost('password'), PASSWORD_BCRYPT),
            'status'   => 'active',
        ]);

        (new ActivityLogModel())->record((int) $userId, 'AUTH_REGISTER', 'Registrasi akun Customer baru berhasil.');

        return redirect()->to('/login')->with('success', 'Registrasi akun berhasil! Silakan login menggunakan email dan password Anda.');
    }

    public function forgotPassword(): string
    {
        return view('auth/forgot_password', ['title' => 'Reset Password — TIKETIN']);
    }

    public function processForgotPassword()
    {
        $email       = strtolower(trim((string) $this->request->getPost('email')));
        $newPassword = (string) $this->request->getPost('new_password');

        if (! filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($newPassword) < 8) {
            return redirect()->back()->withInput()->with('error', 'Masukkan email valid dan password baru minimal 8 karakter.');
        }

        $userModel = new UserModel();
        $user      = $userModel->findByEmailWithRole($email);
        if (! $user) {
            return redirect()->back()->withInput()->with('error', 'Email tidak ditemukan pada sistem TIKETIN.');
        }

        $userModel->update($user['id'], [
            'password'    => password_hash($newPassword, PASSWORD_BCRYPT),
            'reset_token' => bin2hex(random_bytes(16)),
        ]);

        (new ActivityLogModel())->record((int) $user['id'], 'PASSWORD_RESET', 'Pengguna melakukan reset password.');

        return redirect()->to('/login')->with('success', 'Password berhasil diperbarui! Silakan login dengan password baru Anda.');
    }

    public function logout()
    {
        $uid = session()->get('user_id');
        if ($uid) {
            (new ActivityLogModel())->record((int) $uid, 'AUTH_LOGOUT', 'Pengguna logout dari sistem.');
        }
        session()->destroy();
        return redirect()->to('/login')->with('success', 'Anda telah berhasil keluar dari sesi akun.');
    }

    private function dashboardByRole(?string $role): string
    {
        return match ($role) {
            'admin'     => '/admin/dashboard',
            'organizer' => '/organizer/dashboard',
            'officer'   => '/officer/scanner',
            default     => '/customer/dashboard',
        };
    }
}
