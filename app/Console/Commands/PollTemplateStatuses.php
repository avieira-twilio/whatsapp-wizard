<?php

namespace App\Console\Commands;

use App\Models\MessageTemplate;
use App\Models\TwilioAccount;
use App\Services\TwilioService;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('app:poll-template-statuses')]
#[Description('Poll Twilio Content API to sync message template approval statuses')]
class PollTemplateStatuses extends Command
{
    public function handle(): void
    {
        $pending = MessageTemplate::where('meta_status', 'pending')
            ->whereNotNull('twilio_sid')
            ->with('user.twilioAccount')
            ->get();

        if ($pending->isEmpty()) {
            $this->info('No pending templates to poll.');
            return;
        }

        $this->info("Polling {$pending->count()} pending template(s)…");

        foreach ($pending as $template) {
            $account = $template->user->twilioAccount;

            if (! $account) {
                continue;
            }

            $service = new TwilioService($account->account_sid, $account->auth_token);
            $status  = $service->getTemplateStatus($template->twilio_sid);

            if ($status && $status !== 'pending') {
                $normalized = match (strtolower($status)) {
                    'approved' => 'approved',
                    'rejected' => 'rejected',
                    default    => 'pending',
                };

                $template->update(['meta_status' => $normalized]);
                $this->line("  Template [{$template->name}] → {$normalized}");
            }
        }

        $this->info('Done.');
    }
}
