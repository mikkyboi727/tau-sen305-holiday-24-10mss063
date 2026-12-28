# SEN 305: Multi-User Blog Platform

- Full name: Ademola Michael
- Matric no.: 24/10mss063
- PHP: 8.4.27
- Laravel Framework 13.49.0

## Setup
    composer install
    cp .env.example .env
    php artisan key:generate
    php artisan jwt:secret
    touch database/database.sqlite
    php artisan migrate --seed
    php artisan storage:link
    php artisan serve

Requires the PHP sodium extension.
Test login: test@example.com / password

API collection: docs/api_collection.json (set base_url to your server address).
Screenshots: screenshots/
