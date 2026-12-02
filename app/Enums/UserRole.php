<?php

namespace App\Enums;

enum UserRole: string
{
    case Petani = 'petani';
    case Penyuluh = 'penyuluh';
    case Admin = 'admin';

    /**
     * Label peran pengguna dalam Bahasa Indonesia.
     */
    public function label(): string
    {
        return match ($this) {
            self::Petani => 'Petani',
            self::Penyuluh => 'Penyuluh Pertanian',
            self::Admin => 'Administrator',
        };
    }

    /**
     * Nama rute dashboard utama sesuai peran.
     */
    public function dashboardRoute(): string
    {
        return match ($this) {
            self::Petani => 'petani.dashboard',
            self::Penyuluh => 'penyuluh.dashboard',
            self::Admin => 'admin.dashboard',
        };
    }
}
