# php-mysql-backend

## Ime i prezime studenta
Ilvana Ikanović

## Naziv predmeta
Softver inženjering

## Opis projekta
Web aplikacija za upravljanje korisnicima (Users) razvijena kao školski projektni zadatak iz predmeta Softver inženjering. Aplikacija implementira kompletan **CRUD sistem** (Create, Read, Update, Delete) koristeći:

- **MySQL** – relaciona baza podataka za pohranu korisnika
- **PHP + PDO** – backend logika sa zaštitom od SQL Injection putem prepared statements
- **HTML5 + CSS3 + JavaScript** – responzivni frontend

### Funkcionalnosti:
- ✅ Dodavanje novog korisnika (Create – INSERT)
- ✅ Prikaz svih korisnika u tabeli (Read – SELECT)
- ✅ Izmjena podataka korisnika (Update – UPDATE)
- ✅ Brisanje korisnika (Delete – DELETE)
- ✅ Validacija podataka na frontendu (JavaScript) i backendu (PHP)
- ✅ Zaštita od SQL Injection (PDO Prepared Statements)
- ✅ Pretraga korisnika u realnom vremenu *(Bonus)*
- ✅ Paginacija *(Bonus)*
- ✅ SweetAlert2 potvrda pri brisanju *(Bonus)*

### Struktura projekta:
```
php-mysql-backend/
├── config.php       ← Konekcija na bazu (PDO)
├── index.php        ← Glavna stranica (frontend)
├── create.php       ← Dodavanje korisnika (INSERT)
├── read.php         ← Čitanje korisnika (SELECT)
├── update.php       ← Izmjena korisnika (UPDATE)
├── delete.php       ← Brisanje korisnika (DELETE)
├── assets/
│   ├── style.css
│   ├── script.js
│   └── screenshot.png
└── README.md
```

### Pokretanje:
1. Importuj SQL shemu u MySQL (npr. putem phpMyAdmin):
```sql
CREATE DATABASE php_mysql_backend;
USE php_mysql_backend;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ime VARCHAR(100) NOT NULL,
    prezime VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```
2. Podesi konekciju u `config.php` (host, user, password)
3. Pokrenuti kroz XAMPP/WAMP → `localhost/php-mysql-backend`

## Screenshot aplikacije

![Screenshot aplikacije](assets/screenshot.png)
