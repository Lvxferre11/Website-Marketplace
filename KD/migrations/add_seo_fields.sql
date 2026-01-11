ALTER TABLE blog_posts
ADD COLUMN meta_title VARCHAR(255),
ADD COLUMN meta_description TEXT,
ADD COLUMN meta_keywords VARCHAR(255);

ALTER TABLE static_pages
ADD COLUMN meta_title VARCHAR(255),
ADD COLUMN meta_description TEXT,
ADD COLUMN meta_keywords VARCHAR(255);
