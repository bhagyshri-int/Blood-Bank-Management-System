# 🩸 Blood Bank Management System

## 📌 Overview

The Blood Bank Management System is a Database Management System (DBMS) project developed using MySQL, PHP, HTML, CSS, and Bootstrap. The system manages donors, patients, blood inventory, and employees while demonstrating advanced SQL and DBMS concepts through a practical real-world application.

The project provides an easy-to-use interface for performing database operations and generating reports related to blood bank management.

---

## 🎯 Objectives

- Manage donor information and blood donations.
- Maintain patient blood requests.
- Track blood stock availability.
- Manage employee records.
- Demonstrate advanced DBMS concepts.
- Provide efficient data storage and retrieval.

---

## 🛠 Technologies Used

- MySQL
- SQL
- PHP
- HTML5
- CSS3
- Bootstrap 5

---

## ✨ Features

### Donor Management
- Add donor details
- Store blood group information
- Track donation records

### Patient Management
- Register patient requests
- Manage blood requirements
- Update request status

### Blood Stock Management
- Add blood stock records
- Monitor available blood units
- Track issued blood bags

### Employee Management
- Add employee records
- Manage employee information

### Update Operations
- Update patient request status

### Delete Operations
- Delete donor records
- Delete patient records
- Delete blood stock records
- Delete employee records

---

## 🗄 Database Tables

The system consists of the following tables:

- Admin
- Donor
- Patient
- Employee
- Blood_Stock
- Donated_Blood

The tables are connected using Primary Keys and Foreign Keys to maintain data integrity and consistency.

---

## 📚 Advanced DBMS Concepts Implemented

### JOIN
Displays donor information along with donation details by combining data from multiple tables.

### Nested Query
Retrieves patient records based on conditions obtained from another query.

### Aggregate Function & GROUP BY
Displays total available blood units for each blood group.

Functions used:
- COUNT()
- GROUP BY

Purpose:
- Summarize blood stock information.
- Generate inventory reports.

### VIEW
A database view was created to combine donor and blood stock information into a single virtual table.

The view displays:
- Donor Name
- Blood Group
- Blood Bag Number
- Blood Type
- Blood Availability Status

Purpose:
- Simplifies data retrieval.
- Avoids writing complex JOIN queries repeatedly.

### FUNCTION
A user-defined function was created to calculate the total donations made by a donor.

Purpose:
- Returns total donated units.
- Helps generate donor reports.

### TRIGGER
A trigger automatically updates blood stock status when a patient request is marked as completed.

Purpose:
- Maintains data consistency.
- Automates stock management.

### STORED PROCEDURE
A stored procedure retrieves donors based on a selected blood group.

Purpose:
- Simplifies query execution.
- Improves code reusability.

### CURSOR & HANDLER
A cursor-based procedure calculates the total donated blood units.

Purpose:
- Iterates through donation records.
- Demonstrates advanced SQL processing.

### SET OPERATIONS

#### UNION
Combines donor names and patient names into a single result.

#### INTERSECT
Displays donors and patients having the same blood group.

#### MINUS
Displays donors whose blood groups are not requested by any patient.

---

## 🔄 Database Normalization

The database follows Third Normal Form (3NF).

### First Normal Form (1NF)
- Atomic values only
- No repeating groups

### Second Normal Form (2NF)
- All non-key attributes depend completely on the primary key

### Third Normal Form (3NF)
- Donor, Patient, Employee, Blood Stock, and Donation information are stored in separate tables to eliminate redundancy and improve consistency.

---

## 📷 Screenshots

### Dashboard
![Dashboard](screenshots/dashboard.png)

### JOIN Report
![Join Report](screenshots/join_report.png)

### Aggregate Report
![Aggregate Report](screenshots/aggregate_report.png)

### Advanced DBMS Features
![Advanced Report](screenshots/advanced_report.png)

---

## 🚀 How to Run the Project

### Requirements

- XAMPP
- MySQL
- Web Browser

### Steps

1. Start Apache and MySQL from XAMPP.
2. Import the database file:

   database/bloodbank.sql

3. Place the project folder inside:

   xampp/htdocs/

4. Open your browser and run:

   http://localhost/Blood-Bank-Management-System/menu.html

5. Use the dashboard to access all modules and reports.

---

## 🎓 DBMS Concepts Covered

- Database Design
- Primary Key
- Foreign Key
- CRUD Operations
- JOIN
- Nested Query
- Aggregate Functions
- GROUP BY
- VIEW
- FUNCTION
- TRIGGER
- STORED PROCEDURE
- CURSOR & HANDLER
- UNION
- INTERSECT
- MINUS
- Database Normalization (3NF)

---

## 👩‍💻 Author

**Bhagyashri Ahirrao**

Database Management System (DBMS) Project Developer

💻 GitHub: https://github.com/bhagyshri-int


---

## 📄 License

This project is developed for academic and educational purposes.