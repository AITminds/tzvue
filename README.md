# TZ

Небольшое SPA на Laravel + Vue + Vuex + Vue Router.

В проекте есть:
1. Страница с формой обратной связи
2. Страница со списком отправленных форм из `vuex`
3. Laravel API для приема формы
4. Простая фабрика сохранения с вариантами `database` и `email`

## Требования

Для запуска на другом ПК должны быть установлены:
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

1. Клонировать проект и перейти в папку:

```bash
git clone <repo_url>
cd TZ
```

2. Установить PHP-зависимости:

```bash
composer install
```

3. Установить frontend-зависимости:

```bash
npm install
```

4. Создать `.env` из примера:

```bash
cp .env.example .env
```

5. Сгенерировать ключ приложения:

```bash
php artisan key:generate
```

6. Создать sqlite-файл, если его нет:

```bash
touch database/database.sqlite
```

## Запуск

Нужно открыть два терминала.

### Терминал 1

```bash
php artisan serve
```

### Терминал 2

```bash
npm run dev
```

После этого приложение будет доступно по адресу:

```text
http://127.0.0.1:8000
```

## Маршруты

1. `/` - форма обратной связи
2. `/submissions` - список форм из `vuex`

## Как это работает

1. Форма отправляет `POST` запрос на Laravel API
2. Бэкенд валидирует данные и передает их в фабрику сохранения
3. Фабрика выбирает saver: `database` или `email`
4. После успешного ответа запись сохраняется во `vuex`
5. На странице списка данные читаются только из `vuex`, без запроса к серверу

## Если `php artisan serve` не запускается

Проверь, что в PHP установлены нужные расширения.

Для Debian/Ubuntu/Kali это обычно:

```bash
sudo apt update
sudo apt install php-mbstring php-xml php-sqlite3
```

После этого снова выполнить:

```bash
composer install
php artisan key:generate
php artisan serve
```
