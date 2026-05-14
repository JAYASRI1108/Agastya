# Agastya Admin Database

Import `agastya_schema.sql` in phpMyAdmin or MySQL to create the admin backend database.

Database name: `agastya_admin`

Core tables:
- `admin_users`: admin login users and roles
- `blog_categories`: blog grouping
- `blog_posts`: blog content for `Blog.php`
- `customer_reviews`: customer review content with name and place for `Reviews.php`
- `media_files`: uploaded images, videos, and documents, including dynamic gallery photos
- `enquiries`: contact form or enquiry submissions
- `appointments`: booking and consultation records
- `site_settings`: editable website contact/general settings

Temporary login seed:
- Email: `admin@example.com`
- Password: `admin123`

The login page now checks the `admin_users` table, so update the email and password in the database whenever you want to change admin access.
