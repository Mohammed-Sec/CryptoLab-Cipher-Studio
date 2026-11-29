# CryptoLab: Interactive Cipher Studio & Visualizer

An interactive, full-stack web-based cryptography learning platform, real-time cipher visualizer, and Capture-The-Flag (CTF) challenge arena built from scratch using **PHP, MySQL, JavaScript, HTML5, and CSS3**.

CryptoLab bridges theoretical cryptography and hands-on practice by letting users inspect how classical and modern encryption algorithms transform plaintext step by step, solve guided cipher labs, and track their progress across difficulty tiers.

---

## Core Modules & Features

### 1. Interactive Cipher Studio (`studio.php`)
- **Real-Time Encryption & Decryption Sandbox:** Test custom plaintext and secret keys across multiple cryptographic algorithms in a unified workspace (`studio.js`, `studio.css`).
- **Visual Step-by-Step Breakdown:** Demonstrates internal cipher mechanics—such as alphabet shifts, polyalphabetic key tables, 5×5 Playfair key matrices, and block cipher transformations—rather than treating encryption as a black box.

### 2. Guided Cryptography Labs (`labs.php`)
The curriculum is organized into progressive modules from foundational historical ciphers to modern symmetric block ciphers:
- **Historical & Classical Track (`ancient.php`):**
  - **Atbash Cipher (`atbash_lab.php` / `atbash.js`):** Monoalphabetic substitution using reverse-alphabet mapping.
  - **Caesar Cipher (`caesar_lab.php` / `caesar.js`):** Shift-based substitution with interactive offset exploration.
  - **Vigenère Cipher (`vigenere_lab.php` / `vigenere.js`):** Polyalphabetic substitution using repeating keyword streams.
  - **Playfair Cipher (`playfair_lab.php` / `playfair.js`):** Digraph substitution operating on a 5×5 key square with `I/J` merging and duplicate-letter padding.
- **Modern Symmetric Cryptography Track (`modern.php`):**
  - **DES (`des_lab.php` / `des.js`):** Data Encryption Standard block cipher concepts and key scheduling.
  - **AES (`aes_lab.php` / `aes.js`):** Advanced Encryption Standard symmetric encryption workflows.
- **Capstone Boss Lab (`boss_lab.php` / `boss_lab.js`):**
  - A multi-stage CTF-style final challenge requiring learners to identify cipher types, chain decryption techniques, and recover hidden flags.

### 3. Authentication & Progress Persistence (`auth.php`, `progress.php`)
- **Account Management:** Full user registration and login gateway (`index.html`, `app.php`, `auth.php`) with client-side input validation (`auth.js`).
- **Database-Backed Progress Tracking:** Stores user profiles and completed lab milestones in MySQL (`database.sql`) via `progress.php` so learners can resume their progress across sessions.

---

## Project Structure

    CryptoLab-Cipher-Studio/
    ├── index.html              # Landing page & authentication entry point
    ├── app.php                 # Main application shell and navigation routing
    ├── studio.php              # Interactive Cipher Studio interface
    ├── studio.js / studio.css  # Cipher Studio client logic and styling
    ├── labs.php                # Lab hub and progression overview
    ├── ancient.php             # Classical cryptography module index
    ├── modern.php              # Modern cryptography module index
    ├── atbash_lab.php / .js    # Atbash cipher lab & algorithm implementation
    ├── caesar_lab.php / .js    # Caesar cipher lab & algorithm implementation
    ├── vigenere_lab.php / .js  # Vigenère cipher lab & algorithm implementation
    ├── playfair_lab.php / .js  # Playfair cipher lab & algorithm implementation
    ├── des_lab.php / .js       # DES cipher lab & algorithm implementation
    ├── aes_lab.php / .js       # AES cipher lab & algorithm implementation
    ├── boss_lab.php / .js      # Final multi-cipher CTF challenge
    ├── auth.php / auth.js      # User login, registration, and session handling
    ├── progress.php            # Server-side lab completion tracking endpoint
    ├── database.sql            # MySQL database schema for users and progress
    └── .htaccess               # Apache server routing and access configuration

---

## Tech Stack
- **Frontend:** HTML5, CSS3, Vanilla JavaScript (ES6+)
- **Backend:** PHP (Session management & REST-style progress endpoints)
- **Database:** MySQL
- **Web Server:** Apache (XAMPP)

---

## Local Setup (XAMPP)

1. **Clone or Download** this repository into your XAMPP web root directory:

       C:\xampp\htdocs\CryptoLab-Cipher-Studio

2. **Start Services:** Open the **XAMPP Control Panel** and start both **Apache** and **MySQL**.
3. **Import the Database:**
   - Open `http://localhost/phpmyadmin` in your browser.
   - Create a new database and import `database.sql` to generate the required tables.
4. **Launch the App:** Navigate to `http://localhost/CryptoLab-Cipher-Studio/`.
