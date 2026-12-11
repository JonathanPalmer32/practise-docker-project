#!/usr/bin/env bash
failed=()

run() {
  local name="$1"; shift
  echo; echo "▶ $name"
  "$@" || failed+=("$name")
}

run "PSR-4"   composer dump-autoload --optimize --strict-psr
run "Pint"    ./vendor/bin/pint --test
run "PHPStan" ./vendor/bin/phpstan analyse --memory-limit=2G
run "Tests"   php artisan test

echo
if [ ${#failed[@]} -eq 0 ]; then
  echo "✔ All checks passed"
else
  echo "✖ Failed: ${failed[*]}"
  exit 1
fi
