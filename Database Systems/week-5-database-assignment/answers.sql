/*
Question 1
Task: Write an SQL query to drop an index named IdxPhone from the customers table.
*/
USE sales;
DROP INDEX IdxPhone ON customers;

/*
Question 2
Task: Write an SQL query to create a user named bob with the password _'$Su3r3!'_, restricted to the localhost hostname.
*/
CREATE USER 'bob'@'localhost' IDENTIFIED BY '_\'$Su3r3!\'_';

/*
Question 3
Task: Write an SQL query to grant the INSERT privilege to the user bob on the salesDB database.
*/
GRANT INSERT ON salesDB.* TO 'bob'@'localhost';

/*
Question 4
Task: Write an SQL query to change the password for the user bob to _'P$55!23'_.
*/
ALTER USER 'bob'@'localhost' IDENTIFIED BY '_\'P$55!23\'_';
