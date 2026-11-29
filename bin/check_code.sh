#!/bin/sh
set -eu

PHP_PATH="${PHP_PATH:-php}"
CS_FIXER_MODE="fix"

if [ "${1:-}" = "--check" ]; then
  CS_FIXER_MODE="check"
fi

start_time=$(date +%s)

echo "\nPHP Syntax Lint"
find app config routes tests -name '*.php' -print0 | xargs -0 -n1 -P4 "$PHP_PATH" -l > /dev/null

echo "\nPHP CS Fixer"
if [ "$CS_FIXER_MODE" = "check" ]; then
  "$PHP_PATH" -d memory_limit=-1 ./vendor/bin/php-cs-fixer fix --config=tools/.php-cs-fixer.dist.php --dry-run --diff
else
  "$PHP_PATH" -d memory_limit=-1 ./vendor/bin/php-cs-fixer fix --config=tools/.php-cs-fixer.dist.php -v --show-progress=dots
fi

echo "\nPHPStan"
"$PHP_PATH" -d memory_limit=-1 vendor/bin/phpstan analyse --configuration=tools/phpstan.neon --no-progress

echo "\nDeptrac"
"$PHP_PATH" -d memory_limit=-1 vendor/bin/deptrac analyse --config-file=tools/depfile.yaml --cache-file=tools/.deptrac.cache

echo "\nPHPUnit (Unit)"
DB_CONNECTION=sqlite DB_DATABASE=:memory: "$PHP_PATH" -d memory_limit=512M vendor/bin/phpunit tests/Unit

end_time=$(date +%s)
duration=$((end_time - start_time))
minutes=$((duration / 60))
seconds=$((duration % 60))

echo "\nScript completed in ${minutes} minutes and ${seconds} seconds"
echo "Finished at $(date '+%Y-%m-%d %H:%M:%S')"
exit 0
