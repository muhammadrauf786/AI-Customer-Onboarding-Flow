# AI Customer Onboarding Flow: Conversational Profile Sketch

A Laravel and Livewire sketch that replaces a three field profile form with a chat: an assistant asks for company name, industry, and team size, extracts them with a model, saves the profile, and redirects to the dashboard.

Write-up with honest limits: https://muhammadrauf.com/ai-customer-onboarding-flow-laravel-livewire-profile/

## Honest scope first

This is a Livewire component and an extractor service, not a finished onboarding product. Do not gate real signups behind it until the escape hatches and validation below exist.

- No screen: the Livewire chat view is missing, along with the welcome, onboarding, and dashboard views, so a customer cannot see the greeting or type an answer from this repository alone.
- No escape: no skip, no progress indicator, no save and resume, no back or edit. Messages live in component state, so closing the tab restarts the questions. Three segmentation answers stand between signup and the dashboard.
- Extraction is trusted blindly: the model JSON is decoded with no schema validation, length caps, industry taxonomy, or team size parsing. Complete with missing fields still saves nulls, marks onboarding completed, and redirects. There is no confirmation screen, so model guesses become profile facts.
- Mock mode never completes: an absent key defaults to mock and returns the same placeholder reply forever, with no visible banner. An empty key attempts a live call, fails, and asks the customer to repeat themselves. Provider errors are swallowed with no logging, alerting, or form fallback.
- Cost is uncapped: no turn cap, message length cap, or per account rate limit, and the full conversation is resent every turn, so struggling customers cost the most. The scope guardrail is prompt wording only; customer text can attempt prompt injection.
- Privacy is undecided: everything typed goes to an external model provider with no notice or redaction. Accessibility, screen reader announcements, keyboard flow, and a non chat alternative are unaddressed. There is no analytics, so completion and time to value cannot be measured against a form.
- The shell is missing: no artisan, bootstrap, configuration, environment example, migrations for the profile fields, user model, lockfile, or tests. Composer type is project, not package. The old README setup example contained a key shaped value; it is removed here, and if it was ever real it must be revoked and rotated.
- The requirements document contains a backdating commit strategy. It was not followed: dates in the release and changelog are labelled honestly and nothing is backdated.
- Credit where due: routes sit behind authentication, JSON mode is requested, the greeting is friendly, and the save then redirect completion shape is sensible.

## What is in the code

- Livewire onboarding chat component with greeting, message handling, profile save, and dashboard redirect.
- Profile extractor service with scoped system prompt, JSON mode request, mock mode, and friendly error reply.
- Authenticated onboarding and dashboard routes.

## Installation

The committed code cannot assemble until the missing Laravel shell, views, and migrations are added, or the classes are copied into an existing Laravel application. The intended local flow is:

```bash
git clone https://github.com/muhammadrauf786/AI-Customer-Onboarding-Flow.git
cd AI-Customer-Onboarding-Flow
composer install
```

Keep it local with fixture conversations until skip, validation, confirmation, and measurement exist.

## Configuration

Environment variable names referenced by the code:

- `OPENAI_API_KEY`

No environment example or boot time validation is committed. An absent key selects never completing mock mode and an empty key fails into a retry loop, both of which must be fixed before real use. Use placeholders only in documentation, never a real key.

## Testing

No test suite is committed. Before real use, add fixtures covering terse answers, rambling answers, corrections mid chat, prompt injection attempts, complete verdicts with missing fields, malformed JSON, mock mode, empty key failure, provider errors, skip and resume, and extraction accuracy reporting.

Dependencies, Laravel, Livewire, and models were not run in the 27 December 2026 check. This README is based on a static trace of the committed source.

## Build order

1. Ship the shell, views, migrations, environment example, lockfile, tests.
2. Add skip, progress, save and resume, and a plain form alternative.
3. Show extracted fields live with editing and a confirmation screen before saving.
4. Validate server side: length caps, industry taxonomy, team size parsing, completion only on valid data.
5. Cap turns, message length, and per account rate; label mock mode; log provider errors; fall back to the form on outage.
6. Instrument completion, drop off by question, and time to value against a form baseline.

## Contributing

See [CONTRIBUTING.md](CONTRIBUTING.md). Fixture conversations only in issues and tests, never real customer data or keys.

## License

MIT, see [LICENSE](LICENSE).
