@echo off
rem Klien mysql untuk komputer tanpa MySQL: memakai klien di dalam container fafra-mysql (dipakai artisan migrate).
docker exec -i -e MYSQL_PWD=%LARAVEL_LOAD_PASSWORD% fafra-mysql mysql -uroot %LARAVEL_LOAD_DATABASE%
