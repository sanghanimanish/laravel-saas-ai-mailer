<?php

namespace App\Services\AI;

use Illuminate\Support\Facades\Http;
use Exception;
use Illuminate\Support\Facades\Log;

class OpenAIService
{
    /**
     * @var string
     */
    protected string $apiKey;

    /**
     * @var string
     */
    protected string $baseUrl = 'https://api.openai.com/v1';

    public function __construct()
    {
        $this->apiKey = config('ai.openai.api_key');
    }

    /**
     * Generate content using OpenAI API.
     *
     * @param string $title
     * @param string|null $keywords
     * @param string|null $tone
     * @param string|null $length
     * @return string
     * @throws Exception
     */
    public function generateContent(string $title, ?string $keywords = null, ?string $tone = null, ?string $length = null): string
    {
        if (empty($this->apiKey)) {
            Log::error('OpenAI API key is missing.');
            throw new Exception('OpenAI API key is missing. Please configure OPENAI_API_KEY.');
        }

        $systemPrompt = $this->buildSystemPrompt($tone, $length);
        $userPrompt = $this->buildUserPrompt($title, $keywords);

        try {
            $response = Http::withToken($this->apiKey)
                ->timeout(60)
                ->post("{$this->baseUrl}/chat/completions", [
                'model' => 'gpt-4o', // Adjust model if needed
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => $systemPrompt
                    ],
                    [
                        'role' => 'user',
                        'content' => $userPrompt
                    ]
                ],
                'temperature' => 0.7,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                return trim($data['choices'][0]['message']['content'] ?? '');
            }

            Log::error('OpenAI API error', ['response' => $response->body()]);
            throw new Exception('Failed to generate content: ' . $response->json('error.message', 'Unknown error'));

        }
        catch (Exception $e) {
            Log::error('OpenAI API request failed', ['exception' => $e->getMessage()]);
            throw new Exception('Content generation failed. Please try again later.');
        }
    }

    /**
     * Build the system prompt.
     *
     * @param string|null $tone
     * @param string|null $length
     * @return string
     */
    protected function buildSystemPrompt(?string $tone, ?string $length): string
    {
        $prompt = "You are an expert marketing copywriter. ";

        if ($tone) {
            $prompt .= "Your tone should be {$tone}. ";
        }
        else {
            $prompt .= "Your tone should be professional and engaging. ";
        }

        if ($length) {
            $prompt .= "The generated content should be approximately {$length} in length. ";
        }

        return $prompt . "Provide clean, perfectly formatted text ready to be used as an email body without any Markdown wrappers unless specifically requested.";
    }

    /**
     * Build the user prompt.
     *
     * @param string $title
     * @param string|null $keywords
     * @return string
     */
    protected function buildUserPrompt(string $title, ?string $keywords): string
    {
        $prompt = "Please write content for the following topic/title: '{$title}'. ";

        if ($keywords) {
            $prompt .= "Make sure to naturally include the following keywords: {$keywords}. ";
        }

        return $prompt;
    }
}