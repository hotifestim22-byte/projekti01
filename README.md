# Menuja Digjitale e Restorantit

Aplikacion PHP/MySQL me faqe publike dhe panel administratori.

## Nisja në localhost

1. Hap Laragon dhe krijo një databazë të quajtur `restaurant_menu`.
2. Importo skedarin `database.sql` në phpMyAdmin.
3. Nëse është e nevojshme, kopjo `config.example.php` si `config.php` dhe vendos të dhënat lokale.
4. Hap projektin përmes URL-së të Laragon-it.

## Përdorimi

- Menuja publike: `index.php`
- Hyrja e adminit: `admin/login.php`
- Kredenciale demo lokale: `admin` / `Admin123!`

Pas publikimit, krijo një fjalëkalim unik për adminin dhe përditëso hash-in në tabelën `admins`. Mos e vendos fjalëkalimin real në këtë dokument.

## Publikimi

1. Krijo databazën në hosting dhe importo `database.sql`.
2. Në host, kopjo `config.example.php` në `config.php` dhe vendos hostin, emrin e databazës, përdoruesin dhe fjalëkalimin.
3. Ngarko të gjithë skedarët në dosjen publike, përveç `database.sql`, `config.php`, `.gitignore` dhe dosjeve të Git-it.
4. Mos ngarko `database.sql` në dosjen publike të një hostimi real.
5. Admini duhet të hapet vetëm në HTTPS.

## GitHub

Mos publikoni `config.php`, kredenciale hostimi ose fjalëkalime reale.
