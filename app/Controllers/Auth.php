<?php

namespace App\Controllers;

use App\Models\ProfileModel;
use CodeIgniter\HTTP\RedirectResponse;

class Auth extends BaseController
{
    private const MAX_ATTEMPTS = 5;

    private const LOCK_SECONDS = 60;

    public function login(): string|RedirectResponse
    {
        if (session('logged_in')) {
            return redirect()->to(site_url('dashboard'));
        }

        if (! $this->request->is('post')) {
            return $this->render('auth/login', ['title' => 'Login']);
        }

        $rules = [
            'username' => ['label' => 'Username', 'rules' => 'required|max_length[100]', 'errors' => ['required' => 'This username field is required']],
            'password' => ['label' => 'Password', 'rules' => 'required|max_length[255]', 'errors' => ['required' => 'This password field is required']],
        ];

        if (! $this->validate($rules)) {
            return $this->render('auth/login', ['title' => 'Login']);
        }

        $username = trim((string) $this->request->getPost('username'));
        $throttleKey = 'login_' . sha1(strtolower($username) . '|' . $this->request->getIPAddress());

        if (! service('throttler')->check($throttleKey, self::MAX_ATTEMPTS, self::LOCK_SECONDS)) {
            return $this->failed('Too many attempts. Please try again in a minute.');
        }

        $user = model(ProfileModel::class)->attempt($username, (string) $this->request->getPost('password'));

        if ($user === null) {
            // Pesan generik: jangan bocorkan apakah username terdaftar.
            return $this->failed('Invalid username or password.');
        }

        session()->regenerate(true);
        session()->set([
            'logged_in' => true,
            'id' => (int) $user['id'],
            'nik' => $user['nik'],
            'nama' => $user['nama'],
            'jabatan_id' => $user['jabatan_id'],
            'dept_id' => $user['dept_id'],
            'id_role' => $user['id_role'],
            'group_akses' => $user['group_akses'],
        ]);

        return redirect()->to(site_url('dashboard'));
    }

    public function logout(): RedirectResponse
    {
        session()->destroy();

        return redirect()->to(site_url('login'))->with('message', $this->alert('success', 'You have been logged out!'));
    }

    private function failed(string $message): RedirectResponse
    {
        return redirect()->to(site_url('login'))->withInput()->with('message', $this->alert('danger', $message));
    }

    private function alert(string $type, string $message): string
    {
        return '<div class="alert alert-' . esc($type, 'attr') . '" role="alert"><div class="alert-body">' . esc($message) . '</div></div>';
    }
}
