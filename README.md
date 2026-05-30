# Środowisko INF.03 - Docker

Kompletne środowisko do nauki na egzamin **INF.03** (Tworzenie i administrowanie stronami i aplikacjami internetowymi oraz bazami danych).

## Co jest w środku

| Usługa | Port | Login |
|--------|------|-------|
| **Nginx + PHP 8.2** | http://localhost:8080 | - |
| **phpMyAdmin** | http://localhost:8081 | `root` / `root` |
| **MariaDB** | localhost:3306 | `root`/`root` lub `uczen`/`uczen` |

Rozszerzenia PHP: `mysqli`, `pdo_mysql`, `gd`, `zip`, `mbstring`, `intl`, `opcache` — wszystko czego potrzebujesz na egzaminie.

## Uruchomienie

```bash
docker compose up -d --build
```

Pierwsze uruchomienie potrwa kilka minut (budowanie obrazu PHP). Potem już szybko.

Zatrzymanie:
```bash
docker compose down
```

Reset bazy danych (usuwa wszystkie dane!):
```bash
docker compose down -v
```

## Jak pracować

1. Wszystkie pliki strony wrzucaj do folderu `./www/`
2. Otwórz http://localhost:8080 — zobaczysz, że wszystko działa + test bazy
3. Bazę danych edytujesz w http://localhost:8081

## ⚠️ WAŻNE - host bazy w kodzie PHP

W kodzie PHP **host to `mysql`**, NIE `localhost`:

```php
// ✅ DOBRZE
$db = new mysqli("mysql", "uczen", "uczen", "szkola");

// ❌ ŹLE (w kontenerze nie zadziała)
$db = new mysqli("localhost", "uczen", "uczen", "szkola");
```

To dlatego, że PHP łączy się z bazą wewnątrz sieci Dockera, gdzie `mysql` to nazwa kontenera.

## Przykładowa baza

W bazie `szkola` masz już 3 tabele z danymi:
- `uczniowie` (id, imie, nazwisko, klasa, data_urodzenia, email)
- `przedmioty` (id, nazwa)
- `oceny` (id, uczen_id, przedmiot_id, ocena, data_wystawienia) — z kluczami obcymi

Idealne do ćwiczenia JOIN-ów i typowych zapytań egzaminacyjnych.

## Typowe zadania do przećwiczenia

1. Wyświetl wszystkich uczniów klasy 3TP
2. Średnia ocen każdego ucznia (GROUP BY + JOIN)
3. Formularz dodający nowego ucznia
4. Walidacja formularza w JavaScript (przed wysłaniem)
5. Strona logowania z sesją PHP

## Struktura plików

```
inf03-docker/
├── docker-compose.yml      # główna konfiguracja
├── php/Dockerfile          # obraz PHP z rozszerzeniami
├── nginx/default.conf      # konfiguracja serwera
├── www/                    # TU WRZUCASZ SWÓJ KOD
│   └── index.php           # plik testowy
└── mysql-init/01-init.sql  # przykładowa baza
```
