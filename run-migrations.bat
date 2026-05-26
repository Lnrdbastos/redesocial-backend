@echo off
cd /d "C:\projetos\redesocialapp.worktrees\agents-check-database-posts-users-setup"
echo Executando migrations...
php spark migrate
echo.
echo Executando seeders...
php spark db:seed MainSeeder
echo.
echo Pronto!
pause