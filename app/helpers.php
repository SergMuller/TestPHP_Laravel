<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Http;

function enrichTicketWithOpenAI(string $title, string $description): array
{
    // support one provider with a fallback to set data
    $ticketExtraData = [
        'category' => 'General Inquiry',
        'sentiment' => 'Neutral',
        'suggested_reply' => 'Thank you for reaching out. We will get back to you shortly.',
    ];
    // Compatibility mode - no AI wrapper: use native Laravel 12 AI wrappers otherwise
    try {
        // send synchronously: if called form a queued listener, it's going to be async anyway,
        // if called by tests, it's fine to be sync
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . env('AI_API_KEY'),
        ])->post(env('AI_API_URL'), [
            'model' => 'gpt-4o-mini',
            'input' => [
                'role' => 'system',
                'content' => "Acting as a helpful customer support agent, categorize the following ticket and suggest a reply:\n\nTitle: {$title}\nDescription: {$description}",
            ],
            'text' => [
                'format' => [
                    'name' => 'ticket_enrichment',
                    'strict' => true,
                    'type' => 'json_schema',
                    'schema' => [
                        'type' => 'object',
                        'properties' => [
                            'category' => ['type' => 'enum', 'values' => ['Billing', 'Technical', 'General']],
                            'sentiment' => ['type' => 'enum', 'values' => ['Positive', 'Neutral', 'Negative']],
                            'suggested_reply' => ['type' => 'string'],
                        ],
                        'additionalProperties' => false,
                        'required' => ['category', 'sentiment', 'suggested_reply'],
                    ],
                ],
            ],
        ]);

        $data = $response->json();
        if (isset($data['error']) || !isset($data['choices'][0]['message']['content'])) {
            throw new \Exception('Invalid AI response format');
        }
        $ticketExtraData = $data['choices'][0]['message']['content'];
    } catch(\Exception $error) {
        // do nothing for now, just return defaults
    }

    return $ticketExtraData;
}
