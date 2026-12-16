# Akce a registrace účastníků

Katalog akcí s registracemi návštěvníků (Laravel 12, Blade, SQLite).

## Spuštění
Požadavky: PHP 8.2+ (s rozšířením pdo_sqlite) a Composer.

```bash
composer install
cp .env.example .env          # Windows: copy .env.example .env
php artisan key:generate
php -r "touch('database/database.sqlite');"
php artisan migrate --seed
php artisan serve
```

| Adresa | Obsah |
|---|---|
| `/` | veřejný katalog, filtr podle měsíce a místa |
| `/akce/{id}` | detail akce a registrace |
| `/events` | správa akcí (CRUD) |

## Testy
`php artisan test` (na GitHubu se spouští automaticky, záložka **Actions**).

Testy pokrývají neveřejnou akci, duplicitní e-mail a plnou kapacitu.

## Poznámka
Správa akcí není chráněná přihlášením, protože ho zadání nevyžaduje. Před veřejným nasazením ho doplňte.
