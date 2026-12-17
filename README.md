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
| Inspect jobs                                                                            | `docker compose logs -f queue scheduler`                     |
| Reload jobs after making changes (they don't hot-reload hence why you must run this)    | `docker compose restart queue`                               |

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
- **Workers don't hot-reload:** queue:work keeps your code in memory. After editing a job or mailable, run docker compose restart queue. The scheduler reads the schedule fresh each minute, so it needs a restart only when you change routes/console.php.
- **Failed jobs:** after three tries a job lands in the failed_jobs table. Inspect with php artisan queue:failed and retry with php artisan queue:retry all.
- **Time zones:** everything is stored and compared in UTC. A later improvement is a per-user time zone, with remind_at converted when saved and displayed.

## Potential bugs

- **Mail first, then mark sent** In SendReminderEmail, if sending throws, sent_at stays null and the job retries with backoff, with no lost reminders. The remaining risk is a crash between the two lines, which would resend.
