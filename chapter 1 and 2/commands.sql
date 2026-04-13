CREATE DATABASE blogdb;

CREATE TABLE User_table (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_name VARCHAR(100),
  email VARCHAR(100)
);

INSERT INTO User_table (user_name, email)
VALUES ('Alice', 'alice@test.com'), ('Bob', 'bob@test.com');

