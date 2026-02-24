release: php artisan migrate --force && php artisan db:seed
web: php artisan config:clear && php artisan optimize && php-fpm -D && nginx -g 'daemon off;'
reverb: php artisan reverb:start --host=0.0.0.0 --port=8080
queue: php artisan queue:work --tries=3 --timeout=60