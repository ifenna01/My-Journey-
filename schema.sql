-- Database for the English-to-Yorùbá numerical and monetary translation system.
-- Import this file in phpMyAdmin (Import tab) or with the mysql command line.
CREATE DATABASE IF NOT EXISTS yoruba_translator CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE yoruba_translator;

DROP TABLE IF EXISTS translations;
DROP TABLE IF EXISTS rules;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  full_name VARCHAR(100) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('student','lecturer','admin') NOT NULL DEFAULT 'student',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE translations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  type ENUM('number','money') NOT NULL,
  input_value VARCHAR(40) NOT NULL,
  output_text VARCHAR(500) NOT NULL,
  rules_used VARCHAR(100) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_translations_user FOREIGN KEY (user_id) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE rules (
  id INT AUTO_INCREMENT PRIMARY KEY,
  rule_code VARCHAR(10) NOT NULL UNIQUE,
  title VARCHAR(100) NOT NULL,
  description TEXT NOT NULL,
  english_example VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

INSERT INTO rules (rule_code, title, description, english_example) VALUES
  ('R01', 'Numbers 1 to 10', 'Each number from one to ten has its own word. The system looks it up in the word list.', '7 = seven'),
  ('R02', 'Numbers 11 to 14', 'Ten plus one to four. The word for ten is shortened and joined to the unit, so 12 reads as two more than ten.', '12 = 10 + 2'),
  ('R03', 'Numbers 15 to 19', 'Five to one is taken away from twenty. The joining word dín marks the subtraction.', '17 = 20 - 3'),
  ('R04', 'Twenty and thirty', 'Basic words that are not built from smaller ones. They are stored as they are.', '30 = thirty'),
  ('R05', 'Multiples of twenty, 40 to 180', 'Twenty multiplied by 2 to 9. Words such as ogójì (40) and ọgọ́ta (60) are stored in the word list.', '60 = 20 x 3'),
  ('R06', 'Odd tens, 50 to 190', 'Ten less than the next multiple of twenty, shown by the prefix àádọ́-. Fifty is sixty minus ten.', '50 = 60 - 10'),
  ('R07', 'Two hundred', 'A basic word, igba, used as the top anchor of the supported range.', '200 = two hundred'),
  ('R08', 'One to four above a ten', 'The unit is added to the ten below the number, joined by lé.', '43 = 3 + 40'),
  ('R09', 'Five to nine above a ten', 'The number is counted back from the next ten, joined by dín. A unit of 7 means 3 less than the next ten.', '47 = 50 - 3'),
  ('R10', 'Joining with ní', 'In a joined name, ní turns into l and fuses with the word after it, for example lógún (in twenty) and láàdọ́ta (in fifty).', '24 = 4 + 20'),
  ('R11', 'Numbers 191 to 199', 'The same pattern as R08 and R09, counted up from 190 or back from 200, where the joined form is lúgba.', '198 = 200 - 2'),
  ('R12', 'Unit stems in joined names', 'Inside a joined name the unit takes its m- form, such as mọ́kàn, méjì and mẹ́ta.', '22 = 2 + 20'),
  ('R13', 'Naira amounts', 'The word náírà comes first, followed by the number in the form used after a noun.', 'Naira 5'),
  ('R14', 'One naira', 'The number one is written as kan after the noun.', 'Naira 1'),
  ('R15', 'Input checks', 'Only whole numbers from 1 to 200 are accepted. A leading naira sign and commas in groups of three are allowed. Decimals, negatives and letters are rejected and not saved.', '1,000 is out of range');
