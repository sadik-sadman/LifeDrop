# LifeDrop - Blood Donation Platform

This project is a modern blood donation platform frontend.

## 📂 Project Structure (d:\Check)

The code is located in your `d:\Check` directory. Here is what each file does:

### 🎨 Themes & Designs
- **`index.html`**: The main landing page where you select a theme.
- **`vitality.html`**: The "Vitality" theme prototype (Red/White, Heartbeat).
- **`flow.html`**: The "Flow" theme prototype (Soft Gradients, Blob designs). **(Selected Theme)**
- **`trust.html`**: The "Trust" theme prototype (Professional/Medical).

### 🔐 Authentication Pages (Flow Theme)
- **`register.html`**: User registration page with "Flow" design.
- **`login.html`**: User login page with "Flow" design.

### 💻 Backend Code (PHP)
- **`includes/db.php`**: Database connection settings for MS SQL Server.
- **`register.php`**: The functional PHP version of the registration page.
- **`login.php`**: The functional PHP version of the login page.
- **`index.php`**: The PHP router for themes.

### 💅 Styles & Assets
- **`assets/css/style.css`**: Global base styles.
- **`assets/css/flow.css`**: The main stylesheet for the app (Registration/Login/Flow Theme).
- **`assets/css/vitality.css`**: Styles for the Vitality concept.
- **`assets/css/trust.css`**: Styles for the Trust concept.

## 🚀 How to Run

### Option 1: View Design (No Code Required)
Simply double-click `index.html`, `register.html`, or `login.html` to open them in your browser.

### Option 2: Run with PHP (For Backend Logic)
If you have PHP installed, open a terminal in this directory and run:
```bash
php -S localhost:8000
```
Then visit `http://localhost:8000` in your browser.

## 💾 Saving
Your files are automatically saved in `d:\Check`. You can zip this entire folder to back it up.
