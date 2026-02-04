<?php
session_start();

// Correct path for config.php
include_once(__DIR__ . "/config.php");

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $role = $_POST['role'];

    if (empty($username) || empty($password) || empty($role)) {
        $error = "Please enter username, password, and select a role.";
    } else {

        // Query based on Role
        if ($role === "Customer") {
            $sql = "SELECT * FROM CustomerLogin WHERE Username = ?";
            $params = [$username];

        } else {
            $sql = "SELECT * FROM [User] WHERE Username = ? AND Role = ?";
            $params = [$username, $role];
        }

        $stmt = sqlsrv_query($conn, $sql, $params);

        if ($stmt === false) {
            $error = "Database query failed!";
        } else {
            $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);

            if ($row) {
                $storedPass = $row['Password'];
                $isHashed = (strpos($storedPass, '$2y$') === 0 || strpos($storedPass, '$argon2') === 0);

                $valid = $isHashed ? password_verify($password, $storedPass) : ($password === $storedPass);

                if ($valid) {
                    $_SESSION['Username'] = $row['Username'];
                    $_SESSION['Role'] = $role;

                    // Redirect based on Role
                    if ($role === "Customer") {
                        $_SESSION['AccountNumber'] = $row['AccountNumber'];
                        header("Location: ../Backend/Customer/customer_dashboard.php");
                        exit;
                    }

                    if ($role === "Admin") {
                        header("Location: ../Backend/Admin/admin_dashboard.php"); 
                        exit;
                    }
                    if ($role === "MeterReader") {
                        header("Location: ../Backend/MeterReader/dashboard.php"); 
                        exit;
                    }
                    if ($role === "BillingClerk") {
                        header("Location: ../Backend/BillingClerk/billing_dashboard.php"); 
                        exit;
                    }
                    if ($role === "Manager") {
                        header("Location: ../Backend/Manager/manager_dashboard.php"); 
                        exit;
                    }
                } else {
                    $error = "Invalid username or password!";
                }

            } else {
                $error = "Invalid username or password!";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Electricity System Login</title>
<style>
/* -------------------------------
   ELECTRIC/TUNDER THEME - GLOBAL
--------------------------------*/
body {
    font-family: "Segoe UI", Tahoma, sans-serif;
    background: #0b0b0b; /* dark base */
    color: #e0e0e0;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    flex-direction: column;

    /* EMS-themed gradient + lightning effect */
    background: radial-gradient(circle at top, #0a0a0a, #101020);
    background-repeat: no-repeat;
    background-size: cover;
    position: relative;
    overflow: hidden;
}

/* Optional: subtle animated electricity effect */
body::after {
    content: "";
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: repeating-linear-gradient(
        45deg,
        rgba(0,255,255,0.05) 0px,
        rgba(0,255,255,0.05) 1px,
        transparent 2px,
        transparent 4px
    );
    animation: electricMove 3s linear infinite;
    pointer-events: none;
    z-index: 0;
}

@keyframes electricMove {
    0% { transform: translate(0,0); }
    100% { transform: translate(20px,20px); }
}

/* Make container and form above background */
.card-container, .login-form, .logo {
    position: relative;
    z-index: 1;
}


/* -------------------------------
   LOGO
--------------------------------*/
.logo {
    width: 120px;
    height: 120px;         /* make it square so the border-radius works */
    border-radius: 50%;    /* makes it perfectly round */
    margin-bottom: 20px;
    object-fit: cover;     /* ensures the image fits nicely */
    border: 3px solid #00ffff;  /* electric cyan border */
    box-shadow: 0 0 15px #00ffff, 0 0 25px #ffcc00; /* glow effect */
    transition: transform 0.3s, box-shadow 0.3s;
}

/* Optional hover effect */
.logo:hover {
    transform: scale(1.1);
    box-shadow: 0 0 25px #00ffff, 0 0 35px #ffcc00;
}

/* -------------------------------
   CARD SELECTION
--------------------------------*/
.card-container {
    display: flex;
    gap: 50px;
    flex-wrap: wrap;
    justify-content: center;
    margin-bottom: 40px;
}

.card {
    background: #0f0f0f;
    border: 2px solid #00ffff;
    border-radius: 15px;
    padding: 50px 35px;
    width: 260px;
    text-align: center;
    cursor: pointer;
    transition: 0.3s;
    box-shadow: 0 0 15px #00ffff, 0 6px 20px rgba(0,255,255,0.2);
}

.card:hover {
    transform: translateY(-6px);
    box-shadow: 0 0 25px #00ffff, 0 12px 30px rgba(0,255,255,0.5);
    border-color: #ffcc00; /* electric yellow accent */
}

.card h2 {
    margin-bottom: 0;
    color: #fff;
    font-size: 24px;
    text-shadow: 0 0 8px #00ffff;
}

/* -------------------------------
   LOGIN FORM
--------------------------------*/
.login-form {
    background: #111;
    padding: 50px 40px;
    border-radius: 15px;
    border: 2px solid #00ffff;
    max-width: 400px;
    width: 100%;
    margin-top: 30px;
    display: none;
    box-shadow: 0 0 25px #00ffff, 0 8px 25px rgba(0,255,255,0.2);
}

.login-form.active {
    display: block;
    animation: fadeIn 0.5s ease-in-out;
}

@keyframes fadeIn {
    from {opacity: 0; transform: translateY(-20px);}
    to {opacity: 1; transform: translateY(0);}
}

.login-form h2 {
    text-align: center;
    margin-bottom: 30px;
    font-size: 28px;
    color: #00ffff;
    letter-spacing: 1px;
    text-shadow: 0 0 8px #00ffff;
}

/* Inputs and Select */
.login-form label {
    display: block;
    margin: 15px 0 5px;
    font-weight: 500;
    color: #c0c0c0;
}

.login-form input, 
.login-form select {
    width: 100%;
    padding: 12px;
    border-radius: 8px;
    border: 1px solid #555;
    background: #0b0b0b;
    color: #e0e0e0;
    font-size: 16px;
    margin-bottom: 10px;
    transition: 0.3s;
}

.login-form input:focus,
.login-form select:focus {
    border-color: #ffcc00; /* electric yellow focus */
    outline: none;
    box-shadow: 0 0 8px #ffcc00;
}

/* Submit Button */
.login-form input[type="submit"] {
    background: #00ffff; /* electric blue */
    color: #111;
    font-weight: bold;
    border: none;
    margin-top: 20px;
    cursor: pointer;
    padding: 14px;
    border-radius: 8px;
    width: 100%;
    font-size: 18px;
    transition: 0.3s;
    text-shadow: 0 0 5px #00ffff;
}

.login-form input[type="submit"]:hover {
    background: #ffcc00; /* electric yellow hover */
    transform: translateY(-2px);
    box-shadow: 0 0 15px #ffcc00;
}

/* Error message */
.error {
    background: #cc0000;
    color: white;
    padding: 10px;
    text-align: center;
    margin-bottom: 15px;
    border-radius: 6px;
    text-shadow: 0 0 3px #000;
}

/* Back button */
.back-btn {
    display: block;
    margin-top: 20px;
    text-align: center;
    text-decoration: none;
    color: #fff;
    background: #222;
    padding: 12px 18px;
    border-radius: 8px;
    transition: 0.3s;
    box-shadow: 0 0 10px #00ffff;
}

.back-btn:hover {
    background: #333;
    box-shadow: 0 0 15px #ffcc00;
}

/* Responsive */
@media (max-width: 600px) {
    .card-container {
        flex-direction: column;
        gap: 30px;
    }

    .login-form {
        padding: 40px 20px;
    }
}
</style>

<script>
function showForm(type) {
    const form = document.getElementById('loginForm');
    const roleSelect = document.getElementById('role');
    const cards = document.querySelector('.card-container');

    // Hide cards
    cards.style.display = 'none';

    // Show form
    form.classList.add('active');

    // Populate roles dynamically
    if(type === 'Staff') {
        roleSelect.innerHTML = `
            <option value="">--Select Role--</option>
            <option value="Admin">Admin</option>
            <option value="MeterReader">Meter Reader</option>
            <option value="BillingClerk">Billing Clerk</option>
            <option value="Manager">Manager</option>
        `;
    } else {
        roleSelect.innerHTML = `<option value="Customer">Customer</option>`;
    }

    form.scrollIntoView({behavior: "smooth"});
}

function backToSelection() {
    const form = document.getElementById('loginForm');
    const cards = document.querySelector('.card-container');

    // Hide form
    form.classList.remove('active');

    // Show cards
    cards.style.display = 'flex';
}
</script>
</head>
<body>

<!-- Logo -->
<img src="/ElectricitySystem2/Frontend/logo.png?v=2" alt="Logo" class="logo">


<div class="card-container">
    <div class="card" onclick="showForm('Staff')">
        <h2>Staff Login</h2>
    </div>
    <div class="card" onclick="showForm('Customer')">
        <h2>Customer Login</h2>
    </div>
</div>

<form method="post" class="login-form" id="loginForm">
    <h2>Login</h2>

    <?php if ($error) echo "<p class='error'>$error</p>"; ?>

    <label>Role</label>
    <select name="role" id="role" required></select>

    <label>Username</label>
    <input type="text" name="username" required>

    <label>Password</label>
    <input type="password" name="password" required>

    <input type="submit" value="Login">

    <a href="#" class="back-btn" onclick="backToSelection();return false;">Back</a>
</form>

</body>
</html>
