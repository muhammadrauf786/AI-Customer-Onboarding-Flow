# Security Policy

Supported version: v0.1.0, the initial public release.

Extracted profile data is saved with no schema validation or confirmation, complete verdicts with missing fields mark onboarding done with nulls, mock mode never completes, provider errors are swallowed with no form fallback, there is no turn cap or rate limit, and customer text goes to an external provider with no notice or redaction. Do not gate real signups behind this until validation, skip, and measurement are built.

Report vulnerabilities through the repository issue tracker, or contact the maintainer through https://muhammadrauf.com/ai-solutions/ for sensitive reports. Never post real keys or customer conversations in an issue.
