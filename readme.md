Installation and Setup

1. Database Configuration
Open the file models/CRUD.php and update the following constants with your local MySQL credentials:
DB_USER
DB_PASS
DB_HOST (if needed)

2. Initialization

Access the project's root URL in your web browser.

The application is configured for auto-initialization: on the first successful connection attempt, it will automatically create the required database (blog_db) and populate all tables using the included db.sql file.