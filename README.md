# 💻️ Helpdesk IT

Wewnętrzny system zgłoszeń, który ma zastąpić rozpraszanie problemów technicznych po mailach, czatach firmowych i karteczkach na biurku. Zamiast tego, wszystko trafia w jedno miejsce.

<img width="2542" height="1265" alt="image" src="https://github.com/user-attachments/assets/770cd724-3902-4d89-bf1f-cc5e0f41f04a" />

## 🛠️ Stack technologiczny

- PHP 8.1+, Laravel 10
- PostgreSQL
- Blade + czysty CSS/JS (`public/css`, `public/js`) - bez Vite/Node, więc do uruchomienia **nie jest potrzebny Node.js**

## Uruchomienie

Projekt można odpalić dwoma niezależnymi sposobami - wybierz jeden, w zależności od tego, jak preferujesz:

| | Opcja 1: Docker | Opcja 2: Lokalnie |
|---|---|---|
| Co potrzebujesz | tylko Docker + Docker Compose | PHP 8.1+, Composer, PostgreSQL na komputerze |
| Ile kroków | 4 komendy, jedna z nich stawia wszystko | trzeba ręcznie skonfigurować bazę i zależności |
| Dla kogo | chcesz po prostu zobaczyć działającą appkę | wolisz mieć pełną kontrolę / już masz lokalne PHP+Postgres |

<br>
Poniżej obie metody opisane krok po kroku.

---
<div align="center">
  
### Opcja 1:

</div>

Wymagania: [Docker](https://www.docker.com/) + Docker Compose.

```bash
git clone https://github.com/Kacperros9/Helpdesk-Laravel.git
cd Helpdesk-Laravel
cp .env.example .env
docker compose up --build
```

Po chwili aplikacja będzie dostępna na **http://localhost:8000**.

Co dzieje się automatycznie przy pierwszym starcie kontenera:
- generowany jest `APP_KEY`,
- uruchamiane są migracje bazy danych,
- tworzony jest dowiązanie `storage:link` (avatary użytkowników),
- baza jest zasilana danymi demo (`db:seed`) — tylko raz, kolejne restarty kontenera tego nie powtarzają.

Kontener PHP łączy się z osobnym kontenerem PostgreSQL (`db`) - wartości `DB_*` z `.env` są na potrzeby Dockera nadpisywane automatycznie, więc **nie trzeba ręcznie edytować `.env`** pod kątem bazy danych.

Dane (baza Postgresa, przesłane avatary) są trzymane w wolumenie/bind mouncie i przetrwają restart kontenera. Żeby zacząć całkowicie od zera (świeża baza + ponowny seed):

```bash
docker compose down -v
rm -f storage/app/.seeded
docker compose up --build
```

---

<div align="center">
  
### Opcja 2:

</div>

Wymagania: PHP 8.1+, Composer, PostgreSQL zainstalowane i działające na Twoim komputerze.

```bash
git clone https://github.com/Kacperros9/Helpdesk-Laravel.git
cd Helpdesk-Laravel
composer install
cp .env.example .env
# w .env ustaw dane swojej lokalnej bazy PostgreSQL (DB_HOST, DB_DATABASE, DB_USERNAME, DB_PASSWORD)
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Aplikacja będzie dostępna na **http://localhost:8000**.

---

## Konta testowe (po seedzie)

Wszystkie konta mają hasło: **`P@ssword123!`**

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

<br>

## Dla kogo system jest przeznaczony

System został pomyślany jako wewnętrzne narzędzie jednej firmy z własnym działem wsparcia IT i kadrą liczącą od kilkudziesięciu do kilkuset pracowników - nie jako produkt do wdrożenia przez wielu różnych klientów naraz.<br>
W tym repozytorium reprezentuje go fikcyjna firma "Helpdesk IT".<br><br>
W jej ramach z systemu korzystają trzy grupy:

- **Pracownicy firmy (Klienci w systemie)** - każdy, kto ma problem techniczny (sprzęt, oprogramowanie, dostęp do konta, sieć, poczta itd.) i chce go zgłosić bez szukania, do kogo akurat napisać.
- **Zespół wsparcia IT (Pracownicy)** - osoby przyjmujące zgłoszenia, kontaktujące się ze zgłaszającym i rozwiązujące problem.
- **Administrator** - zarządza całością: kontami, kategoriami zgłoszeń i statystykami działania helpdesku.

## Co konkretnie się w nim robi

- **Klient** rejestruje konto, zgłasza problem (wybiera kategorię i priorytet, opisuje sprawę), a następnie widzi status zgłoszenia i rozmawia na czacie z osobą, która się nim zajmuje, aż do zamknięcia sprawy.
- **Pracownik wsparcia** widzi listę zgłoszeń czekających na obsługę, przejmuje wybrane (od tego momentu jest „opiekunem” sprawy), odpowiada klientowi na czacie i zamyka zgłoszenie, gdy problem jest rozwiązany.
- **Administrator** tworzy i edytuje konta pracowników, zarządza listą kategorii zgłoszeń, usuwa konta oraz ma wgląd w statystyki panelu (np. liczbę zamkniętych zgłoszeń).

## Funkcjonalności

- **Role użytkowników**: Klient, Pracownik (Staff), Administrator - każda rola ma własny panel i zestaw uprawnień.
- **Zgłoszenia**: tworzenie, przypisywanie kategorii i priorytetu, przejmowanie zgłoszenia przez pracownika, czat między klientem a opiekunem, zamykanie zgłoszenia.
- **Panel admina**: zarządzanie użytkownikami (edycja, avatar, opis, usuwanie), kategoriami, podgląd statystyk.
- **Strona główna**: prezentacja zespołu (rzeczywiste konta pracowników z avatarem/inicjałami), kategorie wsparcia, FAQ, formularz kontaktowy.
