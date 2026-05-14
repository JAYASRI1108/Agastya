USE agastya_admin;

ALTER TABLE admin_users
  CHANGE password_hash password VARCHAR(120) NOT NULL;

UPDATE admin_users
SET password = 'admin123'
WHERE email = 'admin@example.com'
  AND password LIKE '$2y$%';
