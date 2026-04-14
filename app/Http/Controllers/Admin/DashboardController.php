<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $clients = User::where('role', 'isv')
            ->withCount(['onboardingSteps as completed_steps' => fn ($q) => $q->where('status', 'complete')])
            ->latest()
            ->paginate(25);

        return view('admin.dashboard', compact('clients'));
    }
}
