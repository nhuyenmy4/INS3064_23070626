# Contact Manager — OOP & MVC (Homework 11)

## Architecture
- `public/index.php`: Front controller with `spl_autoload_register()` and route dispatch.
- `app/core/Database.php`: Singleton PDO database connection.
- `app/core/Router.php`: Maps URL routes and HTTP methods to controller actions.
- `app/models/Model.php`: Abstract base model injecting `protected $db`.
- `app/models/ContactModel.php`: All SQL queries using prepared statements.
- `app/controllers/ContactController.php`: Handles CRUD logic, validation, and flash messages.
- `app/views/`: Shared `layout.php` and `contacts/` templates.

## How to Run
1. Start Apache and MySQL in XAMPP.
2. Ensure the `contact_manager` database exists (from Homework 10 `setup.sql`).
3. Open `http://localhost/INS3064/contact_manager/public/index.php`.

## Demo Video
- Homework 11 demo: <YouTube_or_Drive_URL>