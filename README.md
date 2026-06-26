# User Management System (Test Task)

Веб-приложение для администрирования пользователей на чистом PHP без использования фреймворков.

---

## 🚀 Быстрый старт


1. Клонируйте репозиторий

```Powershell
git clone https://github.com/Kittienessless123/test-sibers-php

cd ./test-sibers-php
```

2.  Настройте окружение
    Скопируйте файл `.env.example` в `.env` и при необходимости отредактируйте параметры:

Powershell: 

```Powershell
Copy-Item .env.example .env
```
bash: 

```bash 
cp .env.example .env
```

3. Скопируйте файл nginx.conf.example в nginx.conf:

Powershell: 

```Powershell
Copy-Item .\nginx\nginx.conf.example .\nginx\nginx.conf
```
bash: 

```bash 
cd ./nginx && cp nginx.conf.example nginx.conf

```
4. . Запустите контейнеры

```bash
docker-compose up -d
```

5. Инициализируйте базу данных (миграции + сиды)

```bash

docker-compose exec php php server/bin/console.php db:reset
```

ЛИБО: накатите дамп базы данных

```bash

docker exec -i php-sibers-test-mysql-1 mysql -u root -proot test_db < server/storage/backups/backup_2026-06-26_17-51-27
```

6. Откройте в браузере

```text

http://localhost:8080
```

| Логин   | Пароль     |
| ------- | ---------- |
| `admin` | `admin123` |

📁 Структура проекта

```text

.
├── docker-compose.yml          # Docker-инфраструктура
├── nginx/
│   └── nginx.conf              # Конфигурация веб-сервера
├── public/                     # Публичная директория (DocumentRoot)
│   ├── index.php               # Точка входа (роутер)
│   ├── css/                    # Стили
│   └── js/                     # Клиентские скрипты
├── server/                     # Основной код приложения
│   ├── Dockerfile              # Сборка PHP-контейнера
│   ├── app/
│   │   ├── core/               # Ядро (Request, Response, Exceptions)
│   │   ├── http/               # Контроллеры и сервисы
│   │   ├── models/             # Модели (Entity)
│   │   └── repositories/       # Репозитории (работа с БД)
│   ├── bin/                    # Консольные команды
│   │   ├── console.php         # Миграции, сиды, управление БД
│   │   └── backup.php          # Ручной бэкап БД
│   ├── config/                 # Конфигурация
│   │   ├── database.php        # Настройки подключения
│   │   ├── DatabaseManager.php # PDO-обертка (Singleton)
│   │   ├── migrations/         # Миграции (SQL)
│   │   └── seeders/            # Сиды (тестовые данные)
│   ├── resources/              # Шаблоны
│   │   └── templates/          # HTML-шаблоны (header, list, login, etc.)
│   ├── storage/                # Хранилище
│   │   └── backups/            # SQL-дампы для бэкапов
│   └── tests/                  # Тесты (заглушка)
├── vendor/                     # Composer-зависимости
├── composer.json               # Автозагрузка (PSR-4)
└── .env                        # Переменные окружения
```

Конфигурация

Настройки БД

Файл: server/config/database.php

```php

return [
    'driver'   => 'mysql',
    'host'     => $_ENV['DB_HOST'] ?? 'mysql',
    'database' => $_ENV['DB_NAME'] ?? 'test_db',
    'username' => $_ENV['DB_USER'] ?? 'root',
    'password' => $_ENV['DB_PASSWORD'] ?? 'root',
];
```

Переменные окружения можно переопределить в файле .env.

🛠️ Консольные команды

Все команды выполняются внутри PHP-контейнера:

```bash

docker-compose exec php php server/bin/console.php [command]

```

### Доступные команды

| Команда            | Описание                                      |
| ------------------ | --------------------------------------------- |
| `migrate`          | Запустить все миграции                        |
| `migrate:rollback` | Откатить последнюю группу миграций            |
| `migrate:refresh`  | Откатить и запустить миграции заново          |
| `seed`             | Заполнить БД тестовыми данными                |
| `db:create`        | Создать базу данных                           |
| `db:drop`          | Удалить базу данных                           |
| `db:reset`         | Полный сброс (drop + create + migrate + seed) |

Примеры

```bash

# Полный сброс БД

docker-compose exec php php server/bin/console.php db:reset

# Только миграции

docker-compose exec php php server/bin/console.php migrate

# Только сиды

docker-compose exec php php server/bin/console.php seed

```

Структура базы данных
Таблица users
| Поле | Тип| Свойства | Описание |
| -----|----|--------- | --------------------------------------------- |
| id | CHAR(36) | PRIMARY KEY | UUID v4, уникальный идентификатор пользователя |
| login | VARCHAR(50) | UNIQUE, NOT NULL | Уникальный логин пользователя |
| password | VARCHAR(255) | NOT NULL | Хэш пароля (bcrypt) |
| first_name | VARCHAR(50) | NOT NULL | Имя пользователя |
| last_name | VARCHAR(50) | NOT NULL | Фамилия пользователя |
| gender | ENUM('male', 'female', 'other') | NOT NULL | Пол пользователя |
| birth_date | DATE | NULL | Дата рождения |

Таблица sessions
| Поле | Тип| Свойства | Описание |
| -----|----|--------- | --------------------------------------------- |
| id | VARCHAR(255) | PRIMARY KEY | Идентификатор сессии|
| user_id| CHAR(36) | FOREIGN KEY → users(id) | Ссылка на пользователя|
| payload | TEXT | NOT NULL | Данные сессии в формате JSON|
| last_activity | INT | NOT NULL | Время последней активности (Unix timestamp)|

Таблица migrations
| Поле | Тип| Свойства | Описание |
| -----|----|--------- | --------------------------------------------- |
| id |INT |AUTO_INCREMENT, PRIMARY KEY| Уникальный идентификатор записи |
| migration| VARCHAR(255)| NOT NULL| Название файла миграции|
| batch |INT |NOT NULL |Номер группы миграций (для отката)|
| executed_at |TIMESTAMP |DEFAULT CURRENT_TIMESTAMP| Дата и время выполнения миграции|

Схема БД

```text
┌─────────────────────────────────────────────────────────────┐
│                         users                               │
├─────────────────────────────────────────────────────────────┤
│  id           │ CHAR(36)     │ PRIMARY KEY (UUID v4)      │
│  login        │ VARCHAR(50)  │ UNIQUE, NOT NULL           │
│  password     │ VARCHAR(255) │ NOT NULL (bcrypt hash)     │
│  first_name   │ VARCHAR(50)  │ NOT NULL                   │
│  last_name    │ VARCHAR(50)  │ NOT NULL                   │
│  gender       │ ENUM         │ male / female / other      │
│  birth_date   │ DATE         │ NULL                       │
└─────────────────────────────────────────────────────────────┘
                              │
                              │ 1 : N
                              ▼
┌─────────────────────────────────────────────────────────────┐
│                         sessions                            │
├─────────────────────────────────────────────────────────────┤
│  id            │ VARCHAR(255) │ PRIMARY KEY                │
│  user_id       │ CHAR(36)     │ FOREIGN KEY → users(id)   │
│  payload       │ TEXT         │ NOT NULL                   │
│  last_activity │ INT          │ NOT NULL                   │
└─────────────────────────────────────────────────────────────┘
```

```text
┌─────────────┐          ┌─────────────┐
│    users    │          │  sessions   │
├─────────────┤          ├─────────────┤
│ id (PK)     │◄─────────│ user_id (FK)│
│ login       │          │ id          │
│ password    |          │ payload     │
│ birth_date  │          │ last_activity│
│ first_name  │          └─────────────┘
│ last_name   │
│ gender      │
└─────────────┘
```

🧪 Возможности

- Аутентификация администратора (сессии)
- CRUD-операции (создание, просмотр, редактирование, удаление)
- Валидация форм (уникальность логин, хэширование пароля)
- UUID v4 для идентификаторов пользователей
- Миграции и сиды (консольное управление)
- Docker-инфраструктура (Nginx + PHP-FPM + MySQL)
- PSR-4 автозагрузка
- Минималистичный адаптивный интерфейс

📦 Технологии

- PHP 8.1+ (чистый код, без фреймворков)
- MySQL 8.0 (через PDO)
- Docker & Docker Compose (контейнеризация)
- Nginx (веб-сервер)
- Composer (автозагрузка PSR-4)
- HTML5 + CSS3 (адаптивная верстка)
- Vanilla JS (модальные окна, валидация)

📝 Лицензия

Проект выполнен в рамках тестового задания. Все права принадлежат автору.

👤 Автор

Екатерина

Связаться: paranina.thebell@gmail.com, тг - @Kittienessless
