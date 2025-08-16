# HelpHub – Donation Management Platform for Charitable Associations

## 📌 Description
HelpHub is a dynamic web application connecting charitable associations and donors to fund humanitarian projects.  
Associations can register, create projects with fundraising goals, and track contributions in real time.  
Donors can explore active projects, search by keywords, and make partial or multiple donations.  

Built with **HTML, CSS, JavaScript, Bootstrap, PHP, and MySQL**.

---

## ⚙️ Requirements
- [XAMPP](https://www.apachefriends.org/) or any local server with **PHP** and **MySQL**
- Web browser (Google Chrome, Mozilla Firefox, etc.)

---

## 📂 Installation & Setup

### 1️⃣ Clone or Download the Project
Download as ZIP or clone via Git:

### 2️⃣ Move to XAMPP htdocs

Place the project folder into:
C:\xampp\htdocs\

### 3️⃣ Start Apache & MySQL

Open XAMPP Control Panel

Click Start next to Apache and MySQL

### 4️⃣ Import the Database
Open phpMyAdmin

Click New → Create a database named: helphub
Click Import

Select the file : database/helphub.sql

### 5️⃣ Configure Database Connection

Edit config.php (or the equivalent file in your project) if needed:
$host = "localhost";
$user = "root"; // default XAMPP user
$pass = "";     // default XAMPP password is empty
$dbname = "helphub";

### ▶️ Running the Website

Open your browser and go to: http://localhost/helphub/page1.html


# 📷 Features

Association registration & project creation

Donor registration & donations to projects

Real-time donation tracking (total & remaining)

Keyword-based project search

Responsive & professional UI

# 🛠 Tech Stack

Frontend: HTML, CSS, JavaScript, Bootstrap

Backend: PHP

Database: MySQL (phpMyAdmin)

Server: XAMPP (Apache & MySQL)

