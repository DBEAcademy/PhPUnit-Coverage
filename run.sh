docker build -t phpunit-coverage .

docker run --rm \
  -v "$(pwd):/app" \
  phpunit-coverage \
  bash -c "composer install && ./vendor/bin/phpunit --coverage-html coverage --coverage-text"