# MySebenarnya — BCS3153 Software Evolution & Maintenance (Group 2)

Public Fact-Checking & Inquiry Management System built with **Laravel 12**, **PHP `>= 8.2`**, **MySQL (XAMPP)**, **Blade UI**, **DomPDF**, and **Laravel Excel**.

## Quick Local Setup

1. Clone the repository and enter the project folder:
   ```powershell
   git clone https://github.com/ImanMaleeq/Repository-SEM-for-Group-2.git
   cd Repository-SEM-for-Group-2
   ```
2. Install PHP dependencies:
   ```powershell
   composer install
   ```
3. Configure environment:
   ```powershell
   copy .env.example .env
   php artisan key:generate
   ```
   Ensure XAMPP **MySQL** is running and create an empty database named `mysebenarnya_db` in phpMyAdmin (`http://localhost/phpmyadmin`).
4. Run migrations, seed demo accounts, and link storage:
   ```powershell
   php artisan migrate:fresh --seed
   php artisan storage:link
   ```
5. Start the local Laravel server:
   ```powershell
   php artisan serve
   ```
   Open **http://127.0.0.1:8000** in your browser.

> **Note:** This project requires **PHP `>= 8.2`**. If `C:\xampp\php\php.exe` is PHP 8.1, use a PHP 8.2+ installation (e.g., Herd / Herd Lite / updated XAMPP).

## Demo Login Accounts

All demo accounts use password **`password123`**:

| Role (Select on Login) | Email | Password | Profile |
|---|---|---|---|
| **MCMC Staff** (`mcmc`) | `mcmc@mysebenarnya.my` | `password123` | Ahmad MCMC (`M1`) |
| **Agency** (`agency`) | `pdrm@mysebenarnya.my` | `password123` | Insp. Farid PDRM (`A1`) |
| **Agency** (`agency`) | `jkm@mysebenarnya.my` | `password123` | Siti JKM (`A2`) |
| **Public User** (`publicuser`) | `public@mysebenarnya.my` | `password123` | Ali Public (`P1`) |

## Module Delegation

| Module | Name | Main Controller(s) |
|---|---|---|
| **Module 1** | Manage User & Authentication | `LoginController.php`, `UserProfileController.php` |
| **Module 2** | Inquiry Form Submission | `InquiryController.php` |
| **Module 3** | Inquiry Assignment | `InquiryAssignmentController.php` |
| **Module 4** | Inquiry Progress Tracking | `TrackingProgressController.php` |

## Git Branching Workflow

- `main` — Production / baseline releases (e.g., `v1.0.0-baseline` → `v1.1.0`)
- `develop` — Shared integration branch
- `feat/mX-...` / `fix/mX-...` — Individual member feature/fix branches merged into `develop` via Pull Request with Group Leader review & approval.
