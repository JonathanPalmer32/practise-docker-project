# Reminder Notes

Quality Assurance & Formatting

Run the full QA suite in the following order:

PSR-4
PSR-12
PHPStan
PHPUnit
bash
docker compose exec app composer qa

Run the full test suite and report all issues:

bash
docker compose exec app composer qa:all

Automatically fix formatting issues before committing:

bash
docker compose exec app composer pint:fix

GraphQL

Clear the Lighthouse GraphQL schema cache:

bash
docker compose exec app php artisan lighthouse:clear-cache

Validation errors: Throwing Laravel's ValidationException returns a proper GraphQL validation error. This allows the frontend (including Regle) to map validation errors directly to the relevant form fields.

Authentication & Security

Session-based authentication

Login and logout use Laravel's web session guard directly.

Lighthouse's documentation notes that stateful login requires a session-based guard. Sanctum's own guard is read-only and is not suitable for handling login directly.

Login throttling

Login attempts are throttled by email address and IP address, following the same general approach as Laravel's built-in authentication screens.

Preventing account enumeration

Both registration and login return the same error message when authentication fails due to an incorrect email or password. This prevents attackers from determining whether an account exists based on login responses.

Registration does reveal duplicate email addresses through Laravel's unique validation rule. This is a common and deliberate trade-off.

Why use cookie sessions instead of tokens?

Cookie-based sessions are HttpOnly, meaning JavaScript cannot access them directly. This helps limit the potential damage caused by cross-site scripting (XSS) attacks.

By comparison, tokens stored in localStorage are accessible to JavaScript and therefore more exposed if an XSS vulnerability exists.

Auditing & Registration

When a new user registers, their initial audit record has a user_id of null.

This is expected behaviour because the user does not exist yet when the model's created event fires.

All subsequent actions are attributed to the newly registered user as normal.

Registration & Future Enhancements

Open registration

Open registration is acceptable for a demonstration project. For a production deployment, registration should be restricted or disabled depending on the application's requirements.

Email verification & password resets

Email verification and password reset functionality are deliberately outside the scope of this step.

Step 7 introduces Mailpit and queued email functionality, making both features natural candidates for future enhancements.
