# estate-listings

REST API объявлений о недвижимости: Symfony, MySQL, Redis, Nginx, Docker.

## Запуск

```bash
docker compose up -d --build
docker compose exec php composer install
docker compose exec php bin/console doctrine:migrations:migrate -n
docker compose exec php bin/console app:seed --count=500
```

API: http://localhost:8080

## Тесты

```bash
docker compose exec php bin/console doctrine:migrations:migrate -n --env=test
docker compose exec php php bin/phpunit
```

## Методы

| Метод | Путь | Что делает |
|---|---|---|
| GET | /api/listings | поиск: city, rooms, minPrice, maxPrice, sort, page, perPage |
| GET | /api/listings/{id} | одно объявление |
| POST | /api/listings | создать объявление |
| GET | /health | проверка MySQL и Redis |
| GET | /metrics | счётчики в формате Prometheus |

## Решения

- **Индекс `(city, rooms, price)`**: сначала столбцы с равенством, потом диапазон и сортировка по цене.
- **Кэш поиска в Redis**: ключ строится из всех параметров фильтра, TTL 5 минут. При создании объявления сбрасываются все результаты по тегу. Просто и без устаревших данных, но при частых записях доля попаданий будет низкой.
- **Валидация через DTO**: неверные данные получают 422 до обращения к базе.
- **Логи**: JSON в stderr, одна строка на запрос с длительностью.

## Чего нет

- авторизации: POST открыт всем, в проде так нельзя;
- полнотекстового поиска по описанию;
- keyset-пагинации: на глубоких страницах OFFSET будет медленным.
