<?php

namespace Modules\Dashboard\Http\Controllers;

use App\Models\User;
use App\Http\Controllers\Controller;
use Modules\Designation\Models\Designation;

class DashboardController extends Controller
{
    public function index()
    {
        $isSuperAdmin = auth()->user()->isSuperAdmin();

        $totalUsersQuery = User::query();
        $activeUsersQuery = User::where('is_active', true);
        $inactiveUsersQuery = User::where('is_active', false);

        if (!$isSuperAdmin) {
            $totalUsersQuery->where('email', '!=', 'super@gmail.com');
            $activeUsersQuery->where('email', '!=', 'super@gmail.com');
            $inactiveUsersQuery->where('email', '!=', 'super@gmail.com');
        }

        return view('dashboard::index', [
            'stats' => [
                [
                    'label' => 'Total Designations',
                    'value' => Designation::count(),
                    'accent' => 'from-sky-500 to-cyan-400',
                ],
                [
                    'label' => 'Total Users',
                    'value' => $totalUsersQuery->count(),
                    'accent' => 'from-emerald-500 to-lime-400',
                ],
                [
                    'label' => 'Active Users',
                    'value' => $activeUsersQuery->count(),
                    'accent' => 'from-amber-500 to-yellow-400',
                ],
                [
                    'label' => 'Inactive Users',
                    'value' => $inactiveUsersQuery->count(),
                    'accent' => 'from-rose-500 to-orange-400',
                ],
            ],
        ]);
    }
}
