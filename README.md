# Scheduler

> Aplikacja webowa do organizacji zadań i monitorowania postępów.

Scheduler to aplikacja do zarządzania zadaniami, stworzona w PHP z wykorzystaniem MySQL, Bootstrap, jQuery oraz Chart.js. Umożliwia wygodne planowanie obowiązków, zarządzanie ich statusem oraz analizowanie wykonanych zadań za pomocą interaktywnego wykresu.

---

# 📋 Funkcjonalności

## ✅ Zarządzanie zadaniami

Użytkownik może:

- dodawać nowe zadania,
- edytować istniejące zadania,
- usuwać zadania,
- zmieniać status zadania,
- przeglądać listę wszystkich aktywnych zadań.

---

## 📅 Zarządzanie terminami

Każde zadanie posiada termin realizacji.

System automatycznie:

- rozpoznaje zadania, których termin już minął,
- przenosi je do sekcji **Archiwum**,
- oddziela zadania aktywne od archiwalnych.

---

## 📊 Statystyki

Aplikacja prezentuje liczbę wykonanych zadań z bieżącego tygodnia w postaci interaktywnego wykresu.

Do wizualizacji danych wykorzystano bibliotekę **Chart.js**, dzięki której użytkownik może szybko ocenić swoją aktywność.

---

# 🖼️ Zrzuty ekranu

### Dashboard

![Dashboard](img_readme/dashboard.png)

### Archiwum

![Archiwum](img_readme/archive.png)

---

# 🛠️ Technologie

### Backend

- PHP
- MySQL

### Frontend

- HTML
- CSS
- Bootstrap
- JavaScript
- jQuery

### Biblioteki

- Chart.js

---

# ⚙️ Instalacja

1. Sklonuj repozytorium

```bash
git clone https://github.com/Dominika45/Scheduler.git
```

2. Utwórz bazę danych MySQL.

3. Zaimportuj plik SQL znajdujący się w katalogu `database/`.

4. Skonfiguruj połączenie z bazą danych.

5. Uruchom aplikację na serwerze obsługującym PHP.

---

# 🔄 Cykl życia zadania

```text
Dodanie zadania
        │
        ▼
Status: Oczekujące
        │
        ▼
Edycja zadania
        │
        ▼
Zmiana statusu
        │
        ▼
Ukończone
        │
        ├────────────► Wykres tygodniowy
        │
        ▼
Po terminie realizacji
        │
        ▼
Archiwum
```

---

# 📈 Statystyki

Aplikacja analizuje wykonane zadania i prezentuje ich liczbę z bieżącego tygodnia przy użyciu biblioteki **Chart.js**.

Dzięki temu użytkownik może:

- monitorować swoją produktywność,
- analizować postępy,
- śledzić liczbę ukończonych zadań.

---

# 🎯 Główne cele projektu

Projekt został stworzony w celu rozwijania umiejętności związanych z:

- projektowaniem aplikacji CRUD,
- programowaniem w PHP,
- obsługą relacyjnych baz danych MySQL,
- operacjami na datach i czasie,
- wizualizacją danych z wykorzystaniem Chart.js,
- projektowaniem responsywnego interfejsu użytkownika.

---

# 🚀 Możliwe kierunki rozwoju

- logowanie i rejestracja użytkowników,
- kategorie zadań,
- priorytety zadań,
- przypomnienia e-mail,
- współdzielenie list zadań,
- filtrowanie i wyszukiwanie,
- eksport danych do PDF lub CSV,
- kalendarz z harmonogramem zadań.

---

# 👨‍💻 Autor

Projekt wykonany hobbistycznie jako część portfolio programisty PHP.

Aplikacja stanowi przykład wykorzystania technologii PHP, MySQL, Bootstrap, jQuery oraz Chart.js do stworzenia funkcjonalnego systemu zarządzania zadaniami z elementami analizy danych.