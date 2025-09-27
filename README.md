# Simple Task Manager
#### Overview
This is a simple task manager application where users can:
- Register, log in, and log out
- Add, edit, delete, and mark tasks as complete/incomplete
- Each task belongs to a specific user

## Requirements

1. PHP 7+ (with PDO support for MySQL)
2. MySQL database
3. XAMPP (or any other local server)

## Setup

1. Clone this repository.
2. Import the `task_manager.sql` file into your MySQL database.
3. Configure the database credentials in `config/db.php`.
4. Start the Apache and MySQL services in XAMPP.
5. Access the app at `http://localhost/task_manager/`.

## Features

- User Authentication with Password Hashing
- Task Management System
- Basic Security Features (Input Validation, XSS Prevention)
- Clean Code Structure 
- Bonus: AJAX for Task Updates
- Basic UI using TailwindCSS

## License

This project is open source.

### Database 

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,   -- Unique user ID
    username VARCHAR(100) NOT NULL UNIQUE, -- User's username, must be unique
    password VARCHAR(255) NOT NULL,         -- Hashed password
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP -- Date of account creation
);


CREATE TABLE tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,   -- Unique task ID
    user_id INT NOT NULL,                 -- Foreign key to the 'users' table (to link task to user)
    title VARCHAR(255) NOT NULL,          -- Title of the task
    description TEXT,                     -- Description of the task (optional)
    status ENUM('pending', 'completed') DEFAULT 'pending', -- Status of the task
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, -- Timestamp of task creation
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE  -- Foreign key constraint
);
