
@echo off
cd /d F:\apps\ezz_elarab_market

echo Collecting project information...

(
echo ================= PROJECT INFO =================
php artisan --version
php -v
echo.
echo ================= DIRECTORY TREE =================
tree /F /A
echo.
echo ================= ROUTES =================
php artisan route:list
echo.
echo ================= MIGRATION STATUS =================
php artisan migrate:status
echo.
echo ================= COMPOSER =================
type composer.json
echo.
echo ================= ROUTES FILE =================
type routes\web.php
echo.
echo ================= MODELS =================
for %%f in (app\Models\*.php) do (
echo.
echo ========== %%f ==========
type "%%f"
)
echo.
echo ================= CONTROLLERS =================
for %%f in (app\Http\Controllers\*.php) do (
echo.
echo ========== %%f ==========
type "%%f"
)
echo.
echo ================= MIGRATIONS =================
for %%f in (database\migrations\*.php) do (
echo.
echo ========== %%f ==========
type "%%f"
)
echo.
echo ================= VIEWS =================
for /R resources\views %%f in (*.php) do (
echo.
echo ========== %%f ==========
type "%%f"
)
) > project_report.txt 2>&1

echo.
echo Report created: project_report.txt
pause
