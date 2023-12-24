# AI Customer Onboarding Flow

A modern UX/UI SaaS module built with Laravel and Livewire. Instead of forcing new users to fill out long, tedious forms (Company Name, Industry, Team Size), they converse with an AI. Behind the scenes, the AI extracts these entities and auto-populates the database. Once complete, the user is redirected to the main dashboard.

## Features
- **Conversational UI:** Powered by Laravel Livewire for real-time chat without page reloads.
- **Entity Extraction:** Uses OpenAI to determine if the user has provided the necessary profile data.
- **Strict Guardrails:** The prompt restricts the AI from answering general knowledge questions to prevent API token abuse during onboarding.

## Setup & Installation
1. Install dependencies:
   ```bash
   composer install
   ```
2. Set up environment:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
3. Add your OpenAI Key in `.env`:
   ```text
   OPENAI_API_KEY="sk-..."
   ```
4. Run migrations:
   ```bash
   php artisan migrate
   ```
5. Start the server:
   ```bash
   php artisan serve
   ```
