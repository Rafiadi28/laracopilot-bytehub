<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminAuthController extends Controller
{
    private $adminUsers = [
        [
            'email' => 'admin@smk-erapot.sch.id',
            'password' => 'admin123',
            'name' => 'Super Admin',
            'role' => 'Super Admin',
            'avatar' => 'https://ui-avatars.com/api/?name=Super+Admin&background=3b82f6&color=ffffff'
        ],
        [
            'email' => 'kepsek@smk-erapot.sch.id',
            'password' => 'kepsek123',
            'name' => 'Dr. Budi Santoso, M.Pd',
            'role' => 'Kepala Sekolah',
            'avatar' => 'https://ui-avatars.com/api/?name=Budi+Santoso&background=059669&color=ffffff'
        ],
        [
            'email' => 'guru@smk-erapot.sch.id',
            'password' => 'guru123',
            'name' => 'Siti Nurhaliza, S.Pd',
            'role' => 'Guru/Wali Kelas',
            'avatar' => 'https://ui-avatars.com/api/?name=Siti+Nurhaliza&background=dc2626&color=ffffff'
        ],
        [
            'email' => 'staff@smk-erapot.sch.id',
            'password' => 'staff123',
            'name' => 'Ahmad Fauzi, S.Kom',
            'role' => 'Staff TU',
            'avatar' => 'https://ui-avatars.com/api/?name=Ahmad+Fauzi&background=7c3aed&color=ffffff'
        ]
    ];

    public function showLogin()
    {
        return view('admin.login', ['adminUsers' => $this->adminUsers]);
    }

    public function login(Request $request)
    {
        $email = $request->input('email');
        $password = $request->input('password');

        foreach ($this->adminUsers as $user) {
            if ($user['email'] === $email && $user['password'] === $password) {
                session([
                    'admin_logged_in' => true,
                    'admin_user' => $user
                ]);
                return redirect()->route('admin.dashboard');
            }
        }

        return back()->withErrors(['login' => 'Email atau password salah']);
    }

    public function logout()
    {
        session()->forget(['admin_logged_in', 'admin_user']);
        return redirect()->route('admin.login');
    }
}