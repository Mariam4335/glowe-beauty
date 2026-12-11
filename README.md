# Glowé Beauty - Web Final Project

## How to run locally (XAMPP)
1. Install XAMPP, start **Apache** and **MySQL**.
2. Copy this folder to `C:\xampp\htdocs\glowe-beauty`.
3. Open http://localhost/phpmyadmin -> **Import** -> choose `database.sql`.
4. Open http://localhost/glowe-beauty/index.php

## How to publish (InfinityFree)
1. Create a free account and a hosting account at infinityfree.com.
2. In the control panel: **MySQL Databases** -> create a database. Note the host, username, database name and password.
3. Open phpMyAdmin from the panel, select your database, and import `database.sql`.
   - IMPORTANT: delete the first two lines (`CREATE DATABASE ...` and `USE ...`) before importing, because the hosting already gives you a database.
4. Edit `config.php` with the values from step 2.
5. Upload everything inside this folder to the `htdocs` folder (File Manager or FTP).
6. Open your site link and test: Products page (reads from DB) and Contact form (writes to DB).

## Requirements checklist
1. Navigation: 5 pages, Home link in the menu on every page
2. Topic: cosmetics store
3. Anchors: index.php (#featured, #why, #offer) and tips.php (#skincare, #makeup, #routine)
4. Images: images/*.jpg on home, products, about
5. Table + div: why-table (home), routine table (tips), div cards/grids
6. Date on Home: PHP date + live JS clock
7. Own CSS + JS per page: css/home.css + js/home.js, products, about, tips, contact
8. CSS animations: @keyframes fadeUp, floaty, pulse, shimmer, shake + hover transitions
9. CSS menus: horizontal navbar with dropdown (Products)
10. PHP + DB: products.php reads, contact.php writes (MySQL)
11. Live hosting: see above
