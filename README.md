# Nexora (core)
Demo accounts (password `Examly123!`, change it): admin@ / teacher@ / student@nexora.test
Database name: nexora. Folder: nexora (http://nexora.test).

## Laragon / XAMPP / shared hosting
1. Laragon: copy the folder to `C:\laragon\www\nexora`, restart, open http://nexora.test.
   XAMPP: copy to `htdocs/nexora`, open http://localhost/nexora.
2. In phpMyAdmin create database `nexora` (utf8mb4), then Import `database.sql`.
3. Copy `.env.example` to `.env` and set your credentials.
4. Check `health.php`: it should report "ok".

## Wasmer
Not verified. It needs a PHP runtime and a MySQL database; set the DB_* variables there.
phpMyAdmin only manages a database, it does not host one. Block `.env` if .htaccess is ignored.
