# Product Management System (Homework 15 - AJAX with jQuery)

## Setup
1. Copy this folder to `htdocs/INS3064/product_app_week15`.
2. Start Apache and MySQL in XAMPP.
3. Use the existing `product_app` database, or import `sql/schema.sql` (the schema did not change).
4. Check `config/database.php`.
5. Open `http://localhost/INS3064/product_app_week15/public/index.php`.

Apache needs `mod_rewrite` and `AllowOverride All` (both are XAMPP defaults) for the `/api/...` URLs.
Internet access is needed for the jQuery and Bootstrap CDNs.

## AJAX features
Product list, add (modal with image upload), delete, live search (300 ms debounce),
category filter, pagination, loading spinner, notifications and Retry button.
All jQuery code is in `public/js/app.js`.

## API
| Endpoint | Method | Success |
|---|---|---|
| `/api/products?search=&category_id=&page=` | GET | 200, product array (10 per page) and `meta` |
| `/api/products` | POST | 201, new product |
| `/api/products/{id}` | DELETE (or POST with `_method=DELETE`) | 200 |
| `/api/categories` | GET | 200, category array |

Response format: `{"success": true, "data": ..., "message": "..."}` or
`{"success": false, "errors": {...}, "message": "..."}`.
Errors use 400 (validation), 401, 403 (CSRF), 404, 413 and 500.

## Without JavaScript
The list, filter, add, edit and delete fall back to normal pages and form submissions.

## Security
All Homework 14 protections are kept (see `SECURITY_CHECKLIST.md`). AJAX requests send the
CSRF token in the `X-CSRF-Token` header. The CSP additionally allows `https://code.jquery.com`.

## Demo Video
- Homework 15 demo: <YouTube_or_Drive_URL>
