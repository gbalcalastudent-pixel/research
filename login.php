<?php
session_start();
include("db.php");

$error = "";

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];
    $role = $_POST['role'];

    $sql = "SELECT * FROM users WHERE username='$username' AND role='$role'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if ($password == $user['password']) {
            $_SESSION['username'] = $username;
            $_SESSION['role'] = $role;
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Invalid password!";
        }
    } else {
        $error = "Invalid username or role!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BrunStar - Login</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Arial, sans-serif; }

        body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background: linear-gradient(135deg, #f0f7ff 0%, #ffffff 100%);
        }

        .container {
            display: flex;
            width: 900px;
            height: 550px;
            background: white;
            box-shadow: 0 15px 35px rgba(0,0,0,0.05);
            border-radius: 25px;
            overflow: hidden;
            position: relative;
        }

        /* --- THE SLIDING OVERLAY PART --- */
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

        .overlay {
            background: linear-gradient(to bottom, #80b6da 0%, #d0e2f4 100%);
            color: #222;
            position: relative;
            left: -100%;
            height: 100%;
            width: 200%;
            transform: translateX(0);
            transition: transform 0.6s ease-in-out;
        }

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
        }

        .overlay-right {
            right: 0;
            border-bottom-left-radius: 150px;
        }

        .logo-overlay { 
            max-width: 300px; 
            margin-bottom: 5px; 
            height: auto;
        }

        /* --- FORM SIDE --- */
        .login-section {
            width: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px;
            background: radial-gradient(circle, #faffff, #f0f7ff);
        }

        .form-box {
            width: 100%;
            max-width: 320px;
            text-align: center;
        }

        h1 { font-size: 2.1rem; margin-bottom: 8px; color: #000; }
        .subtitle { font-size: 0.85rem; color: #777; margin-bottom: 25px; }

        .input-field {
            width: 100%;
            padding: 14px;
            margin-bottom: 12px;
            border: none;
            background: #e0e0e0;
            border-radius: 10px;
            outline: none;
            font-size: 0.9rem;
        }

        /* Primary Login Button */
        .login-btn-main {
            width: 80%;
            padding: 12px;
            background: #1182d5;
            color: white;
            border: none;
            border-radius: 50px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 10px;
            transition: 0.3s ease;
        }

        .login-btn-main:hover { 
            background: #007bff; 
            transform: scale(1.02); 
        }

        /* --- UPDATED GHOST BUTTON (Sign Up) --- */
        .ghost-btn {
            background: #1182d5;
            color: #e7edf2;
            padding: 10px 40px;
            border: none;
            border-radius: 25px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 15px;
            transition: 0.3s ease;
        }

        .ghost-btn:hover { 
            background: #007bff; 
            transform: scale(1.02); 
        }

        .error-msg { color: #d93025; background: #fdeaea; padding: 8px; border-radius: 8px; font-size: 0.8rem; margin-bottom: 10px; }
    </style>
</head>
<body>

<div class="container" id="container">
    <div class="login-section">
        <div class="form-box">
            <h1>Log in</h1>
            <p class="subtitle">or create an account to continue</p>

            <?php if (!empty($error)): ?>
                <div class="error-msg"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST">
                <input type="text" name="username" placeholder="Username" class="input-field" required>
                <input type="password" name="password" placeholder="Password" class="input-field" required>
                
                <select name="role" class="input-field" required>
                    <option value="" disabled selected>Select Role</option>
                    <option value="Employee">Employee</option>
                    <option value="Owner">Owner</option>
                </select>

                <button type="submit" name="login" class="login-btn-main">Login</button>
            </form>
        </div>
    </div>

    <div class="overlay-container">
        <div class="overlay">
            <div class="overlay-panel overlay-right">
                <img src="brunstarLogo.png" alt="Logo" class="logo-overlay">
                <h2>Hello, Friend!</h2>
                <p>Fill in your personal information to get started.</p>
                <button class="ghost-btn" onclick="slideAndGo()">Sign Up</button>
            </div>
        </div>
    </div>
</div>

<script>
    function slideAndGo() {
        const container = document.getElementById('container');
        container.style.transition = "all 0.6s ease-in-out";
        
        document.querySelector('.overlay-container').style.transform = "translateX(-100%)";
        document.querySelector('.overlay').style.transform = "translateX(50%)";
        
        setTimeout(() => {
            window.location.href = 'signup.php';
        }, 500); 
    }
</script>

</body>
</html>