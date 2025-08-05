# Employee Payroll API

A simple Laravel-based REST API for managing employee records and generating payroll with automatic statutory deductions.

## Features

- **Employee Management**: Add, view, edit, and delete employee records
- **Salary Management**: Assign and update employee salaries
- **Payroll Generation**: Automatically calculate payroll with statutory deductions:
  - SHIF (Social Health Insurance Fund): KES 500 flat rate
  - Housing Levy: 1.5% of basic salary
  - PAYE (Pay As You Earn): 30% of basic salary
- **Net Salary Calculation**: Automatic calculation of net salary after deductions
- **JSON API**: RESTful API endpoints returning JSON responses

## Prerequisites

- **XAMPP** (includes Apache, MySQL, and PHP)
- **Composer**
- **Git**

## Local Setup Instructions

### 1. Clone the Repository

```bash
git clone git@github.com:Samueelx/employee-payroll.git
cd employee-payroll
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Environment Configuration

Copy the example environment file:

```bash
# Windows
copy .env.example .env

# Linux
cp .env.example .env
```

### 4. Database Setup

**Start XAMPP:**
- Open XAMPP Control Panel
- Start **Apache** and **MySQL** services

**Create Database:**
- Open your browser and go to `http://localhost/phpmyadmin`
- Create a new database named `employee_payroll`

**Configure Database Connection:**
Edit the `.env` file and update the database configuration:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=employee_payroll
DB_USERNAME=<your_db_user>
DB_PASSWORD=<db_password>
```

> **Note**: If you have a password for your MySQL user, update the `DB_PASSWORD` field accordingly.

### 5. Generate Application Key

```bash
php artisan key:generate
```

### 6. Run Database Migrations

```bash
php artisan migrate
```

### 7. Seed the Database

Populate the database with sample employee data:

```bash
php artisan db:seed
```

This will create 6 sample employees with different salaries and departments.

### 8. Start the Development Server

```bash
composer run dev
```

The API will be available at: `http://localhost:8000`

## API Endpoints

### Employee Management

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/employees` | Get all employees (paginated) |
| POST | `/api/employees` | Create a new employee |
| GET | `/api/employees/{id}` | Get specific employee |
| PUT | `/api/employees/{id}` | Update employee |
| DELETE | `/api/employees/{id}` | Delete employee |

### Payroll Management

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/payroll` | Get payroll for all active employees |
| GET | `/api/employees/{id}/payroll` | Get payroll for specific employee |

## Sample API Usage

### Get All Employees
```bash
GET http://localhost:8000/api/employees
```

### Create New Employee
```bash
POST http://localhost:8000/api/employees
Content-Type: application/json

{
    "first_name": "John",
    "last_name": "Doe",
    "email": "john.doe@company.com",
    "phone": "0712345678",
    "employee_id": "EMP007",
    "basic_salary": 50000,
    "hire_date": "2024-01-15",
    "department": "IT",
    "status": "active"
}
```

### Get Payroll Data
```bash
GET http://localhost:8000/api/payroll
```

### Sample Payroll Response
```json
{
    "success": true,
    "data": [
        {
            "employee_id": 1,
            "employee_code": "EMP001",
            "full_name": "John Doe",
            "department": "IT",
            "gross_salary": 50000,
            "deductions": {
                "shif": 500,
                "housing_levy": 750,
                "paye": 15000,
                "total": 16250
            },
            "net_salary": 33750
        }
    ],
    "summary": {
        "total_employees": 5,
        "total_gross_salary": 315000,
        "total_deductions": 102375,
        "total_net_salary": 212625
    }
}
```

## Statutory Deductions Breakdown

- **SHIF**: Fixed amount of KES 500 per employee
- **Housing Levy**: 1.5% of basic salary
- **PAYE**: 30% of basic salary
- **Net Salary**: Basic Salary - Total Deductions

## Testing with API Clients

You can test the API using:
- **Postman**
- **Insomnia**
- **curl** commands
- **Browser** (for GET requests)

## Troubleshooting

### Common Issues

1. **Database Connection Error**
   - Ensure XAMPP MySQL is running
   - Verify database credentials in `.env`
   - Check if `employee_payroll` database exists

2. **Routes Not Found**
   - Clear route cache: `php artisan route:clear`
   - Verify routes: `php artisan route:list`

3. **Permission Errors**
   - Ensure proper file permissions on storage and bootstrap/cache directories

### Reset Database
If you need to reset the database with fresh data:

```bash
php artisan migrate:fresh --seed
```

## Project Structure

```
employee-payroll/
├── app/
│   ├── Http/Controllers/
│   │   └── EmployeeController.php
│   └── Models/
│       └── Employee.php
├── database/
│   ├── migrations/
│   └── seeders/
├── routes/
│   ├── api.php
│   └── web.php
└── README.md
```

## Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Submit a pull request

## License

This project is open-source and available under the [MIT License](LICENSE).