# Security Checklist - Product Management System (Homework 14, updated for Homework 15)

## 1. CSRF Protection
- [x] Token generated per session: `Csrf::token()`, `bin2hex(random_bytes(32))`, renewed at login
- [x] Token embedded in all forms: login, register, logout, product create/edit/delete, category create/edit/delete, profile, change password
- [x] Token validated on all POST requests: `Router::dispatch()` -> `Auth::verifyCsrf()` -> `hash_equals()`; missing or wrong token gives 403
- [x] AJAX POST/DELETE send the token in the `X-CSRF-Token` header
- [x] Logout is POST only (the old `GET /logout` route was removed)

## 2. XSS Prevention
- [x] Dynamic output escaped with `htmlspecialchars($value, ENT_QUOTES, 'UTF-8')`
- [x] Unescaped `<?= ?>` tags are only fixed strings (`selected`, `active`, `disabled`) and `Csrf::field()`, which escapes internally
- [x] Flash message type restricted to an allowlist
- [x] No inline JavaScript (`onsubmit` moved to `public/js/app.js`)
- [x] AJAX data is inserted with jQuery `.text()` / `.attr()`, never as HTML
- [x] Files audited: layout.php, auth/login.php, auth/register.php, categories/index.php, categories/create.php, categories/edit.php, products/index.php, products/create.php, products/edit.php, products/_product_row.php, user/profile.php, user/change-password.php, Router.php (404), Security.php (error page)

## 3. SQL Injection Prevention
- [x] All queries use prepared statements with bound parameters
- [x] PDO emulate prepares disabled (`app/core/Database.php`)
- [x] Queries verified:
  - UserModel: create, findById, findByUsernameOrEmail, usernameExists, emailExists, updateEmail, updatePassword, saveRememberToken, findByRememberToken
  - ProductModel: countFiltered, getPaginated, findById, create, update, delete
  - CategoryModel: getAll, findById, create, update, delete
- Note: `ProductModel::buildWhere()` joins fixed SQL fragments only; user values are always bound

## 4. Security Headers (`Security::sendHeaders()`, called in `public/index.php`)
- [x] X-Content-Type-Options: nosniff
- [x] X-Frame-Options: DENY
- [x] X-XSS-Protection: 1; mode=block (required by the assignment; modern browsers ignore it)
- [x] Referrer-Policy: strict-origin-when-cross-origin
- [x] Content-Security-Policy, as specified plus `img-src 'self' data:` for Bootstrap's built-in SVG icons and `https://code.jquery.com` in `script-src` for jQuery

## 5. Rate Limiting (`app/core/RateLimiter.php`)
- [x] Max 5 failed login attempts per IP per 15 minutes, stored in `storage/ratelimit/`
- [x] Lockout message with remaining minutes
- [x] Counter resets on successful login
- [x] File lock so parallel requests cannot bypass the limit

## 6. File Upload Security (`app/core/ImageUploader.php`)
- [x] Extension allowlist: jpg, jpeg, png, gif
- [x] MIME type validation with `finfo_file()`
- [x] Image verification with `getimagesize()`
- [x] Maximum size 2 MB
- [x] Random file names: `bin2hex(random_bytes(16))`
- [x] Upload directory protected by `public/uploads/.htaccess`
- [x] `basename()` used before deleting a file

## 7. Authentication Security
- [x] `password_hash()` with `PASSWORD_DEFAULT`
- [x] `session_regenerate_id(true)` on login
- [x] Session timeout: 30 minutes idle, 8 hours maximum
- [x] Remember-me tokens stored as SHA-256 hashes, compared with `hash_equals()`, revoked on logout and password change
- [x] Session cookie: HttpOnly, SameSite=Lax, Secure on HTTPS, strict mode

## 8. Additional Measures
- [x] Generic error pages; details go to `storage/logs/`
- [x] Database credentials in `config/database.php`
- [x] `display_errors` off unless `debug` is true in `config/app.php`
- [x] `app/`, `config/`, `sql/`, `storage/` blocked from the web with `.htaccess`
- [x] Login required on all product, category and profile pages (category pages were unprotected before)
- [x] API endpoints require login (401 JSON)
- [x] Array and over-length input handled without server errors

## Known limitations
- `.htaccess` rules need Apache with `AllowOverride All` (XAMPP default).
- A successful login resets the IP's counter, as the assignment requires, so someone with a valid account could use it to reset the limit.
- A remember-me token has no server-side expiry; it lasts until logout or password change.
