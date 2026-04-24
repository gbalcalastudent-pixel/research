<?php
session_start();
include("db.php"); // Ensure this file has your database connection

$error = "";

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $role = $_POST['role'];

    // In a real app, use password_verify() with hashed passwords!
    $sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $_SESSION['username'] = $username;
        $_SESSION['role'] = $role;
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid username or password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BrunStar | Login & Signup</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { box-sizing: border-box; font-family: 'Segoe UI', Tahoma, sans-serif; }

        body {
            background: #eef2f3;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .container {
            background: linear-gradient(to bottom, #d6eaf8 0%, #f8fbfe 100%);
            border-radius: 25px;
            box-shadow: 0 14px 28px rgba(0,0,0,0.1);
            position: relative;
            width: 850px;
            max-width: 100%;
            min-height: 550px;
            overflow: hidden;
        }

        /* Form Styling */
        .form-container {
            position: absolute;
            top: 0;
            height: 100%;
            transition: all 0.6s ease-in-out;
        }

        .sign-up-container { left: 0; width: 50%; opacity: 0; z-index: 1; padding: 40px; text-align: center; }
        .sign-in-container { left: 0; width: 50%; z-index: 2; padding: 40px; text-align: center; }

        /* Animation Classes */
        .container.active .sign-in-container { transform: translateX(100%); opacity: 0; }
        .container.active .sign-up-container { transform: translateX(100%); opacity: 1; z-index: 5; animation: show 0.6s; }

        @keyframes show {
            0%, 49.99% { opacity: 0; z-index: 1; }
            50%, 100% { opacity: 1; z-index: 5; }
        }

        /* Overlay Styling */
        .overlay-container {
            position: absolute;
            top: 0;
            left: 50%;
            width: 50%;
            height: 100%;
            overflow: hidden;
            transition: transform 0.6s ease-in-out;
            z-index: 100;
        }

        .container.active .overlay-container { transform: translateX(-100%); }

        .overlay {
            background: #7b96e6; /* You can change this to match your BrunStar blue */
            background: linear-gradient(to bottom, #afd4ef 0%, #c6dbf0 100%);
            color: #201f1f;
            position: relative;
            left: -100%;
            height: 100%;
            width: 200%;
            transform: translateX(0);
            transition: transform 0.6s ease-in-out;
        }

        .container.active .overlay { transform: translateX(50%); }

        .overlay-panel {
            position: absolute;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            padding: 0 40px;
            text-align: center;
            top: 0;
            height: 100%;
            width: 50%;
            transition: transform 0.6s ease-in-out;
        }

        .overlay-left { transform: translateX(-20%); border-bottom-right-radius: 150px; }
        .container.active .overlay-left { transform: translateX(0); }
        .overlay-right { right: 0; transform: translateX(0); border-bottom-left-radius: 150px; }
        .container.active .overlay-right { transform: translateX(20%); }

        /* Inputs & UI Elements */
        .logo-small { width: 80px; height: 80px; border-radius: 50%; object-fit: cover; margin-bottom: 10px; border: 2px solid #eee; }
        .logo-big { width: 120px; height: 120px; border-radius: 50%; object-fit: cover; margin-bottom: 15px; border: 3px solid white; }
        
        input, select {
            width: 100%;
            padding: 12px 15px;
            margin: 8px 0;
            background: #f3f3f3;
            border: 1px solid #ddd;
            border-radius: 10px;
            outline: none;
        }

        /* Styling for the solid blue buttons (Login/Register inside the forms) */
.btn {
    background: #007bff;
    color: white;
    border: none;
    padding: 12px 45px;
    border-radius: 25px;
    font-weight: bold;
    text-transform: uppercase;
    cursor: pointer;
    margin-top: 10px;
    transition: transform 80ms ease-in, background-color 0.3s ease; /* Smooth hover transition */
}

.btn:hover {
    background: #0056b3;
    transform: scale(1.05); /* Slightly grows when hovered */
}

.btn:active {
    transform: scale(0.95); /* Shrinks slightly when clicked */
}

/* Styling for the white outline buttons (inside the sliding overlay) */
.ghost-btn {
    background: #afd4ef;
    border: 2px solid white;
    color: white;
    padding: 10px 40px;
    border-radius: 25px;
    font-weight: bold;
    cursor: pointer;
    margin-top: 15px;
    transition: all 0.3s ease; /* Transitions all properties including background */
}

/* THE HOVER EFFECT YOU ASKED FOR */
.ghost-btn:hover {
    background-color: white;
    color: #7b96e6; /* Changes text color to match the theme when background turns white */
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
}

.ghost-btn:active {
    transform: scale(0.95);
}

        .error-msg { color: #e74c3c; font-size: 14px; margin-top: 10px; }
    </style>
</head>
<body>

    <div class="container" id="container">
        
        <div class="form-container sign-up-container">
            <form action="register_process.php" method="POST">
                <img src="brunstarLogo.png" class="logo-small" alt="Logo">
                <h2>Join BrunStar</h2>
                <input type="text" name="reg_username" placeholder="Full Name" required>
                <input type="email" name="reg_email" placeholder="Email Address" required>
                <input type="password" name="reg_password" placeholder="Create Password" required>
                <button type="submit" name="signup" class="btn">Sign Up</button>
            </form>
        </div>

        <div class="form-container sign-in-container">
            <form method="POST">
                <img src="brunstarLogo.png" class="logo-small" alt="Logo">
                <h2>Login to BrunStar</h2>
                <p style="font-size: 13px; color: #666;">Enter your credentials to continue</p>
                
                <input type="text" name="username" placeholder="Username" required>
                <input type="password" name="password" placeholder="Password" required>
                
                <select name="role">
                    <option value="" disabled selected>Select Role</option>
                    <option value="Owner">Owner</option>
                    <option value="Employee">Employee</option>
                </select>

                <button type="submit" name="login" class="btn">Login</button>
                
                <?php if ($error): ?>
                    <p class="error-msg"><?php echo $error; ?></p>
                <?php endif; ?>
            </form>
        </div>

        <div class="overlay-container">
            <div class="overlay">
                <div class="overlay-panel overlay-left">
                    <img src="brunstarLogo.png" class="logo-big" alt="Logo">
                    <h1>Welcome Back!</h1>
                    <p>Already a member of the team? Simply login below.</p>
                    <button class="ghost-btn" id="loginBtn">Login Now</button>
                </div>
                <div class="overlay-panel overlay-right">
                    <img src="brunstarLogo.png" class="logo-big" alt="Logo">
                    <h1>Hello, Friend!</h1>
                    <p>Fill in your personal information to get started.</p>
                    <button class="ghost-btn" id="registerBtn">Sign Up</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        const container = document.getElementById('container');
        const registerBtn = document.getElementById('registerBtn');
        const loginBtn = document.getElementById('loginBtn');

        registerBtn.addEventListener('click', () => {
            container.classList.add("active");
        });

        loginBtn.addEventListener('click', () => {
            container.classList.remove("active");
        });
    </script>
</body>
</html>