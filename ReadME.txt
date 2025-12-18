PHP CRUD Application with Data Visualization

Project Overview
This project is a simple PHP CRUD (Create, Read, Update, Delete) application built using PHP, MySQL, Bootstrap, and Chart.js. The application allows users to manage products and visualize category-wise product distribution using a dynamic horizontal bar chart.

Features:
1.Add new products
2.View product list
3.Edit existing products
4.Delete products
5.Category-wise product visualization
6.Responsive user interface using Bootstrap
7.Database interaction using PDO
8.Server-side input validation

Tech Stack:
1.Backend: PHP (PDO)
2.Database: MySQL
3.Frontend: HTML, CSS, Bootstrap 5
4.Visualization: Chart.js
5.Server: Apache (XAMPP)

Project Structure:
1.php_crud
2.config
3.db.php
4.index.php
5.add.php
6.edit.php
7.delete.php
8.README.txt

Setup Instructions

Step 1: Install XAMPP
Download and install XAMPP from the Apache Friends website. Start Apache and MySQL from the XAMPP Control Panel.

Step 2: Create Database
Open phpMyAdmin and create a new database named php_crud.

Step 3: Create Table
Run the following SQL query in phpMyAdmin:

CREATE TABLE products (
id INT AUTO_INCREMENT PRIMARY KEY,
name VARCHAR(100) NOT NULL,
price DECIMAL(10,2) NOT NULL,
category VARCHAR(50) NOT NULL
);

Step 4: Configure Database Connection
Open the file config/db.php and update the database name if required:

$dbname = "php_crud";

Step 5: Place Project Files
Copy the project folder into the XAMPP htdocs directory.

Example path:
C:\xampp\htdocs\php_crud

Step 6: Run the Application
Open a browser and navigate to:
http://localhost/php_crud/index.php

Data Visualization
The application includes a horizontal bar chart that shows the number of products per category. The chart is generated dynamically using data fetched from the database and updates automatically whenever products are added, edited, or deleted after page reload.

Validation and Error Handling

Server-side validation is implemented for all input fields

PDO exception handling is used for database operations

Confirmation prompt is shown before deleting a product

Notes

Product IDs are auto-incremented and not reused after deletion

Products are displayed in ascending order based on their ID

The chart reflects the current state of the database

Conclusion
This project demonstrates a clean implementation of CRUD functionality using PHP and MySQL, enhanced with Bootstrap for UI design and Chart.js for data visualization.