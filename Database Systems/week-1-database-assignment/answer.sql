-- =====================================================================
-- Week 1 Assignment: MySQL Database Creation and Management
-- Topic: Library Management System
-- Name: Jerusalem Fetene Mekonnin
-- ID: PLP-AIS-2602-7821
-- File: answer.sql
-- =====================================================================

-- 1. Create the database
CREATE DATABASE IF NOT EXISTS library_management;

-- 2. Select the database for use
USE library_management;

-- =====================================================================
-- 3. Create Tables
-- =====================================================================

-- Table 1: Authors
CREATE TABLE IF NOT EXISTS authors (
    author_id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    birth_year INT
);

-- Table 2: Books
CREATE TABLE IF NOT EXISTS books (
    book_id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    isbn VARCHAR(20) UNIQUE NOT NULL,
    published_year INT,
    author_id INT,
    FOREIGN KEY (author_id) REFERENCES authors(author_id) 
        ON DELETE SET NULL 
        ON UPDATE CASCADE
);

-- Table 3: Members
CREATE TABLE IF NOT EXISTS members (
    member_id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    join_date DATE NOT NULL
);

-- Table 4: Borrowings (Tracking which member borrowed which book)
CREATE TABLE IF NOT EXISTS borrowings (
    borrow_id INT AUTO_INCREMENT PRIMARY KEY,
    book_id INT,
    member_id INT,
    borrow_date DATE NOT NULL,
    return_date DATE,
    FOREIGN KEY (book_id) REFERENCES books(book_id) 
        ON DELETE CASCADE 
        ON UPDATE CASCADE,
    FOREIGN KEY (member_id) REFERENCES members(member_id) 
        ON DELETE CASCADE 
        ON UPDATE CASCADE
);

-- =====================================================================
-- 4. Insert Sample Data
-- =====================================================================

-- Insert Authors
INSERT INTO authors (first_name, last_name, birth_year) VALUES
('George', 'Orwell', 1903),
('Jane', 'Austen', 1775),
('J.K.', 'Rowling', 1965);

-- Insert Books
INSERT INTO books (title, isbn, published_year, author_id) VALUES
('1984', '9780451524935', 1949, 1),
('Pride and Prejudice', '9780141439518', 1813, 2),
('Harry Potter and the Sorcerer\'s Stone', '9780590353427', 1997, 3);

-- Insert Members
INSERT INTO members (first_name, last_name, email, join_date) VALUES
('Alice', 'Smith', 'alice.smith@email.com', '2026-01-10'),
('Bob', 'Johnson', 'bob.johnson@email.com', '2026-02-15');

-- Insert Borrowings
INSERT INTO borrowings (book_id, member_id, borrow_date, return_date) VALUES
(1, 1, '2026-03-01', '2026-03-10'),
(2, 2, '2026-03-05', NULL);

-- =====================================================================
-- 5. Sample Queries to Test and Manage the Database
-- =====================================================================

-- View all books with their respective authors
SELECT b.title, b.published_year, CONCAT(a.first_name, ' ', a.last_name) AS author_name
FROM books b
JOIN authors a ON b.author_id = a.author_id;

-- View currently active borrowings (books not yet returned)
SELECT m.first_name, m.last_name, bk.title, br.borrow_date
FROM borrowings br
JOIN members m ON br.member_id = m.member_id
JOIN books bk ON br.book_id = bk.book_id
WHERE br.return_date IS NULL;