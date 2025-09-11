composer install
cp .env.example .env
php artisan key:generate
echo "Не забудь настроить .env файл и запустить: php artisan migrate"
