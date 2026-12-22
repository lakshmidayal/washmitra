# WashMitra – PHP + MySQL version

## Run on XAMPP
1. Copy this folder to `C:\xampp\htdocs\washmitra`. Start **Apache** and **MySQL**.
2. Open http://localhost/phpmyadmin → **Import** → choose `database/washmitra.sql` → Go.
   (It creates the `washmitra` database, all tables and your current services, prices, PIN codes and policies.)
3. Open http://localhost/washmitra/ – the website.
4. Admin: http://localhost/washmitra/admin/ – login `admin` / `admin123`. **Change the password in Settings.**

On live hosting, create a MySQL database, import the SQL (remove the first 2 lines `CREATE DATABASE…` / `USE…` if your host needs it), and put the host's DB name/user/password in `includes/config.php`.

## What changed from the static site
- Services, prices, PIN codes, coupons, policies and business details now come from MySQL (`config.js.php` builds the settings the page uses). Edit them in **Admin**, no code editing.
- When the customer presses *Confirm Order*, the order is saved in the database (server re-checks and recalculates every price), then WhatsApp opens with the same details and the order reference.
- Admin: view/search orders, change status (new → confirmed → picked up → processing → ready → delivered), edit prices, PIN codes, coupons, WhatsApp number and other settings.

## Files
index.php · config.js.php · api/order.php · admin/index.php · includes/{config,db}.php · assets/{style.css,script.js} · database/washmitra.sql
