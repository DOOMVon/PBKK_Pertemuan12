<?php

namespace App\Libraries;

use App\Models\UserModel;

class Pengguna
{
    public static function masuk(): bool
    {
        return session()->get('isLoggedIn') === true;
    }

    public static function id(): ?int
    {
        $id = session()->get('id');

        return $id === null ? null : (int) $id;
    }

    public static function peran(): ?string
    {
        $peran = session()->get('role');

        return $peran === null ? null : (string) $peran;
    }

    public static function nama(): ?string
    {
        $nama = session()->get('name');

        return $nama === null ? null : (string) $nama;
    }

    public static function aktif(): ?array
    {
        $id = self::id();

        return $id === null ? null : (new UserModel())->find($id);
    }
}
