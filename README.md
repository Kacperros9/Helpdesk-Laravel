# Helpdesk IT

System zgłoszeń i wsparcia IT napisany w Laravelu. Klienci zgłaszają problemy, pracownicy je przejmują i rozwiązują w prostym czacie, a administrator zarządza kontami, kategoriami i całym panelem.

## Funkcjonalności

- **Role użytkowników**: Klient, Pracownik (Staff), Administrator — każda rola ma własny panel i zestaw uprawnień.
- **Zgłoszenia**: tworzenie, przypisywanie kategorii i priorytetu, przejmowanie zgłoszenia przez pracownika, czat między klientem a opiekunem, zamykanie zgłoszenia.
- **Panel admina**: zarządzanie użytkownikami (edycja, avatar, opis, usuwanie), kategoriami, podgląd statystyk.
- **Strona główna**: prezentacja zespołu (rzeczywiste konta pracowników z avatarem/inicjałami), kategorie wsparcia, FAQ, formularz kontaktowy.

## Stack technologiczny

- PHP 8.1+, Laravel 10
- PostgreSQL
- Blade + czysty CSS/JS (`public/css`, `public/js`) — bez Vite/Node, więc do uruchomienia **nie jest potrzebny Node.js**

## Uruchomienie z Dockerem (zalecane)

Wymagania: [Docker](https://www.docker.com/) + Docker Compose.

```bash
git clone <adres-repo>
cd helpdesk-laravel
cp .env.example .env
docker compose up --build
```

Po chwili aplikacja będzie dostępna na **http://localhost:8000**.

Co dzieje się automatycznie przy pierwszym starcie kontenera:
- generowany jest `APP_KEY`,
- uruchamiane są migracje bazy danych,
- tworzony jest dowiązanie `storage:link` (avatary użytkowników),
- baza jest zasilana danymi demo (`db:seed`) — tylko raz, kolejne restarty kontenera tego nie powtarzają.

Kontener PHP łączy się z osobnym kontenerem PostgreSQL (`db`) — wartości `DB_*` z `.env` są na potrzeby Dockera nadpisywane automatycznie, więc **nie trzeba ręcznie edytować `.env`** pod kątem bazy danych.

Dane (baza Postgresa, przesłane avatary) są trzymane w wolumenie/bind mouncie i przetrwają restart kontenera. Żeby zacząć całkowicie od zera (świeża baza + ponowny seed):

```bash
docker compose down -v
rm -f storage/app/.seeded
docker compose up --build
```

## Uruchomienie lokalnie (bez Dockera)

Wymagania: PHP 8.1+, Composer, PostgreSQL.

```bash
composer install
cp .env.example .env
# w .env ustaw dane swojej lokalnej bazy PostgreSQL (DB_HOST, DB_DATABASE, DB_USERNAME, DB_PASSWORD)
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Aplikacja będzie dostępna na **http://localhost:8000**.

## Konta testowe (po seedzie)

Wszystkie konta mają hasło: **`Dupa123!`**

| Rola          | E-mail                     |
|---------------|-----------------------------|
| Administrator | admin@helpdesk.test         |
| Pracownik     | jan@helpdesk.test           |
| Pracownik     | anna@helpdesk.test          |
| Pracownik     | marek@helpdesk.test         |
| Pracownik     | agnieszka@helpdesk.test     |
| Klient        | piotr@helpdesk.test         |
| Klient        | kasia@helpdesk.test         |
| Klient        | tomek@helpdesk.test         |
