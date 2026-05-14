USE agastya_admin;

SET FOREIGN_KEY_CHECKS = 0;

TRUNCATE TABLE password_resets;
TRUNCATE TABLE appointments;
TRUNCATE TABLE enquiries;
TRUNCATE TABLE media_files;
TRUNCATE TABLE customer_reviews;
TRUNCATE TABLE blog_posts;
TRUNCATE TABLE blog_categories;
TRUNCATE TABLE site_settings;

SET FOREIGN_KEY_CHECKS = 1;
