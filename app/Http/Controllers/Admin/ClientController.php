<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function show(User $user)
    {
        $steps = $user->onboardingSteps()->orderBy('step')->get()->keyBy('step');
        $senders = $user->whatsappSenders()->get();
        $templates = $user->messageTemplates()->get();
        $profile = $user->businessProfile;

        return view('admin.client-detail', compact('user', 'steps', 'senders', 'templates', 'profile'));
    }

    public function impersonate(User $user, Request $request)
    {
        abort_if(! $user->isIsv(), 403, 'Can only impersonate ISV users.');

        session()->put('impersonating_user_id', $user->id);

        return redirect()->route('dashboard')
            ->with('status', "Now viewing as {$user->name}.");
    }

    public function stopImpersonating()
    {
        session()->forget('impersonating_user_id');

        return redirect()->route('admin.dashboard');
    }
}
