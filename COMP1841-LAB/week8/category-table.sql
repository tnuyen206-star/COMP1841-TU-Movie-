-- Week 8, slides 20-22: one category for each joke.
CREATE TABLE category (
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    categoryName VARCHAR(255)
) DEFAULT CHARACTER SET utf8mb4 ENGINE=InnoDB;

-- Data for the category lookup table.
INSERT INTO category (categoryName) VALUES
    ('🍕 Food & Cooking'),
    ('🏫 School Life'),
    ('🏠 Family Time'),
    ('🐱 Cute Pets'),
    ('🎮 Gaming Fun');

-- Add the relationship to the existing joke table.
ALTER TABLE joke
    ADD COLUMN categoryid INT NULL,
    ADD INDEX (categoryid);

-- Existing jokes must have a category before the column becomes required.
UPDATE joke
SET categoryid = (SELECT id FROM category WHERE categoryName = '🍕 Food & Cooking' LIMIT 1)
WHERE categoryid IS NULL;

ALTER TABLE joke
    MODIFY categoryid INT NOT NULL,
    ADD CONSTRAINT joke_category_fk
        FOREIGN KEY (categoryid) REFERENCES category(id);

-- The foreign key has no ON DELETE action: a category with attached jokes cannot be deleted.
