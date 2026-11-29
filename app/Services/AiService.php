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
            'q' => 'photography workshop operator asheville mentor critique lodging',
            'a' => 'Shutterquay runs intake briefs, mentor-match desks, workshop itinerary stacks, gear packet routing, critique lodging logistics, and travel-week support for Asheville photographers.',
        ],
        [
            'q' => 'intake brief genres skill light',
            'a' => 'Shutterquay stores mentor windows and the first critique hold with the brief.',
        ],
        [
            'q' => 'mentor match desk shoot protocol notes',
            'a' => 'Match jobs publish shoot times and protocol notes.',
        ],
        [
            'q' => 'workshop itinerary light schedule backup',
            'a' => 'Workshop jobs store light notes and schedule backups.',
        ],
        [
            'q' => 'asheville black mountain hendersonville river arts service area',
            'a' => 'We serve Asheville, Western North Carolina, and U.S. photography workshop corridors.',
        ],
        [
            'q' => 'cost price photography workshop estimate',
            'a' => 'Fees depend on days and mentor depth. Shutterquay quotes after the intake.',
        ],
        [
            'q' => 'whatsapp workshop circuit status',
            'a' => 'Message Shutterquay on WhatsApp or call (828) 555-4501 for trip status.',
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
            'blog' => "Write a concise blog post outline and intro for a photography workshop operator about: {$prompt}",
            'description' => "Write a compelling service description for a photography workshop operator: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for a photography workshop operator ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this photography workshop operator operations issue with clear steps: {$prompt}",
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

        return 'Thanks for reaching Shutterquay Workshop Circuits. We run Asheville photography workshops and mentor matches. Ask about planning - or call (828) 555-4501.';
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
                        'content' => 'You are the Shutterquay Workshop Circuits assistant for an Asheville, NC photography workshop operator. Be concise about intakes, mentors, and lodging. Never invent portfolio outcomes, gear warranties, or legal advice.',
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
                            ['text' => "You are the Shutterquay Workshop Circuits assistant for an Asheville, NC photography workshop operator. Be concise about intakes, mentors, and lodging. Never invent portfolio outcomes, gear warranties, or legal advice.
{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}
