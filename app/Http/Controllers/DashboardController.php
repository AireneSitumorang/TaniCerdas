<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function petani(Request $request): View
    {
        return view('dashboards.petani', [
            'user' => $request->user(),
        ]);
    }

    public function penyuluh(Request $request): View
    {
        $activePetaniCount = User::query()
            ->where('role', UserRole::Petani)
            ->where('is_active', true)
            ->count();

        $activePenyuluhCount = User::query()
            ->where('role', UserRole::Penyuluh)
            ->where('is_active', true)
            ->count();

        $recentPetani = User::query()
            ->where('role', UserRole::Petani)
            ->where('is_active', true)
            ->latest()
            ->take(5)
            ->get(['id', 'name', 'address', 'created_at']);

        return view('dashboards.penyuluh', [
            'user' => $request->user(),
            'activePetaniCount' => $activePetaniCount,
            'activePenyuluhCount' => $activePenyuluhCount,
            'recentPetani' => $recentPetani,
        ]);
    }

    public function admin(Request $request): View
    {
        $totalUsers = User::query()->count();
        $petaniCount = User::query()->where('role', UserRole::Petani)->count();
        $penyuluhCount = User::query()->where('role', UserRole::Penyuluh)->count();
        $activeUsersCount = User::query()->where('is_active', true)->count();

        $recentUsers = User::query()
            ->latest()
            ->take(8)
            ->get(['id', 'name', 'email', 'role', 'address', 'is_active', 'created_at']);

        return view('dashboards.admin', [
            'user' => $request->user(),
            'totalUsers' => $totalUsers,
            'petaniCount' => $petaniCount,
            'penyuluhCount' => $penyuluhCount,
            'activeUsersCount' => $activeUsersCount,
            'recentUsers' => $recentUsers,
        ]);
    }
}
