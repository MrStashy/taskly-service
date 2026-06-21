**Taskly Service**

1. Clone repo
2. Run 'cp .env.example .env' to create a usable .env
3. Run 'composer install'
4. Build the SQLite DB and seed with command 'touch database/database.sqlite && php artisan migrate --seed'
   1. If you want a clean DB use command 'touch database/database.sqlite && php artisan migrate'
5. Run 'php artisan serve'
6. Ensure service is running on http://127.0.0.1:8000
7. Enjoy

Note: there is an Insomnia API collection saved in root. 