Ты должен запускать обновление проекта и проверку каждый раз командой docker compose run ca-app bash bin/run):

# Подкоманды для проверки
- composer update
- php-cs-fixer
- phpstan
- deptrac
- phpunit