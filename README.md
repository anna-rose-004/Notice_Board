#  Notice Board

A simple, and dynamic **web-based Notice Board System** built using **PHP** and **MySQL**.  
This project allows administrators to efficiently post, update, and manage notices online, while users can easily view the latest updates from anywhere.

---

##  Features

###  Admin Panel
- Secure admin login and logout system.
- Add, edit, or delete notices easily.
- Manage all notices in one place.
- Prevents unauthorized access.

###  User Side
- View all published notices instantly.
- User-friendly and responsive interface.

###  Technical Features
- PHP-based backend with structured includes (`db.php`, `header.php`, etc.).
- MySQL database for storing notices and admin data.
  
---

##  Tech Stack

| Category | Technology |
|-----------|-------------|
| Frontend | HTML5, CSS3 |
| Backend | PHP |
| Database | MySQL |
| Server | Apache (via XAMPP) |

---

##  Project Structure
```
Notice_Board/
│
├── includes/
│ ├── db.php # Database connection file
│ └── header.php # Common navigation bar
│
├── login.php # Admin login page
├── logout.php # Admin logout page
├── manage_notices.php # Admin notice management
├── index.php # Homepage showing latest notices
├── notices.php # Page listing all notices
├── view_notice.php 
├── add_notice.php # Form to create a new notice
├── edit_notice.php #To edit notice
├── delete_notice #to delete notice
```
