# 💬 NexTalk MVP

NexTalk is a high-fidelity, hybrid chat platform prototype combining the structured workspace mechanics of **Discord** with the intimate direct messaging workflow of **WhatsApp**. Built as a lightweight, performant, and premium PHP/MySQL application.

---

## ✨ Features

- 🔐 **Session-Based Authentication:** Dynamic login, registration, and session protection (bypassing hardcoded static logins).
- 📁 **Dynamic Sidebar Hydration:** Relational database queries dynamically load available workspaces (channels) and registered users (DMs) for communication.
- 🔄 **Real-Time Polling Engine:** Asynchronous client-server synchronization using JavaScript Fetch API polling every 2 seconds for message updates.
- 🎨 **Premium Aesthetic & UX:** Responsive layout driven by custom CSS variables, clean typography (Inter), and modern icons (FontAwesome) with custom styled chat bubbles.
- 🛡️ **Exposed Debug Mode:** Graceful PDO exception handling showing system error diagnostics in developer contexts.

---

## 🛠️ Tech Stack

- **Backend:** PHP (PDO API)
- **Database:** MySQL
- **Frontend:** Vanilla HTML5, CSS3 Custom Properties (Variables), JavaScript ES6 (Fetch API)
- **Icons:** FontAwesome v6.4.0
- **Typography:** Google Fonts (Inter)

---

## 📂 Project Structure

```text
NexTalk/
├── ajax/
│   ├── getUsers.php        # Serves sidebar channel & user data
│   ├── loadMessages.php    # Loads channel/DM message history
│   └── sendMessage.php     # Inserts new messages into the database
├── assets/
│   ├── css/
│   │   └── style.css       # Core layout, variables, & auth styles
│   └── js/
│       └── app.js          # App state management & AJAX rendering
├── includes/
│   ├── db.php              # Secure PDO Database Connection configuration
│   ├── footer.php          # Global script attachments & closure tags
│   └── header.php          # Global fonts, metadata, & stylesheet imports
├── home.php                # Main application workspace layout
├── login.php               # System login screen
├── logout.php              # Session destruction controller
├── register.php            # New account registration view
└── README.md               # Documentation guide
```

---

## 🚀 Quick Setup Guide

### 1. Requirements
Ensure you have **XAMPP** or a local stack running **Apache** and **MySQL**.

### 2. Database Schema
Create a database named `hybrid_chat` in MySQL. Run the following queries to initialize the structure:

```sql
CREATE DATABASE IF NOT EXISTS hybrid_chat;
USE hybrid_chat;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(255) NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS channels (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sender_id INT NOT NULL,
    receiver_id INT DEFAULT NULL,
    channel_id INT DEFAULT NULL,
    message TEXT NOT NULL,
    timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Seed default data
INSERT IGNORE INTO channels (id, name) VALUES (1, 'general'), (2, 'development');
INSERT IGNORE INTO users (id, username) VALUES (1, 'Alpha'), (2, 'Bravo');
```

### 3. Deploy
1. Move the `NexTalk` folder to your XAMPP htdocs directory: `C:\xampp\htdocs\NexTalk\`.
2. Start the Apache and MySQL services in the **XAMPP Control Panel**.
3. Open your browser and navigate to: `http://localhost/NexTalk/register.php`.
