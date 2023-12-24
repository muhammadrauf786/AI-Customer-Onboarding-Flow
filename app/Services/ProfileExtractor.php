<?php

namespace App\Services;

use OpenAI;

class ProfileExtractor
{
    protected $client;

    public function __construct()
    {
        $this->client = OpenAI::client(env('OPENAI_API_KEY', 'mock'));
    }

    public function extract(array $messages): array
    {
        if (env('OPENAI_API_KEY', 'mock') === 'mock') {
            return [
                'reply' => 'Mock AI reply asking for more details.',
                'is_complete' => false,
                'data' => []
            ];
        }

        $systemPrompt = "You are an onboarding assistant. Your ONLY goal is to extract the user's Company Name, Industry, and Team Size. " .
                        "Do not answer questions outside of this scope. " .
                        "If you do not have all 3 pieces of info, ask a natural conversational question to get the missing pieces. " .
                        "If you have ALL 3 pieces, return a JSON object exactly like this: " .
                        "{\"is_complete\": true, \"data\": {\"company\": \"X\", \"industry\": \"Y\", \"size\": \"Z\"}} " .
                        "Otherwise, return JSON like this: " .
                        "{\"is_complete\": false, \"reply\": \"Your conversational question here.\"}";

        $apiMessages = [['role' => 'system', 'content' => $systemPrompt]];
        foreach ($messages as $msg) {
            $apiMessages[] = [
                'role' => $msg['is_user'] ? 'user' : 'assistant',
                'content' => $msg['content']
            ];
        }

        try {
            $result = $this->client->chat()->create([
                'model' => 'gpt-3.5-turbo',
                'messages' => $apiMessages,
                'response_format' => ['type' => 'json_object']
            ]);

            return json_decode($result->choices[0]->message->content, true);
        } catch (\Exception $e) {
            return [
                'is_complete' => false,
                'reply' => 'Sorry, I encountered an error. Could you repeat that?'
            ];
        }
    }
}
