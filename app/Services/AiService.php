<?php

namespace App\Services;

use App\Models\ChatLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AiService
{
    /** @var array<int, array{q: string, a: string}> */
    protected array $faq = [
        [
            'q' => 'snowbird travel agency phoenix lodging sunbelt seasonal',
            'a' => 'Palmspan runs seasonal briefs, lodging-match desks, sunbelt stacks, comfort routing, transfer logistics, and trip-week support for Phoenix snowbirds.',
        ],
        [
            'q' => 'seasonal brief arrival return dates climate',
            'a' => 'Palmspan stores lodging windows and the first return hold with the brief.',
        ],
        [
            'q' => 'lodging match desk hoa notes',
            'a' => 'Match jobs publish check-in times and HOA notes.',
        ],
        [
            'q' => 'sunbelt stack amenity quieter backup',
            'a' => 'Sunbelt jobs store amenity notes and quieter backups.',
        ],
        [
            'q' => 'phoenix scottsdale mesa tempe service area',
            'a' => 'We serve Phoenix, Valley of the Sun, and U.S. snowbird winter corridors.',
        ],
        [
            'q' => 'cost price snowbird travel estimate',
            'a' => 'Fees depend on nights and lodging depth. Palmspan quotes after the brief.',
        ],
        [
            'q' => 'whatsapp snowbird travel status',
            'a' => 'Message Palmspan on WhatsApp or call (480) 555-2901 for trip status.',
        ],
    ];

    public function chat(string $message, ?string $sessionId = null): array
    {
        $reply = null;
        $source = 'demo';

        if ($key = config('services.openai.key')) {
            try {
                $reply = $this->callOpenAi($message, $key);
                $source = 'openai';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply && ($gemini = config('services.gemini.key'))) {
            try {
                $reply = $this->callGemini($message, $gemini);
                $source = 'gemini';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply) {
            $reply = $this->demoReply($message);
            $source = 'demo';
        }

        ChatLog::query()->create([
            'session_id' => $sessionId,
            'message' => $message,
            'reply' => $reply,
            'source' => $source,
        ]);

        return ['reply' => $reply, 'source' => $source];
    }

    public function generate(string $type, string $prompt): string
    {
        $message = match ($type) {
            'blog' => "Write a concise blog post outline and intro for a snowbird travel agency about: {$prompt}",
            'description' => "Write a compelling service description for a snowbird travel agency: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for a snowbird travel agency ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this snowbird travel agency operations issue with clear steps: {$prompt}",
            default => $prompt,
        };

        $result = $this->chat($message);

        return $result['reply'];
    }

    protected function demoReply(string $message): string
    {
        $hay = Str::lower($message);
        $best = null;
        $bestScore = 0;

        foreach ($this->faq as $item) {
            $score = 0;
            foreach (explode(' ', $item['q']) as $word) {
                if ($word !== '' && str_contains($hay, $word)) {
                    $score++;
                }
            }
            if ($score > $bestScore) {
                $bestScore = $score;
                $best = $item['a'];
            }
        }

        if ($best && $bestScore > 0) {
            return $best;
        }

        return 'Thanks for reaching Palmspan Snowbird Travel. We run Phoenix snowbird seasons and lodging matches. Ask about planning - or call (480) 555-2901.';
    }

    protected function callOpenAi(string $message, string $key): string
    {
        $response = Http::withToken($key)
            ->timeout(30)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => config('services.openai.model', 'gpt-4o-mini'),
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You are the Palmspan Snowbird Travel assistant for a Phoenix, AZ snowbird travel agency. Be concise about seasons, lodging, and returns. Never invent room availability, weather guarantees, or medical advice.',
                    ],
                    ['role' => 'user', 'content' => $message],
                ],
                'temperature' => 0.4,
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'choices.0.message.content', 'Unable to generate a response.');
    }

    protected function callGemini(string $message, string $key): string
    {
        $model = config('services.gemini.model', 'gemini-1.5-flash');
        $response = Http::timeout(30)
            ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$key}", [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => "You are the Palmspan Snowbird Travel assistant for a Phoenix, AZ snowbird travel agency. Be concise about seasons, lodging, and returns. Never invent room availability, weather guarantees, or medical advice.
{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}
