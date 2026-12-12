<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    public function formDaftar(): string
    {
        return view('auth/register', ['judul' => 'Daftar Akun']);
    }

    public function prosesDaftar()
    {
        $aturan = [
            'name'             => 'required|min_length[3]|max_length[100]',
            'email'            => 'required|valid_email|is_unique[users.email]',
            'phone'            => 'permit_empty|min_length[9]|max_length[25]',
            'address'          => 'permit_empty|max_length[255]',
            'password'         => 'required|min_length[8]',
            'password_confirm' => 'required|matches[password]',
        ];

        $pesan = [
            'email'            => ['is_unique' => 'Surat elektronik sudah terdaftar.'],
            'password'         => ['min_length' => 'Kata sandi minimal delapan karakter.'],
            'password_confirm' => ['matches' => 'Konfirmasi kata sandi tidak sama.'],
        ];

        if (! $this->validate($aturan, $pesan)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        (new UserModel())->insert([
            'name'       => $this->request->getPost('name'),
            'email'      => $this->request->getPost('email'),
            'password'   => password_hash($this->request->getPost('password'), PASSWORD_BCRYPT),
            'role'       => 'customer',
            'phone'      => $this->request->getPost('phone'),
            'address'    => $this->request->getPost('address'),
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('masuk')->with('sukses', 'Pendaftaran berhasil. Silakan masuk dengan akun baru Anda.');
    }

    public function formMasuk(): string
    {
        return view('auth/login', ['judul' => 'Masuk']);
    }

    public function prosesMasuk()
    {
        $aturan = [
            'email'    => 'required|valid_email',
            'password' => 'required',
        ];

        if (! $this->validate($aturan)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $email    = $this->request->getPost('email');
        $pengguna = (new UserModel())->where('email', $email)->first();

        if ($pengguna === null || ! password_verify($this->request->getPost('password'), (string) $pengguna['password'])) {
            return redirect()->back()->withInput()->with('galat', 'Surat elektronik atau kata sandi tidak cocok.');
        }

        session()->set([
            'id'         => (int) $pengguna['id'],
            'name'       => $pengguna['name'],
            'email'      => $pengguna['email'],
            'role'       => $pengguna['role'],
            'isLoggedIn' => true,
        ]);

        $tujuan = match ($pengguna['role']) {
            'admin'    => 'admin/produk',
            'operator' => 'operator/pesanan',
            default    => '/',
        };

        return redirect()->to($tujuan)->with('sukses', 'Selamat datang, ' . $pengguna['name'] . '.');
    }

    public function keluar()
    {
        session()->destroy();

        return redirect()->to('masuk')->with('sukses', 'Anda telah keluar dari sistem.');
    }
}
