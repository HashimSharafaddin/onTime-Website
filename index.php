<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Smart Attendance System - Login">
    <meta name="author" content="">
    <title>Login - Smart Attendance System</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="assets/img/app_icon.png">
    <link rel="apple-touch-icon" href="assets/img/app_icon.png">
    
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css" integrity="sha384-DyZ88mC6Up2uqS4h/KRgHuoeGwBcD4Ng9SiP4dIRy0EXTlnuz47vAwmeGwVChigm" crossorigin="anonymous">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #1891d1 0%, #1d64c2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            overflow: hidden;
        }

        /* Animated background */
        body::before {
            content: '';
            position: absolute;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg, rgba(255,255,255,0.1) 25%, transparent 25%, transparent 75%, rgba(255,255,255,0.1) 75%, rgba(255,255,255,0.1)),
                        linear-gradient(45deg, rgba(255,255,255,0.1) 25%, transparent 25%, transparent 75%, rgba(255,255,255,0.1) 75%, rgba(255,255,255,0.1));
            background-size: 60px 60px;
            background-position: 0 0, 30px 30px;
            animation: slide 20s linear infinite;
            opacity: 0.3;
        }

        @keyframes slide {
            0% { transform: translate(0, 0); }
            100% { transform: translate(60px, 60px); }
        }

        .login-container {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 420px;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            padding: 40px;
            animation: fadeInUp 0.6s ease-out;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .logo-container {
            text-align: center;
            margin-bottom: 30px;
        }

        .logo-container img {
            width: 120px;
            height: auto;
            margin-bottom: 20px;
            filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.1));
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }

        .login-title {
            color: #333;
            font-size: 28px;
            font-weight: 600;
            margin-bottom: 10px;
            text-align: center;
        }

        .login-subtitle {
            color: #666;
            font-size: 14px;
            text-align: center;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 20px;
            position: relative;
        }

        .form-group label {
            color: #555;
            font-weight: 500;
            font-size: 14px;
            margin-bottom: 8px;
            display: block;
        }

        .input-group-custom {
            position: relative;
        }

        .input-group-custom i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #1891d1;
            font-size: 18px;
            z-index: 2;
        }

        .form-control {
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            padding: 12px 15px 12px 45px;
            font-size: 15px;
            transition: all 0.3s ease;
            background-color: #f8f9fa;
            height: 50px;
        }

        .form-control:focus {
            border-color: #1891d1;
            background-color: #fff;
            box-shadow: 0 0 0 4px rgba(24, 145, 209, 0.15);
            outline: none;
        }

        .form-control::placeholder {
            color: #999;
        }

        .btn-login {
            width: 100%;
            background: linear-gradient(135deg, #1891d1 0%, #1d64c2 100%);
            border: none;
            border-radius: 12px;
            padding: 14px;
            font-size: 16px;
            font-weight: 600;
            color: white;
            margin-top: 10px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(24, 145, 209, 0.35);
            position: relative;
            overflow: hidden;
        }

        .btn-login::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.3);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }

        .btn-login:hover::before {
            width: 300px;
            height: 300px;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(24, 145, 209, 0.45);
        }

        .btn-login:active {
            transform: translateY(0);
        }

        .btn-login i {
            margin-right: 8px;
        }

        .alert {
            border-radius: 12px;
            border: none;
            padding: 12px 15px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .alert-danger {
            background-color: #fee;
            color: #c33;
            border-left: 4px solid #f44336;
        }

        .alert-success {
            background-color: #efe;
            color: #3c3;
            border-left: 4px solid #4caf50;
        }

        .footer-text {
            text-align: center;
            margin-top: 25px;
            color: #999;
            font-size: 13px;
        }

        .footer-text a {
            color: #1891d1;
            text-decoration: none;
            font-weight: 500;
        }

        .footer-text a:hover {
            text-decoration: underline;
        }

        @media (max-width: 480px) {
            .login-card {
                padding: 30px 20px;
            }

            .login-title {
                font-size: 24px;
            }

            .logo-container img {
                width: 100px;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="logo-container">
                <img src="assets/img/app_icon.png" alt="Smart Attendance Logo" class="logo">
                <h1 class="login-title">
                    <i class="fas fa-sign-in-alt"></i> Welcome Back
                </h1>
                <p class="login-subtitle">Sign in to access your dashboard</p>
            </div>

            <?php
            if (isset($_SESSION['msg'])) {
                $msg = $_SESSION['msg'];
                unset($_SESSION['msg']);
                
                if ($msg == "1") {
                    echo '<div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> Please enter your email address.</div>';
                } else if ($msg == "2") {
                    echo '<div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> Please enter your password.</div>';
                } else if ($msg == "4") {
                    echo '<div class="alert alert-danger"><i class="fas fa-times-circle"></i> Invalid email or password. Please try again.</div>';
                }
            }
            ?>

            <form method="post" action="action/login.php" id="loginForm">
                <div class="form-group">
                    <label for="inputEmail">
                        <i class="fas fa-envelope"></i> Email Address
                    </label>
                    <div class="input-group-custom">
                        <i class="fas fa-envelope"></i>
                        <input type="email" 
                               id="inputEmail" 
                               class="form-control" 
                               name="email" 
                               placeholder="Enter your email address" 
                               required 
                               autofocus
                               autocomplete="email">
                    </div>
                </div>

                <div class="form-group">
                    <label for="inputPassword">
                        <i class="fas fa-lock"></i> Password
                    </label>
                    <div class="input-group-custom">
                        <i class="fas fa-lock"></i>
                        <input type="password" 
                               id="inputPassword" 
                               class="form-control" 
                               name="password" 
                               placeholder="Enter your password" 
                               required
                               autocomplete="current-password">
                    </div>
                </div>

                <button type="submit" class="btn btn-login">
                    <i class="fas fa-sign-in-alt"></i> Sign In
                </button>
            </form>

            <div class="footer-text">
                <p>&copy; <?php echo date('Y'); ?> Smart Attendance System. All rights reserved.</p>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>
    
    <script>
        // Add smooth focus animation
        $(document).ready(function() {
            $('.form-control').on('focus', function() {
                $(this).parent().find('i').css('color', '#1891d1');
            }).on('blur', function() {
                if (!$(this).val()) {
                    $(this).parent().find('i').css('color', '#1891d1');
                }
            });

            // Form validation feedback
            $('#loginForm').on('submit', function(e) {
                var email = $('#inputEmail').val();
                var password = $('#inputPassword').val();
                
                if (!email || !password) {
                    e.preventDefault();
                    return false;
                }
            });
        });
    </script>
</body>
</html>
