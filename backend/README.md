# SmartBiz Backend API

Simple PHP backend for SmartBiz Business Management Platform using MySQLi.

## 📁 Project Structure

```
backend/
├── api.php              # Main API router
├── config.php            # Database configuration
├── session.php           # Session management
├── database.sql          # Database schema
├── login.php            # User authentication
├── setup_users.php       # User management
├── expense_actions.php   # Expense CRUD operations
├── product_actions.php   # Product CRUD operations
├── client_actions.php    # Client CRUD operations
├── sales_actions.php     # Sales management
├── reports_actions.php   # Reports generation
└── README.md            # This file
```

## 🚀 API Endpoints

### Base URL: `http://localhost/backend/api.php`

### Authentication
- **POST** `/api/login` - User login
- **GET** `/api/logout` - User logout

### Expenses
- **GET** `/api/expenses` - Get all expenses
- **GET** `/api/expenses?id={id}` - Get single expense
- **POST** `/api/expenses` - Create new expense
- **PUT** `/api/expenses?id={id}` - Update expense
- **DELETE** `/api/expenses?id={id}` - Delete expense

### Products
- **GET** `/api/products` - Get all products
- **GET** `/api/products?id={id}` - Get single product
- **POST** `/api/products` - Create new product
- **PUT** `/api/products?id={id}` - Update product
- **DELETE** `/api/products?id={id}` - Delete product

### Clients
- **GET** `/api/clients` - Get all clients
- **GET** `/api/clients?id={id}` - Get single client
- **GET** `/api/clients?search={term}` - Search clients
- **POST** `/api/clients` - Create new client
- **PUT** `/api/clients?id={id}` - Update client
- **DELETE** `/api/clients?id={id}` - Delete client

### Sales
- **GET** `/api/sales` - Get all sales
- **GET** `/api/sales?id={id}` - Get single sale with details
- **POST** `/api/sales` - Create new sale
- **PUT** `/api/sales?id={id}` - Update sale
- **DELETE** `/api/sales?id={id}` - Delete sale

### Reports
- **GET** `/api/reports?type=sales` - Sales report
- **GET** `/api/reports?type=expenses` - Expenses report
- **GET** `/api/reports?type=profit_loss` - Profit & Loss report
- **GET** `/api/reports?type=inventory` - Inventory report
- **POST** `/api/reports` - Generate and save report

### Dashboard
- **GET** `/api/dashboard` - Get dashboard statistics

### Users (Admin only)
- **GET** `/api/users` - Get all users
- **POST** `/api/users` - Create new user

## 📊 Request/Response Format

All requests return JSON format:

### Success Response
```json
{
    "success": true,
    "message": "Operation successful",
    "data": { ... }
}
```

### Error Response
```json
{
    "success": false,
    "message": "Error description"
}
```

## 🔧 Setup Instructions

### 1. Database Setup
```sql
-- Import the database.sql file into your MySQL database
mysql -u root -p smartbiz_db < database.sql
```

### 2. Configuration
Edit `config.php` with your database credentials:
```php
$host = 'localhost';
$username = 'your_username';
$password = 'your_password';
$database = 'smartbiz_db';
```

### 3. Web Server
Place files in your web server directory (Apache/Nginx):
```
/var/www/html/smartbiz/backend/
```

### 4. Permissions
Set proper permissions:
```bash
chmod 755 -R /var/www/html/smartbiz/backend/
chown www-data:www-data -R /var/www/html/smartbiz/backend/
```

## 🛡️ Security Features

- **Session-based authentication**
- **SQL injection prevention** with prepared statements
- **Input validation** and sanitization
- **Role-based access control**
- **CORS headers** for frontend integration

## 👥 Default Users

| Username | Password | Role |
|----------|----------|-------|
| admin | admin123 | ADMIN |
| cashier | cash123 | CASHIER |

## 📱 Frontend Integration

Use these endpoints in your frontend JavaScript:

```javascript
// Example: Login
fetch('/backend/api/login', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({
        username: 'admin',
        password: 'admin123'
    })
})
.then(response => response.json())
.then(data => {
    if (data.success) {
        // Redirect to dashboard
        window.location.href = data.redirect;
    }
});

// Example: Get Expenses
fetch('/backend/api/expenses')
.then(response => response.json())
.then(data => {
    if (data.success) {
        console.log(data.expenses);
    }
});
```

## 🔍 Testing

Use Postman or curl to test endpoints:

```bash
# Test login
curl -X POST http://localhost/smartbiz/backend/api/login \
  -H "Content-Type: application/json" \
  -d '{"username":"admin","password":"admin123"}'

# Get expenses
curl -X GET http://localhost/smartbiz/backend/api/expenses
```

## 📝 Features

- ✅ User authentication & session management
- ✅ Complete CRUD operations for all entities
- ✅ Sales management with stock tracking
- ✅ Advanced reporting system
- ✅ Dashboard with statistics
- ✅ Search and filtering capabilities
- ✅ Data validation and error handling
- ✅ Role-based access control
- ✅ Transaction support for data integrity

## 🚨 Error Handling

All errors are properly logged and returned with descriptive messages:
- Validation errors
- Database connection errors
- Permission errors
- Not found errors

## 📈 Performance

- **Prepared statements** for SQL optimization
- **Efficient queries** with proper indexing
- **JSON responses** for fast frontend processing
- **Session management** for state persistence
