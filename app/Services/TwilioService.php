<?php

namespace App\Services;

use Twilio\Rest\Client;
use Twilio\Exceptions\RestException;

class TwilioService
{
    private Client $client;

    public function __construct(string $accountSid, string $authToken)
    {
        $this->client = new Client($accountSid, $authToken);
    }

    /**
     * Validate the credentials by fetching the account resource.
     */
    public function validateAccount(): bool
    {
        try {
            $account = $this->client->api->v2010->account->fetch();
            return in_array($account->status, ['active', 'suspended']);
        } catch (RestException) {
            return false;
        }
    }

    /**
     * Return the account's friendly name (used after validation).
     */
    public function getAccountFriendlyName(): ?string
    {
        try {
            return $this->client->api->v2010->account->fetch()->friendlyName;
        } catch (RestException) {
            return null;
        }
    }

    /**
     * List incoming phone numbers on the ISV's account.
     */
    public function listIncomingNumbers(): array
    {
        try {
            $numbers = $this->client->incomingPhoneNumbers->read([], 50);
            return array_map(fn ($n) => [
                'sid'           => $n->sid,
                'phone_number'  => $n->phoneNumber,
                'friendly_name' => $n->friendlyName,
            ], $numbers);
        } catch (RestException) {
            return [];
        }
    }

    /**
     * Register a phone number as a WhatsApp sender via Twilio.
     * Requires a real WABA ID from Meta Embedded Signup.
     * In sandbox/dev mode this should not be called — use the bypass instead.
     */
    public function registerWhatsapp(string $phoneNumberSid, string $wabaId, string $phoneNumberId): array
    {
        try {
            $response = $this->client->request(
                'POST',
                'https://messaging.twilio.com/v1/Channels/WhatsApp/Senders',
                [
                    'PhoneNumberSid' => $phoneNumberSid,
                    'WabaId'         => $wabaId,
                    'PhoneNumberId'  => $phoneNumberId,
                ]
            );
            $content = $response->getContent();
            return is_array($content) ? $content : ['raw' => $content];
        } catch (RestException $e) {
            return ['error' => $e->getMessage()];
        }
    }

    /**
     * Create a WhatsApp message template via Twilio Content API.
     */
    public function createMessageTemplate(string $friendlyName, string $body, string $language = 'en'): array
    {
        try {
            // ContentCreateRequest lives in ContentModels.php, not its own file,
            // so we load it explicitly before instantiating.
            require_once dirname(__DIR__, 3) . '/vendor/twilio/sdk/src/Twilio/Rest/Content/V1/ContentModels.php';

            $request = new \Twilio\Rest\Content\V1\ContentCreateRequest([
                'friendly_name' => $friendlyName,
                'language'      => $language,
                'variables'     => ['1' => 'placeholder'],
                'types'         => new \Twilio\Rest\Content\V1\Types([
                    'twilio/text' => new \Twilio\Rest\Content\V1\TwilioText(['body' => $body]),
                ]),
            ]);

            $template = $this->client->content->v1->contents->create($request);

            return [
                'sid'    => $template->sid,
                'status' => $template->approvalRequests->status ?? 'pending',
            ];
        } catch (RestException $e) {
            return ['error' => $e->getMessage()];
        }
    }

    /**
     * Fetch template approval status from Twilio Content API.
     */
    public function getTemplateStatus(string $contentSid): ?string
    {
        try {
            $template = $this->client->content->v1->contents($contentSid)->fetch();
            return $template->approvalRequests->status ?? null;
        } catch (RestException) {
            return null;
        }
    }

    /**
     * Push business profile data to the WhatsApp Business Profile API via Twilio.
     */
    public function updateBusinessProfile(string $phoneNumber, array $data): array
    {
        try {
            $response = $this->client->request(
                'POST',
                'https://messaging.twilio.com/v1/Channels/WhatsApp/BusinessProfiles',
                array_filter([
                    'PhoneNumber' => $phoneNumber,
                    'DisplayName' => $data['display_name'] ?? null,
                    'Description' => $data['description'] ?? null,
                    'Address'     => $data['address'] ?? null,
                    'LogoUrl'     => $data['logo_url'] ?? null,
                ])
            );
            $content = $response->getContent();
            return is_array($content) ? $content : ['raw' => $content];
        } catch (RestException $e) {
            return ['error' => $e->getMessage()];
        }
    }
}
