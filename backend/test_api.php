<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartBiz API Test</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f5f5f5; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .test-section { margin-bottom: 30px; padding: 20px; border: 1px solid #ddd; border-radius: 5px; }
        button { background: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; margin: 5px; }
        button:hover { background: #0056b3; }
        .result { margin-top: 10px; padding: 10px; border-radius: 5px; }
        .success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        pre { background: #f8f9fa; padding: 10px; border-radius: 5px; overflow-x: auto; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🧪 SmartBiz API Test</h1>
        
        <div class="test-section">
            <h2>🔐 Test Login</h2>
            <button onclick="testLogin()">Test Admin Login</button>
            <button onclick="testCashierLogin()">Test Cashier Login</button>
            <div id="loginResult" class="result"></div>
        </div>
        
        <div class="test-section">
            <h2>📊 Test Dashboard</h2>
            <button onclick="testDashboard()">Test Dashboard API</button>
            <div id="dashboardResult" class="result"></div>
        </div>
        
        <div class="test-section">
            <h2>💰 Test Expenses</h2>
            <button onclick="testGetExpenses()">Get Expenses</button>
            <button onclick="testAddExpense()">Add Expense</button>
            <div id="expenseResult" class="result"></div>
        </div>
        
        <div class="test-section">
            <h2>📦 Test Products</h2>
            <button onclick="testGetProducts()">Get Products</button>
            <div id="productResult" class="result"></div>
        </div>
        
        <div class="test-section">
            <h2>👥 Test Clients</h2>
            <button onclick="testGetClients()">Get Clients</button>
            <div id="clientResult" class="result"></div>
        </div>
    </div>

    <script>
        const API_BASE = 'http://localhost/FRONTEND%20SAMPLE/backend/api.php';
        
        function showResult(elementId, data, isSuccess) {
            const element = document.getElementById(elementId);
            element.className = `result ${isSuccess ? 'success' : 'error'}`;
            element.innerHTML = `
                <strong>${isSuccess ? '✅ Success' : '❌ Error'}</strong><br>
                <pre>${JSON.stringify(data, null, 2)}</pre>
            `;
        }
        
        function testLogin() {
            fetch(API_BASE + '/login', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    username: 'admin',
                    password: 'admin123'
                })
            })
            .then(response => response.json())
            .then(data => showResult('loginResult', data, data.success))
            .catch(error => showResult('loginResult', {error: error.message}, false));
        }
        
        function testCashierLogin() {
            fetch(API_BASE + '/login', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    username: 'cashier',
                    password: 'cash123'
                })
            })
            .then(response => response.json())
            .then(data => showResult('loginResult', data, data.success))
            .catch(error => showResult('loginResult', {error: error.message}, false));
        }
        
        function testDashboard() {
            fetch(API_BASE + '/dashboard')
            .then(response => response.json())
            .then(data => showResult('dashboardResult', data, data.success))
            .catch(error => showResult('dashboardResult', {error: error.message}, false));
        }
        
        function testGetExpenses() {
            fetch(API_BASE + '/expenses')
            .then(response => response.json())
            .then(data => showResult('expenseResult', data, data.success))
            .catch(error => showResult('expenseResult', {error: error.message}, false));
        }
        
        function testAddExpense() {
            fetch(API_BASE + '/expenses', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    expense_name: 'Test Expense',
                    amount: 1500,
                    expense_date: '2024-02-27 10:00:00'
                })
            })
            .then(response => response.json())
            .then(data => showResult('expenseResult', data, data.success))
            .catch(error => showResult('expenseResult', {error: error.message}, false));
        }
        
        function testGetProducts() {
            fetch(API_BASE + '/products')
            .then(response => response.json())
            .then(data => showResult('productResult', data, data.success))
            .catch(error => showResult('productResult', {error: error.message}, false));
        }
        
        function testGetClients() {
            fetch(API_BASE + '/clients')
            .then(response => response.json())
            .then(data => showResult('clientResult', data, data.success))
            .catch(error => showResult('clientResult', {error: error.message}, false));
        }
    </script>
</body>
</html>
