<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class IsvDashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $this->resolveUser($request);

        $steps = $user->onboardingSteps()->orderBy('step')->get()->keyBy('step');
        $completedCount = $steps->where('status', 'complete')->count();

        return view('isv.dashboard', compact('user', 'steps', 'completedCount'));
    }

    public function senders(Request $request)
    {
        $user = $this->resolveUser($request);
        $senders = $user->whatsappSenders()->latest()->get();

        return view('isv.senders', compact('senders'));
    }

    public function templates(Request $request)
    {
        $user = $this->resolveUser($request);
        $templates = $user->messageTemplates()->latest()->get();

        return view('isv.templates', compact('templates'));
    }

    private function resolveUser(Request $request)
    {
        return $request->get('_impersonated_user') ?? $request->user();
    }
}
