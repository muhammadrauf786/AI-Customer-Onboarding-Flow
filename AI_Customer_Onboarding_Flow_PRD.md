# Product Requirements Document (PRD)

**Project Title:** AI Customer Onboarding Flow
**Category:** PHP/Laravel - AI SaaS
**Target Audience:** SaaS Founders, Product Managers.

## 1. Executive Summary & Objective
Static onboarding wizards are boring. The "AI Customer Onboarding Flow" replaces the standard "Tell us about your company" form. When a new user signs up, they chat with an AI for 2 minutes. The AI asks contextual questions ("Oh, you run a bakery? How many locations?") and automatically populates the user's Laravel profile database based on the conversation.

## 2. Core Features & Capabilities
- **Conversational UI:** A Vue.js or Livewire chat interface integrated into the Laravel dashboard.
- **Entity Extraction:** While chatting, the LLM runs a background function (Tool Calling) to extract entities (Industry: Bakery, Size: 1-10) and update the `users` table via API.
- **Dynamic Routing:** Once the AI determines it has collected all required profile fields, it automatically redirects the user to the main dashboard.

## 3. Technical Specifications & Architecture
- **Language/Framework:** PHP 8.2+, Laravel 10/11, Livewire (or Vue).
- **Paradigm:** Conversational Onboarding.
- **Dependencies:** `openai-php/client`, `livewire/livewire`.

### 3.1 Required Directory Structure
```text
AI_Customer_Onboarding_Flow/
├── AI_Customer_Onboarding_Flow_PRD.md
├── README.md
├── composer.json
├── .gitignore
├── LICENSE
├── app/
│   ├── Http/Livewire/OnboardingChat.php
│   └── Services/ProfileExtractor.php
├── public/
│   └── index.php
└── routes/
    └── web.php
```

## 4. Organic Git & Anti-Bot Strategy
- **README Style:** "UX/UI SaaS Module" style.
- **Commit Strategy (Backdating Script):**
  - **Commit 1:** Message: `Start AI Onboarding Flow`.
  - **Commit 2:** Message: `Add Livewire conversational chat interface`.
  - **Commit 3:** Message: `Integrate LLM entity extraction and automatic profile updating`.

## 5. Security & Edge Cases
- **Infinite Chatting:** The user might get distracted and treat the onboarding bot like ChatGPT. The system prompt must be highly constrained: "Your ONLY goal is to extract the user's Company Name, Industry, and Team Size. Do not answer questions outside of this scope. Once you have the data, output the JSON."
