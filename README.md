# Location Management System - CodeIgniter 4

A complete **Location Management System** built with CodeIgniter 4, featuring hierarchical location data management (Country → State → City) with Excel bulk import and dynamic CRUD operations.

## 📋 Features

### 1. Excel Import (Bulk Upload)
- Import hierarchical location data from Excel files
- Supports `.xlsx` and `.xls` formats
- Validates required columns, duplicates, and numeric population
- Updates existing records if found by name/code
- Uses database transactions for data integrity
- Shows import summary (Inserted / Updated / Skipped)
- Download sample Excel file for reference

### 2. CRUD Operations with Dynamic Relations
- Single Add/Edit form for City with dependent Country → State dropdowns (AJAX)
- Fields: City Name, Population, Active (checkbox)
- Add / Edit / Delete city using AJAX with Toastr messages
- Display data in DataTable: Country, State, City, Population, Status, Actions
- SweetAlert2 confirmation before delete

### 3. Dynamic Filtering & Search
- Filter cities dynamically by Country and State
- Server-side search and pagination with DataTables
- Real-time filtering without page reload
- Clear filters functionality

### 4. Validation & Error Handling
- CI4 validation rules applied
- Duplicate name checking
- Proper handling of inactive records
- Comprehensive error messages

## 🛠️ Technical Stack

- **Backend:** CodeIgniter 4 + MySQL
- **Frontend:** Bootstrap 5 + jQuery
- **Excel Handling:** PhpSpreadsheet
- **UI Enhancements:** 
  - DataTables (Server-side processing)
  - Toastr (Notifications)
  - SweetAlert2 (Confirmations)

## 📦 Installation & Setup

### Prerequisites
- PHP 8.1 or higher
- MySQL 5.7+ or MariaDB 10.3+
- Composer
- Web server (Apache/Nginx) or PHP built-in server

### Step 1: Clone/Download the Project

```bash
cd /path/to/your/project
```

### Step 2: Install Dependencies

```bash
composer install
```

This will install:
- CodeIgniter 4 framework
- PhpSpreadsheet library

### Step 3: Configure Environment

1. Copy the `.env` file (if not exists, copy from `env`):
```bash
cp env .env
```

2. Edit `.env` file and configure:
```env
# App
app.baseURL = 'http://localhost:8080/'

# Database
database.default.hostname = localhost
database.default.database = location_management
database.default.username = root
database.default.password = 
database.default.DBDriver = MySQLi
database.default.port = 3306
```

**Note:** Adjust database credentials according to your setup.

### Step 4: Create Database

**Option A: Using SQL Dump**
```bash
mysql -u root -p < database.sql
```

**Option B: Using Migrations**
```bash
php spark migrate
```

This will create:
- `countries` table
- `states` table
- `cities` table

### Step 5: Set Permissions (Linux/Mac)

```bash
chmod -R 755 writable/
chmod -R 755 public/
```

### Step 6: Run the Application

**Option A: Using PHP Built-in Server**
```bash
php spark serve
```
Then open: `http://localhost:8080`

**Option B: Using Apache/Nginx**
- Point your web server document root to the `public` folder
- Access via your configured domain

## 📁 Project Structure

```
location_management/
├── app/
│   ├── Controllers/
│   │   ├── CityController.php      # City CRUD operations
│   │   └── ImportController.php    # Excel import functionality
│   ├── Models/
│   │   ├── CityModel.php
│   │   ├── CountryModel.php
│   │   └── StateModel.php
│   ├── Views/
│   │   ├── cities/
│   │   │   └── index.php           # City management page
│   │   └── import/
│   │       └── index.php           # Import page
│   └── Database/
│       └── Migrations/             # Database migrations
├── public/                         # Web root
├── writable/                       # Writable directories
├── database.sql                   # SQL dump file
└── README.md                      # This file
```

## 🚀 Usage

### Access the Application

1. **City Management:** `http://localhost:8080/cities`
   - View all cities in DataTable
   - Add new city with Country/State dropdowns
   - Edit existing city
   - Delete city (with confirmation)
   - Filter by Country and State

2. **Excel Import:** `http://localhost:8080/import`
   - Upload Excel file
   - Download sample Excel file
   - View import summary

### Excel File Format

The Excel file must have the following columns in order:

| Country | Country Code | State | State Code | City | Population | Active (Yes/No) |
|---------|--------------|-------|------------|------|------------|-----------------|
| United States | US | California | CA | Los Angeles | 3971883 | Yes |
| United States | US | New York | NY | New York City | 8336817 | Yes |

**Requirements:**
- First row must contain headers (exact match required)
- Country, Country Code, State, State Code, and City are required
- Population must be numeric (optional)
- Active field: Yes/No, Y/N, 1/0, True/False, Active/Inactive

### Sample Excel File

Download the sample Excel file from the Import page or access directly:
```
http://localhost:8080/import/sample
```

## 🔧 API Endpoints

### City Management
- `GET /cities` - City management page
- `POST /cities/fetch` - Fetch cities (DataTables server-side)
- `POST /cities/store` - Add/Update city
- `GET /cities/edit/{id}` - Get city data for editing
- `GET /cities/delete/{id}` - Delete city

### Import
- `GET /import` - Import page
- `POST /import/upload` - Upload and process Excel file
- `GET /import/sample` - Download sample Excel file

### Utilities
- `GET /states/by-country/{id}` - Get states by country (AJAX)

## 🧪 Testing

### Test Data

The SQL dump includes sample data:
- 4 Countries (US, UK, Canada, India)
- 9 States
- 13 Cities

You can use this data to test the application or import your own data via Excel.

## 📝 Notes

- All CRUD operations use AJAX for seamless user experience
- Server-side DataTables processing for better performance with large datasets
- Database transactions ensure data integrity during imports
- Duplicate checking prevents data inconsistencies
- Proper validation rules applied at both client and server side

## 🐛 Troubleshooting

### Database Connection Error
- Check `.env` file database credentials
- Ensure MySQL service is running
- Verify database exists

### Excel Import Fails
- Check file format matches exactly
- Ensure file size is less than 5MB
- Verify all required columns are present
- Check file extension (.xlsx or .xls)

### AJAX Requests Not Working
- Check browser console for errors
- Verify routes are configured correctly
- Ensure CSRF token is included (if enabled)

### Permission Errors
- Ensure `writable/` directory has write permissions
- Check file upload directory permissions

## 📄 License

This project is part of a CodeIgniter 4 Developer Interview Task.

## 👨‍💻 Developer

Built with CodeIgniter 4 following MVC architecture and best practices.

---

**For any issues or questions, please refer to the CodeIgniter 4 documentation:**
https://codeigniter.com/user_guide/
