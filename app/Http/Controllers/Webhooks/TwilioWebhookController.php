<?php

namespace App\Http\Controllers\Webhooks;

use App\Http\Controllers\Controller;
use App\Models\MessageTemplate;
use Illuminate\Http\Request;

class TwilioWebhookController extends Controller
{
    /**
     * Handle Twilio Content API template approval status callbacks.
     * Twilio sends a POST with ContentSid and ApprovalStatus.
     */
    public function handle(Request $request)
    {
        // Validate Twilio signature
        $this->validateTwilioSignature($request);

        $contentSid     = $request->input('ContentSid');
        $approvalStatus = strtolower($request->input('ApprovalStatus', ''));

        if (! $contentSid) {
            return response('Missing ContentSid', 400);
        }

        $status = match ($approvalStatus) {
            'approved' => 'approved',
            'rejected' => 'rejected',
            default    => 'pending',
        };

        MessageTemplate::where('twilio_sid', $contentSid)
            ->update(['meta_status' => $status]);

        return response('OK', 200);
    }

    private function validateTwilioSignature(Request $request): void
    {
        $authToken = config('twilio.auth_token');

        if (! $authToken) {
            return; // skip validation in local dev if token not set
        }

        $signature = $request->header('X-Twilio-Signature', '');
        $url       = config('twilio.webhook_url');
        $params    = $request->all();

        $validator = new \Twilio\Security\RequestValidator($authToken);

        if (! $validator->validate($signature, $url, $params)) {
            abort(403, 'Invalid Twilio signature.');
        }
    }
}
