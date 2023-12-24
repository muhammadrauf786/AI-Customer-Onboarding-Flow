<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Services\ProfileExtractor;
use Illuminate\Support\Facades\Auth;

class OnboardingChat extends Component
{
    public $messages = [];
    public $userInput = '';

    public function mount()
    {
        $this->messages[] = [
            'is_user' => false,
            'content' => 'Hi there! Welcome to our platform. To get started, what is the name of your company and what industry are you in?'
        ];
    }

    public function sendMessage(ProfileExtractor $extractor)
    {
        if (trim($this->userInput) === '') return;

        // Add user message
        $this->messages[] = [
            'is_user' => true,
            'content' => $this->userInput
        ];

        $currentInput = $this->userInput;
        $this->userInput = '';

        // Extract and get reply
        $response = $extractor->extract($this->messages);

        if (isset($response['is_complete']) && $response['is_complete'] === true) {
            // Update User Profile in Database
            $user = Auth::user();
            if ($user) {
                // Assuming the User model has these fields or a related Profile model
                $user->company_name = $response['data']['company'] ?? null;
                $user->industry = $response['data']['industry'] ?? null;
                $user->team_size = $response['data']['size'] ?? null;
                $user->onboarding_completed = true;
                $user->save();
            }

            // Redirect to dashboard
            return redirect()->route('dashboard');
        } else {
            // Add AI reply to chat
            $this->messages[] = [
                'is_user' => false,
                'content' => $response['reply'] ?? 'Could you provide more details?'
            ];
        }
    }

    public function render()
    {
        return view('livewire.onboarding-chat');
    }
}
