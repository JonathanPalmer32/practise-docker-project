# Reminder Notes

To run full test suite (PSR-4, then PSR-12, then PHPStan, then PHPUnit):
docker compose exec app composer qa

clear graphql cache:
docker compose exec app php artisan lighthouse:clear-cache

Login and logout use the web session guard directly. Lighthouse's docs note that stateful login only works with a session-based guard, and Sanctum's own guard is read-only.

Throwing ValidationException returns a proper GraphQL validation error that the frontend (and Regle) can map to form fields.

The login throttle is per email and IP, and it's the same idea as Laravel's own login screens.

Both Register and Login return the same error for a wrong email or a wrong password, so attackers can't tell which accounts exist. Registration does reveal duplicate emails through the unique rule, which is a common trade-off.
