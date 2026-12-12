<?php

if (! function_exists('rupiah')) {
    function rupiah(int|float|string|null $nilai): string
    {
        return 'Rp' . number_format((float) $nilai, 0, ',', '.');
    }
}

if (! function_exists('label_status')) {
    function label_status(string $status): string
    {
        return [
            'pending_payment'      => 'Menunggu Pembayaran',
            'waiting_verification' => 'Menunggu Verifikasi',
            'paid'                 => 'Pembayaran Diterima',
            'rejected'             => 'Pembayaran Ditolak',
            'shipped'              => 'Sedang Dikirim',
            'completed'            => 'Selesai',
        ][$status] ?? $status;
    }
}

if (! function_exists('kelas_status')) {
    function kelas_status(string $status): string
    {
        return [
            'pending_payment'      => 'status-tunggu',
            'waiting_verification' => 'status-verifikasi',
            'paid'                 => 'status-lunas',
            'rejected'             => 'status-tolak',
            'shipped'              => 'status-kirim',
            'completed'            => 'status-selesai',
        ][$status] ?? 'status-tunggu';
    }
}
