USE agastya_admin;

ALTER TABLE customer_reviews
  ADD COLUMN customer_name VARCHAR(140) NOT NULL DEFAULT 'Verified Customer' AFTER id,
  ADD COLUMN customer_place VARCHAR(140) NOT NULL DEFAULT '' AFTER customer_name;
