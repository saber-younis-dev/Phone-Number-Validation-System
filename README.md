# 📱 Phone Number Validation System

A Laravel-based single page application for managing and validating phone numbers from different African countries. The system categorizes phone numbers by country, validates them using regular expressions, and provides filtering capabilities with server-side pagination.

---

## 🌟 Features

- **Phone Number Validation:** Custom regex validation for 5 African countries (Cameroon, Ethiopia, Morocco, Mozambique, Uganda)
- **Country Detection:** Automatic country identification from phone number format `(XXX) XXXXXXXXX`
- **Advanced Filtering:** Filter by country and validation status (valid/invalid)
- **Server-side Pagination:** Efficient data handling with paginated results
- **Responsive Design:** Modern, mobile-friendly interface with gradient styling
- **Real-time Statistics:** Live count of total, valid, and invalid phone numbers
- **Clean Architecture:** Implements OOP principles with service layer pattern

---

## 🛠️ Tech Stack

- **Backend:** Laravel 10+ with Eloquent ORM
- **Database:** SQLite 3
- **Frontend:** Blade templates with modern CSS
- **Validation:** Custom regex patterns (no external libraries)
- **Architecture:** MVC with Service Layer pattern

---

## 📋 Requirements

- PHP 8.1 or higher
- Composer
- SQLite 3
- Laravel 10+

---

## 🚀 Installation

1. **Clone the Repository**
   ```bash
   git clone <repository-url>
   cd phone-number-validation
   ```
2. **Install Dependencies**
   ```bash
   composer install
   ```
3. **Environment Setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
4. **Configure Database**
   
   Update your `.env` file:
   ```
   DB_CONNECTION=sqlite
   DB_DATABASE=database/sample.db
   ```
   
   Create the SQLite database:
   ```bash
   touch database/sample.db
   ```
5. **Start the Application**
   ```bash
   php artisan serve
   ```
   Visit [http://localhost:8000](http://localhost:8000) to view the application.

---

## 📱 Supported Countries & Validation Rules

| Country    | Country Code | Regex Pattern                | Example           |
|------------|--------------|------------------------------|-------------------|
| Cameroon   | +237         | `^237\s?[2368]\d{7,8}$`      | (237) 21234567    |
| Ethiopia   | +251         | `^251\s?[1-59]\d{8}$`        | (251) 123456789   |
| Morocco    | +212         | `^212\s?[5-9]\d{8}$`         | (212) 520123456   |
| Mozambique | +258         | `^258\s?[28]\d{7,8}$`        | (258) 21123456    |
| Uganda     | +256         | `^256\s?\d{9}$`              | (256) 123456789   |

---

## 🎯 Usage

### Main Interface

- **View All Numbers:** The main page displays all phone numbers in a paginated table.
- **Filter by Country:** Use the dropdown to show numbers from specific countries.
- **Filter by Status:** Choose to show only valid, invalid, or all numbers.
- **Statistics:** Real-time counts are displayed at the top.

### API Endpoints

- `GET /` - Main dashboard with filtering and pagination

  Supports query parameters:
  - `country` - Filter by specific country
  - `state` - Filter by validation state (valid/invalid)
  - `page` - Pagination
