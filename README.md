# Тестовое задание с виджетом курсов валют

## Развертывание приложения

1. Клонируйте этот репозиторий с помощью команды:
```bash
git clone <URL_репозитория>
cd <имя_папки_репозитория>
```
2. Установите доступы в файле .env, например:
```env
APP_ENV=dev
APP_SECRET=
DEFAULT_URI=http://localhost
MYSQL_ROOT_PASSWORD=adminadmin
MYSQL_DATABASE=database
MYSQL_USER=admin
MYSQL_PASSWORD=admin
DATABASE_URL="mysql://admin:admin@database:3306/database?serverVersion=8.3&charset=utf8mb4"
MESSENGER_TRANSPORT_DSN=doctrine://default?auto_setup=0
MAILER_DSN=null://null
```

3. Установите все зависимости с помощью команды:
```bash
composer install
```
4. Поднимите контейнера с помощью команды:
```bash
docker-compose up -d
```

5. Проведите миграцию таблиц командой:
```bash
php bin/console doctrine:migrations:migrate
```
## Включение расписания обновления валют

Код расписания уже включен в репозиторий. Для запуска обновления просто воспользуйтесь командой:
```bash
nohup php bin/console messenger:consume scheduler_default -vv > var/log/scheduler.log 2>&1 &
```

### Ручное обновление
Присутствует консольная команда для ручного обновления валют:
```bash
php bin/console app:update-currency
```

ВНИМАНИЕ!
База данных поднимется пустая. Для отображения курсов валют и их обновления необходимо добавить их в базу данных.