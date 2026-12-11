# Restaurant Self-Order System (Laravel) - Step by Step Guide

Customer apni seat par QR scan karta hai -> menu se order -> usi screen se status, feedback, dobara order, aur jaate waqt payment. Staff ke liye alag admin panel.

---

## 0. Ye zip me kya hai (aur kya nahi)

Is zip me **sirf is project ki apni files** hain (models, controllers, views, routes, migrations).
Laravel ka `vendor/` folder isme nahi hai, kyunki wo **Composer se install hota hai** (Step 2).
Isliye pehle fresh Laravel banayenge, phir ye files uske upar copy karenge.

## 1. Zaroori software (ek baar)

| Cheez | Version | Kyun |
|---|---|---|
| PHP | 8.2 ya naya | Laravel chalane ke liye |
| Composer | 2.x | Laravel aur packages install karne ke liye (https://getcomposer.org) |
| SQLite ya MySQL | - | Database. SQLite sabse aasan (alag install nahi chahiye) |

Check karein:
```
php -v
composer -V
```
Node.js / npm **zaroori nahi** hai (hum Vite/CSS build use nahi kar rahe).

## 2. Fresh Laravel project banayein (Composer)

```
composer create-project laravel/laravel restaurant-order
cd restaurant-order
```
Ye `restaurant-order` naam ka folder banayega jisme poora Laravel hoga.

## 3. Is zip ki files copy karein

Zip extract karne par `app`, `config`, `database`, `resources`, `routes` folders milenge.
Inhe **restaurant-order** ke andar copy karke "Merge / Replace" karein.

| Zip ki file | Kahan jayegi | Kaam |
|---|---|---|
| `routes/web.php` | replace | Saare URLs (customer + admin) |
| `config/restaurant.php` | naya | Admin password, currency |
| `database/migrations/*` (5 files) | naye | Tables banate hain |
| `database/seeders/DatabaseSeeder.php` | replace | Sample menu + 5 tables |
| `app/Models/*` (5 files) | naye | Database se baat karne wale classes |
| `app/Http/Controllers/CustomerController.php` | naya | Customer ka saara logic |
| `app/Http/Controllers/Admin/AdminController.php` | naya | Admin ka saara logic |
| `app/Http/Middleware/AdminAuth.php` | naya | Admin pages ko password se lock karta hai |
| `resources/views/*` | naye | Saari screens (HTML) |

## 4. .env set karein

`.env` file kholein (Laravel ne banayi hai) aur ye line **sabse neeche** add karein:
```
ADMIN_PASSWORD=apna_mazboot_password
```
Database: Laravel 11+ me default **SQLite** hai, kuch badalna nahi.
Agar MySQL chahiye to `.env` me ye karein:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=restaurant_order
DB_USERNAME=root
DB_PASSWORD=
```
(MySQL me pehle `restaurant_order` naam ka database bana lein.)

## 5. Tables banayein + sample data

```
php artisan migrate --seed
```
- `migrate` = 5 naye tables banata hai (restaurant_tables, menu_items, orders, order_items, feedbacks) + Laravel ke default tables.
- `--seed` = 5 tables aur 8 sample menu items daal deta hai.
Agar SQLite file banane ka sawal aaye to `yes` kahein.

## 6. Server chalayein

```
php artisan serve
```
Browser me kholein: http://127.0.0.1:8000/admin (login password = jo `.env` me rakha)

**Mobile par test karne ke liye** (same WiFi):
```
php artisan serve --host=0.0.0.0 --port=8000
```
Phir PC ka local IP (jaise 192.168.1.5) le kar mobile me `http://192.168.1.5:8000/...` kholein.
Aur `.env` me `APP_URL=http://192.168.1.5:8000` set karein taaki QR me sahi link aaye.

## 7. Poora flow test karein (kab kya karna hai)

1. **Admin -> Tables & QR**: har table ka QR dikhega. Print karke table par chipkayein. (Naya table yahin se add hota hai.)
2. **Admin -> Menu**: items add/delete karein. Koi item khatam ho raha ho to **Available** button dabake **Khatam** kar dein - customer ko "Khatam ho gaya" dikhega aur wo order nahi kar payega.
3. **Customer**: QR scan -> menu (upar Table/Seat number dikhta hai) -> quantity daal kar **Order bhejein**.
4. **Admin -> Live Orders**: order table number ke saath aata hai (15 sec me auto refresh). Item ka status pending -> preparing -> served karein. Customer ko ye status apni screen par dikhta hai.
5. **Customer ko aur kuch chahiye / item khatam**: "Aur order karein" link se menu par wapas jaye, naya item chune - wo **usi table ke usi bill me add** hota hai.
6. **Feedback**: status page par neeche star + comment. Admin -> Feedback me dikhta hai.
7. **Payment**: status page par **Bill / Payment karein** -> bill dikhta hai -> Online ya Cash chune.
   - Cash: admin ke Live Orders me "Payment (cash)" tag aata hai, staff paise le kar **Paid mark karein** dabata hai.
   - Online: abhi demo hai (turant Paid ho jata hai). Asli payment ke liye Step 9.

## 8. Kaun si cheez kahan se aati hai (dusron ko samjhane ke liye)

```
Customer mobile
   |  QR scan  ->  /t/{token}                      (routes/web.php)
   v
CustomerController@menu                            (menu dikhata hai)
   |  MenuItem model  -> menu_items table          (items, price, available/khatam)
   |  RestaurantTable model -> restaurant_tables    (table number, token)
   v
resources/views/customer/menu.blade.php            (screen)
   |  Order bhejein  -> POST /t/{token}/order
   v
CustomerController@placeOrder                      (check: item khatam to nahi? phir save)
   |  Order model -> orders table                   (ek table ka ek bill)
   |  OrderItem model -> order_items table          (bill ke andar ke items)
   v
customer/status.blade.php   (status + feedback + payment button)
   |-- feedback  -> CustomerController@feedback -> Feedback model -> feedbacks table
   |-- payment   -> CustomerController@pay / processPayment -> orders.status = paid

Admin
   /admin/login -> AdminController@login (password config/restaurant.php se, .env ADMIN_PASSWORD)
   AdminAuth middleware -> sab admin pages ko lock karta hai
   Live Orders / Menu / Tables+QR / Feedback -> AdminController ke methods
```

**Table ki "seat number" kaise judta hai?**
QR ke link me table ka secret `token` hota hai (`/t/AbC123...`). Controller us token se table dhundhta hai, isliye har order apne aap us table number ke saath save hota hai. Customer ko number type nahi karna padta, aur token se koi aur table ka order nahi kar sakta.

**Order ka status flow:** order `open` -> (customer payment dabaye cash) `payment_requested` -> `paid`.
Paid hone ke baad us table ka agla order naya bill ban jata hai.

## 9. Asli online payment (Razorpay) lagana

1. `composer require razorpay/razorpay`
2. https://razorpay.com par account banayein, `.env` me `RAZORPAY_KEY` aur `RAZORPAY_SECRET` daalein.
3. `CustomerController@processPayment` me `online` wale hisse me demo wali line hatake:
   - Razorpay ka order banayein (amount = `$order->total * 100` paise me),
   - customer ko Razorpay checkout par bhejein,
   - payment successful hone par (webhook ya signature verify ke baad) hi `status = paid` karein.
Ye step zaroori hai, kyunki bina verify kiye "paid" mark karna safe nahi.

## 10. Production (live) par chalane ke liye

- `.env`: `APP_ENV=production`, `APP_DEBUG=false`, mazboot `ADMIN_PASSWORD`, sahi `APP_URL` (https wala domain).
- `php artisan config:cache` aur `php artisan route:cache`

- Web root `public/` folder ko banayein. HTTPS zaroor lagayein (QR + payment ke liye).
- Offline QR chahiye to: `composer require simplesoftwareio/simple-qrcode` aur `admin/tables.blade.php` me QR image wali line badal dein.

## 11. Aage kya badha sakte hain

- Admin ke liye proper login (Laravel Breeze: `composer require laravel/breeze --dev`, `php artisan breeze:install`)
- Naye order par sound/notification (Laravel Reverb / Pusher), abhi 15 sec auto-refresh hai
- Table 'seat' ke andar alag seats (A1, A2) - bas Tables me alag number se add karein
- Kitchen screen alag, daily sales report

## Common problems

| Problem | Hal |
|---|---|
| `Could not find driver` | PHP me `pdo_sqlite` ya `pdo_mysql` extension on karein (php.ini) |
| 419 Page Expired | Form me `@csrf` hona chahiye, ya session/cookie clear karein |
| QR image nahi dikhti | Internet chahiye (free QR service), ya simple-qrcode package use karein |
| Mobile par site nahi khulti | `--host=0.0.0.0` se serve karein, firewall check karein |
| Admin login ke baad wapas login aata hai | `php artisan migrate` chalayein (sessions table chahiye) |
