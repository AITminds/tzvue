# Запуск проекта

## Что нужно

1. PHP 8.3+
2. Composer
3. Node.js 20+ и npm

Для запуска проекта в PHP должны быть включены расширения:
1. `mbstring`
2. `xml`
3. `dom`
4. `pdo_sqlite`
5. `sqlite3`

## Установка

В корне проекта выполнить:

```bash
composer install
npm install
cp .env.example .env
touch database/database.sqlite
php artisan key:generate
```

## Запуск

Открыть два терминала в папке проекта.

### Терминал 1

```bash
php artisan serve
```

### Терминал 2

```bash
npm run dev
```

Открыть в браузере:

```text
http://127.0.0.1:8000
```

## Если `php artisan serve` не работает

Можно запустить встроенный PHP-сервер:

### Терминал 1

```bash
php -S 127.0.0.1:8000 -t public
```

### Терминал 2

```bash
npm run dev
```

## Страницы

1. `/` - форма обратной связи
2. `/submissions` - список отправленных форм из `vuex`
