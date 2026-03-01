<?php
session_start();
require_once 'db.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT id, full_name, password, role FROM users WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['user_role'] = $user['role'];

            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Incorrect email or password. Please try again.";
        }
    } else {
        $error = "Account not found. Please contact administration.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Member Login | IUECC</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary: #30722d;
            --accent: #f4b400;
            --dark: #1a1a1a;
            --light: #fff;
            --gray: #f8f9fa;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Outfit', sans-serif;
        }

        body {
            background: linear-gradient(135deg, var(--primary) 0%, #1a4a18 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #333;
            padding: 20px;
        }

        .login-container {
            background: rgba(255, 255, 255, 0.95);
            width: 100%;
            max-width: 450px;
            padding: 50px;
            border-radius: 30px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3);
            backdrop-filter: blur(10px);
            animation: slideUp 0.8s ease-out;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .logo-box {
            text-align: center;
            margin-bottom: 35px;
        }

        .logo-box img {
            height: 70px;
            margin-bottom: 15px;
        }

        .logo-box h2 {
            color: var(--primary);
            font-weight: 800;
            font-size: 26px;
            letter-spacing: -1px;
        }

        .logo-box p {
            color: #777;
            font-size: 14px;
            margin-top: 5px;
        }

        .form-group {
            margin-bottom: 20px;
            position: relative;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            font-size: 13px;
            color: var(--primary);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #aaa;
            transition: 0.3s;
        }

        .form-group input {
            width: 100%;
            padding: 14px 15px 14px 45px;
            border: 1.5px solid #eee;
            border-radius: 12px;
            outline: none;
            transition: 0.3s;
            font-size: 15px;
        }

        .form-group input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(48, 114, 45, 0.1);
        }

        .form-group input:focus+i {
            color: var(--primary);
        }

        .error-box {
            background: #fff0f0;
            color: #d12e2e;
            padding: 12px 15px;
            border-radius: 10px;
            font-size: 14px;
            margin-bottom: 25px;
            border: 1px solid #fedcdc;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .login-btn {
            width: 100%;
            padding: 15px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.3s;
            box-shadow: 0 8px 20px rgba(48, 114, 45, 0.2);
        }

        .login-btn:hover {
            background: #1a4a18;
            transform: translateY(-2px);
            box-shadow: 0 12px 25px rgba(48, 114, 45, 0.3);
        }

        .extras {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 25px;
            font-size: 14px;
        }

        .extras a {
            color: #666;
            text-decoration: none;
            transition: 0.3s;
        }

        .extras a:hover {
            color: var(--primary);
        }

        .back-home {
            display: block;
            text-align: center;
            margin-top: 35px;
            color: #888;
            font-size: 14px;
            font-weight: 500;
        }

        .back-home i {
            margin-right: 5px;
        }

        @media (max-width: 480px) {
            .login-container {
                padding: 35px 25px;
            }
        }
    </style>
</head>

<body>

    <div class="login-container">
        <div class="logo-box">
            <img src="https://indouaecc.org/assets/images/logo.png" alt="IUECC Logo"
                onerror="this.src='https://placehold.co/150x60/30722d/ffffff?text=IUECC'">
            <h2>Member Access</h2>
            <p>Enter your credentials to continue</p>
        </div>

        <?php if ($error): ?>
            <div class="error-box">
                <i class="fas fa-exclamation-circle"></i>
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form action="login.php" method="POST">
            <div class="form-group">
                <label>Email Address</label>
                <div class="input-wrapper">
                    <input type="email" name="email" placeholder="email@example.com" required>
                    <i class="fas fa-envelope"></i>
                </div>
            </div>

            <div class="form-group">
                <label>Password</label>
                <div class="input-wrapper">
                    <input type="password" name="password" placeholder="••••••••" required>
                    <i class="fas fa-lock"></i>
                </div>
            </div>

            <button type="submit" class="login-btn">Sign In to Dashboard</button>
        </form>

        <div class="extras">
            <label style="display: flex; align-items: center; gap: 8px; color: #666; cursor: pointer;">
                <input type="checkbox" style="width: 16px; height: 16px; accent-color: var(--primary);"> Remember me
            </label>
            <a href="#">Forgot password?</a>
        </div>

        <a href="index.html" class="back-home"><i class="fas fa-arrow-left"></i> Back to Homepage</a>
    </div>

</body>

</html>