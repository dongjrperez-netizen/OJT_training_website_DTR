release: php artisan migrate --force
web: php artisan config:clear && php artisan optimize && php artisan serve --host=0.0.0.0 --port=$PORT
reverb: php artisan reverb:start --host=0.0.0.0 --port=8081
queue: php artisan queue:work --tries=3 --timeout=60