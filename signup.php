<?php
session_start();
include("db.php");

$message = "";
$messageClass = "";

if (isset($_POST['signup'])) {
    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password']; 
    $role = $_POST['role'];

    $check = "SELECT * FROM users WHERE username='$username'";
    $result = $conn->query($check);

    if ($result->num_rows > 0) {
        $message = "Username already exists!";
        $messageClass = "error";
    } else {
        $sql = "INSERT INTO users (fullname, username, password, role) VALUES ('$fullname', '$username', '$password', '$role')";
        if ($conn->query($sql) === TRUE) {
            $message = "Account created! Redirecting...";
            $messageClass = "success";
            header("refresh:2;url=login.php");
        } else {
            $message = "Error: " . $conn->error;
            $messageClass = "error";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BrunStar - Sign Up</title>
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

        .logo-overlay { 
            max-width: 300px;
            margin-bottom: 20px; 
            height: auto;
        }

        /* --- THE SLIDING OVERLAY --- */
        .overlay-container {
            position: absolute;
            top: 0;
            left: 0;
            width: 50%;
            height: 100%;
            overflow: hidden;
            transition: transform 0.6s ease-in-out;
            z-index: 100;
        }

        .overlay {
            background: linear-gradient(to bottom, #8ebbda 0%, #d0e2f4 100%);
            color: #222;
            position: relative;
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

        .overlay-left {
            left: 0;
            border-bottom-right-radius: 150px;
        }

        /* --- FORM SIDE --- */
        .signup-section {
            position: absolute;
            right: 0;
            width: 50%;
            height: 100%;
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

        /* Main Blue Button Style */
        .signup-btn-main {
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

        .signup-btn-main:hover { 
            background: #007bff; 
            transform: scale(1.02); 
        }

        /* --- UPDATED GHOST BUTTON (Login Now) --- */
        .ghost-btn {
            background: #1182d5;
            color: #e7edf2;
            padding: 10px 40px;
            border: none; /* Changed to match main button feel */
            border-radius: 25px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 15px;
            transition: 0.3s ease; /* Added ease for smoother scaling */
        }

        /* Matches the Signup Button Hover Effect */
        .ghost-btn:hover { 
            background: #007bff; /* Changes to the same hover blue */
            transform: scale(1.02); /* Same scale effect as signup */
        }

        .alert { padding: 8px; border-radius: 8px; font-size: 0.8rem; margin-bottom: 10px; }
        .error { color: #d93025; background: #fdeaea; }
        .success { color: #1e8e3e; background: #e6f4ea; }
    </style>
</head>
<body>

<div class="container" id="container">
    <div class="overlay-container">
        <div class="overlay">
            <div class="overlay-panel overlay-left">
                <img src="brunstarLogo.png" alt="Logo" class="logo-overlay">
                <h2>Welcome Back!</h2>
                <p>Please login with your personal information to stay connected</p>
                <button class="ghost-btn" onclick="slideAndLogin()">Login Now</button>
            </div>
        </div>
    </div>

    <div class="signup-section">
        <div class="form-box">
            <h1>Create Account</h1>
            <p class="subtitle">or login using your credentials</p>

            <?php if ($message): ?>
                <div class="alert <?php echo $messageClass; ?>"><?php echo $message; ?></div>
            <?php endif; ?>

            <form method="POST">
                <input type="text" name="fullname" placeholder="Fullname" class="input-field" required>
                <input type="text" name="username" placeholder="Username" class="input-field" required>
                <input type="password" name="password" placeholder="Password" class="input-field" required>
                
                <select name="role" class="input-field" required>
                    <option value="" disabled selected>Select Role</option>
                    <option value="Employee">Employee</option>
                    <option value="Owner">Owner</option>
                </select>

                <button type="submit" name="signup" class="signup-btn-main">Sign Up</button>
            </form>
        </div>
    </div>
</div>

<script>
    function slideAndLogin() {
        const container = document.getElementById('container');
        document.querySelector('.overlay-container').style.transform = "translateX(100%)";
        document.querySelector('.overlay').style.transform = "translateX(-50%)";
        
        setTimeout(() => {
            window.location.href = 'login.php';
        }, 500);
    }
</script>

</body>
</html>