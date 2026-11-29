# CryptoLab: Interactive Cipher Studio & Visualizer

An interactive web-based cryptography learning platform and CTF arena built with **PHP, MySQL, JavaScript, HTML, and CSS**.

## Features
- **Interactive Cipher Visualizers:** Step-by-step encryption and decryption labs for Classical and Modern ciphers (`Caesar`, `Atbash`, `Vigenère`, `Playfair`, `DES`, and `AES`).
- **Historical & Modern Labs:** Guided progression modules (`ancient.php`, `modern.php`) plus a final `Boss Lab` challenge.
- **User Authentication & Progress Tracking:** MySQL-backed login and registration (`auth.php`, `database.sql`) with lab completion tracking (`progress.php`).

## Setup (XAMPP)
1. Place the project folder inside `htdocs/`.
2. Import `database.sql` into **phpMyAdmin**.
3. Start **Apache** and **MySQL** in XAMPP and open `http://localhost/CryptoLab-Cipher-Studio/`.
