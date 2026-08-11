# Hospital Management System (HMS) - MediHub

A comprehensive, responsive, and modular Hospital Management System built with PHP and MySQL. It features a modern UI with glassmorphism design principles, secure session handling, and dedicated portals for Patients, Doctors, and Administrators.

## 🚀 Key Features

### 1. Administrator Dashboard (`/admin`)
- **Dashboard Metrics:** Overview of total users, doctors, and appointments.
- **Doctor Management:** Add, edit, or remove doctors and assign their specializations.
- **Patient & User Tracking:** View all registered users and their details.
- **System Logs:** Track user login times, IPs, and session statuses for security.
- **Specialization Management:** Add or remove medical specializations.

### 2. Doctor Portal (`/doctor`)
- **Appointment Management:** View and manage patient appointments in real-time.
- **Patient History:** Add and maintain detailed medical history (Blood Pressure, Weight, Sugar, Temperature, Prescriptions).
- **Profile Management:** Update doctor profile and avatar.

### 3. Patient Portal (`/patient`)
- **Appointment Booking:** Securely book appointments with doctors based on specialization.
- **History Tracking:** View confirmed, pending, and past medical appointments.
- **Medical Records:** Access personal medical history added by doctors.
- **Profile Management:** Update patient details, address, and profile picture.

---

## 🛠 System Requirements
- **Local Server Environment:** XAMPP, WAMP, or MAMP
- **PHP Version:** PHP 7.4 or PHP 8.x
- **Database:** MySQL or MariaDB
- **Browser:** Any modern web browser (Chrome, Firefox, Safari, Edge)

---

## 📂 Folder Structure
- `/admin` - Secure administrator panel and logic
- `/doctor` - Doctor dashboard and appointment management
- `/patient` - Patient portal and booking system
- `/includes` - Core system configurations and database connection logic
- `/assets` - Modern images and UI branding assets
- `/assets_old` - Legacy UI components (preserved for fallback)
- `/css` & `/js` - Stylesheets (including glassmorphism design) and scripts
- `/uploads` - Directory for storing uploaded profile pictures (Doctors/Users)
- `database.sql` - Complete database schema with pre-loaded testing data
- `index.php` - Landing page
- `login.php` - Unified patient authentication gateway

---

## ⚙️ Deployment & Setup Instructions

Follow these steps to deploy the application to a live server or local environment:

### Step 1: Database Setup
1. Open your database manager (e.g., phpMyAdmin).
2. Create a new, empty database (e.g., `hospital`).
3. Select the new database and click **Import**.
4. Upload and import the `database.sql` file located in the root of the `HMS` folder.

### Step 2: Configuration Update
You need to update the database connection strings to match your live server (or local XAMPP) credentials. Open and update the following **4 files**:
- `includes/config.php`
- `admin/include/config.php`
- `doctor/include/config.php`
- `patient/include/config.php`

In each file, modify the database constants to match your server:
```php
define('DB_SERVER', 'localhost'); // Usually 'localhost', change if using an external DB server
define('DB_USER',   'your_db_username'); // e.g., 'root'
define('DB_PASS',   'your_db_password'); // e.g., '' for local XAMPP
define('DB_NAME',   'hospital'); // The name of the database you created in Step 1
```

### Step 3: File Permissions (Live Server Only)
If deploying to a live Linux server, ensure that the `/uploads` directory has proper read/write permissions so that users and administrators can successfully upload profile pictures:
```bash
chmod 755 uploads/
chmod 775 uploads/profile_pics/
```

---

## 🔐 Default Login Credentials

Use the following pre-configured credentials to access the system:

### 👑 System Administrator
- **Login URL:** `/admin/index.php`
- **Email:** princeasodariya13@gmail.com
- **Password:** 123456@

### 👨‍⚕️ Doctors & Patients
- To test the Doctor and Patient portals, it is highly recommended to **register a new patient account** from the login screen and **add a new doctor** from the Admin panel to set your own passwords and test the flow end-to-end.

---

## 🛡 Security Notes for Production
- **HTTPS/SSL:** Ensure your live server forces HTTPS to protect session tokens and medical data.
- **Session Security:** Ensure `session.cookie_httponly` is enabled in your `php.ini`.
