# Simple Library (Laravel 11 + MySQL)

## Requirements
- PHP >= 8.2, Composer >= 2.5
- MySQL
- Laravel 11

## Setup
db_name = simple_library
composer install
cp .env.example .env
# set DB_* di .env
php artisan key:generate
php artisan migrate --force
php artisan db:seed --class=BookSeeder --force
php artisan serve

## fast testing
### list
curl -X GET http://127.0.0.1:8000/api/books

### create
curl -X POST http://127.0.0.1:8000/api/books \
  -H "Content-Type: application/json" \
  -d '{"title":"Domain-Driven Design","author":"Eric Evans","year":2003}'

### show
curl -X GET http://127.0.0.1:8000/api/books/1

### update
curl -X PUT http://127.0.0.1:8000/api/books/1 \
  -H "Content-Type: application/json" \
  -d '{"title":"Clean Code (Updated)","author":"Robert C. Martin","year":2008}'

### delete
curl -X DELETE http://127.0.0.1:8000/api/books/1
