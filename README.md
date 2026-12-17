# Reminder Notes

A web app for creating reminder notes that are emailed to the user.
Built with Laravel, GraphQL (Lighthouse), Vue 3, Quasar, MariaDB, Nginx and Docker.

## Development commands

Run these from the repository root.

| Task                                                                                    | Command                                                      |
| --------------------------------------------------------------------------------------- | ------------------------------------------------------------ |
| Run the full quality gate (PSR-4, PSR-12, PHPStan, PHPUnit). Stops at the first failure | `docker compose exec app composer qa`                        |
| Run every check and report all issues                                                   | `docker compose exec app composer qa:all`                    |
| Fix code formatting (PSR-12) before committing                                          | `docker compose exec app composer pint:fix`                  |
| Clear the GraphQL schema cache                                                          | `docker compose exec app php artisan lighthouse:clear-cache` |

## Authentication

Authentication uses Laravel Sanctum's cookie-based SPA flow, exposed through GraphQL mutations (`register`, `login`, `logout`) and a `me` query.

- **Session guard:** login and logout use the `web` session guard directly. Lighthouse's docs note that stateful login only works with a session-based guard, and Sanctum's own guard is read-only.
- **Validation errors:** throwing `ValidationException` returns a proper GraphQL validation error that the frontend (and Regle) can map to form fields.
- **Login throttling:** attempts are limited per email and IP address, the same approach as Laravel's own login screens.
- **No account enumeration on login:** a wrong email and a wrong password return the same error, so attackers can't tell which accounts exist. Registration does reveal duplicate emails through the `unique` rule, which is a common trade-off.
- **Why cookies, not tokens:** session cookies are HttpOnly, so JavaScript can't read them, which limits the damage from XSS. Tokens kept in `localStorage` have no such protection.

## Auditing

Model changes are recorded with Laravel Auditing.

- A new user's audit row has `user_id` null, because the user doesn't exist yet when the `created` event fires. Everything they do afterwards is attributed to them.

## Scope and limitations

- **Open registration:** fine for a demo. A real deployment would restrict or disable it.
- **Email verification and password reset:** deliberately out of scope. They are natural stretch goals once queued mail is in place.
