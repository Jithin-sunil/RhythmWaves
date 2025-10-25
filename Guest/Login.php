<?php
include("../Assets/Connection/Connection.php");
session_start();

if (isset($_POST['btn_submit'])) {
    $email = $_POST['txt_email'];
    $password = $_POST['txt_password'];

    // --- Admin Login ---
    $selectAdmin = "SELECT * FROM tbl_admin WHERE admin_email='" . $email . "' AND admin_password='" . $password . "'";
    $resAdmin = $Con->query($selectAdmin);

    // --- Subadmin Login ---
    $selectSubAdmin = "SELECT * FROM tbl_subadmin WHERE subadmin_email='" . $email . "' AND subadmin_password='" . $password . "'";
    $resSubAdmin = $Con->query($selectSubAdmin);

    // --- User Login ---
    $selectUser = "SELECT * FROM tbl_user WHERE user_email='" . $email . "' AND user_password='" . $password . "'";
    $resUser = $Con->query($selectUser);

    // --- Teacher Login ---
    $selectTeacher = "SELECT * FROM tbl_teacher WHERE teacher_email='" . $email . "' AND teacher_password='" . $password . "'";
    $resTeacher = $Con->query($selectTeacher);

    // --- CHECK LOGIN RESULTS ---

    // Admin
    if ($dataAdmin = $resAdmin->fetch_assoc()) {
        $_SESSION['aid'] = $dataAdmin['admin_id'];
        header("location:../Admin/HomePage.php");
        exit();
    }

    // Subadmin
    else if ($dataSubAdmin = $resSubAdmin->fetch_assoc()) {

        $_SESSION['subid'] = $dataSubAdmin['subadmin_id'];
        $_SESSION['state_id'] = $dataSubAdmin['state_id'];  
        header("location:../SubAdmin/HomePage.php");
        exit();

    }

    // User
    else if ($dataUser = $resUser->fetch_assoc()) {
        $_SESSION['uid'] = $dataUser['user_id'];
        header("location:../User/HomePage.php");
        exit();
    }

    // Teacher
    else if ($dataTeacher = $resTeacher->fetch_assoc()) {
        if ($dataTeacher['teacher_status'] == 1) {
            $_SESSION['tid'] = $dataTeacher['teacher_id'];
            header("location:../Teacher/HomePage.php");
            exit();
        } else {
            echo "<script>alert('Your account is Blocked');</script>";
        }
    } else {
        echo "<script>alert('Invalid Credentials'); window.location='Login.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rhythm Waves :: Login</title>
    <script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #6d5dfc;
            --primary-light: #8a7dff;
            --primary-dark: #5a4fcf;
            --secondary: #ff7eb3;
            --text: #333344;
            --text-light: #666677;
            --background: #f8f9ff;
            --card: #ffffff;
            --border: #e1e5f2;
            --success: #4ade80;
            --error: #f87171;
            --shadow: 0 20px 40px rgba(109, 93, 252, 0.1);
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: var(--background);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            color: var(--text);
        }

        .main-container {
            background: var(--card);
            border-radius: 24px;
            box-shadow: var(--shadow);
            overflow: hidden;
            max-width: 1100px;
            width: 100%;
            display: flex;
            flex-direction: row;
            min-height: 650px;
            animation: fadeInUp 0.8s ease-out;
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

        .left-panel {
            flex: 1;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 60px 40px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .left-panel::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0) 70%);
            transform: rotate(30deg);
        }

        .logo {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }

        .logo-icon {
            font-size: 2.5rem;
            margin-right: 15px;
            filter: drop-shadow(0 4px 8px rgba(0,0,0,0.2));
        }

        .logo-text {
            font-size: 2rem;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .lottie-container {
            width: 320px;
            height: 320px;
            margin: 30px 0;
            filter: drop-shadow(0 10px 20px rgba(0,0,0,0.2));
        }

        .left-panel h1 {
            font-size: 2.5em;
            margin-bottom: 15px;
            font-weight: 700;
            text-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .left-panel p {
            font-size: 1.2em;
            opacity: 0.9;
            line-height: 1.6;
            max-width: 350px;
            margin-bottom: 30px;
        }

        .features {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
            margin-top: 20px;
        }

        .feature {
            display: flex;
            align-items: center;
            background: rgba(255,255,255,0.15);
            padding: 10px 15px;
            border-radius: 50px;
            backdrop-filter: blur(10px);
            font-size: 0.9em;
        }

        .feature i {
            margin-right: 8px;
            font-size: 1.1em;
        }

        .right-panel {
            flex: 1;
            padding: 60px 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-header {
            margin-bottom: 40px;
            text-align: center;
        }

        .form-header h2 {
            font-size: 2.2em;
            color: var(--primary);
            margin-bottom: 10px;
            font-weight: 700;
        }

        .form-header p {
            color: var(--text-light);
            font-size: 1.1em;
        }

        .form-group {
            margin-bottom: 25px;
            position: relative;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: var(--text);
            font-weight: 600;
            font-size: 0.95em;
        }

        .form-group input {
            width: 100%;
            padding: 15px 20px;
            border: 2px solid var(--border);
            border-radius: 12px;
            font-size: 1em;
            transition: all 0.3s ease;
            background: #fafbfc;
            color: var(--text);
        }

        .form-group input:focus {
            outline: none;
            border-color: var(--primary);
            background: white;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(109, 93, 252, 0.15);
        }

        .form-group.success input {
            border-color: var(--success);
        }

        .form-group.error input {
            border-color: var(--error);
        }

        .form-group .error-message {
            color: var(--error);
            font-size: 0.85em;
            margin-top: 5px;
            display: none;
        }

        .form-group.error .error-message {
            display: block;
        }

        .password-toggle {
            position: absolute;
            right: 15px;
            top: 42px;
            cursor: pointer;
            color: var(--text-light);
            transition: all 0.3s ease;
        }

        .password-toggle:hover {
            color: var(--primary);
        }

        .submit-btn {
            width: 100%;
            padding: 18px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1.1em;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
            box-shadow: 0 8px 20px rgba(109, 93, 252, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .submit-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 25px rgba(109, 93, 252, 0.4);
        }

        .submit-btn:active {
            transform: translateY(-1px);
        }

        .login-options {
            display: flex;
            justify-content: space-between;
            margin: 20px 0;
            font-size: 0.9em;
        }

        .remember-me {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--text-light);
        }

        .remember-me input {
            accent-color: var(--primary);
        }

        .forgot-password {
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .forgot-password:hover {
            color: var(--primary-dark);
            text-decoration: underline;
        }

        .register-link {
            text-align: center;
            margin-top: 25px;
            color: var(--text-light);
        }

        .register-link a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .register-link a:hover {
            color: var(--primary-dark);
            text-decoration: underline;
        }

        .user-type-selector {
            display: flex;
            gap: 10px;
            margin-bottom: 25px;
            background: #f8f9ff;
            padding: 8px;
            border-radius: 12px;
        }

        .user-type {
            flex: 1;
            text-align: center;
            padding: 12px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 500;
            color: var(--text-light);
        }

        .user-type.selected {
            background: white;
            color: var(--primary);
            box-shadow: 0 4px 12px rgba(109, 93, 252, 0.15);
        }

        .user-type i {
            display: block;
            font-size: 1.2em;
            margin-bottom: 5px;
        }

        @media (max-width: 968px) {
            .main-container {
                flex-direction: column;
                max-width: 500px;
                min-height: auto;
            }

            .left-panel {
                padding: 40px 30px;
                min-height: 300px;
            }

            .lottie-container {
                width: 200px;
                height: 200px;
            }

            .left-panel h1 {
                font-size: 2em;
            }

            .left-panel p {
                font-size: 1em;
            }

            .right-panel {
                padding: 40px 30px;
            }

            .login-options {
                flex-direction: column;
                gap: 15px;
                align-items: flex-start;
            }
        }

        @media (max-width: 480px) {
            .features {
                flex-direction: column;
                align-items: center;
            }
            
            .feature {
                width: 100%;
                justify-content: center;
            }
            
            .user-type-selector {
                flex-wrap: wrap;
            }
            
            .user-type {
                flex: 1 0 45%;
            }
        }
    </style>
</head>

<body>
    <div class="main-container">
        <div class="left-panel">
            <div class="logo">
                <div class="logo-icon">
                    <i class="fas fa-music"></i>
                </div>
                <div class="logo-text">Rhythm Waves</div>
            </div>
            <div class="lottie-container">
                <lottie-player 
                    src="https://lottie.host/6de62f7d-f0c8-4019-bef0-c36774965512/ODETMZERib.json" 
                    background="transparent" 
                    speed="1" 
                    style="width: 100%; height: 100%;" 
                    loop 
                    autoplay>
                </lottie-player>
            </div>
            <h1>Welcome Back!</h1>
            <p>Continue your musical journey with expert guidance and personalized lessons.</p>
            
            <div class="features">
                <div class="feature">
                    <i class="fas fa-guitar"></i>
                    <span>Expert Instructors</span>
                </div>
                <div class="feature">
                    <i class="fas fa-video"></i>
                    <span>Live Sessions</span>
                </div>
                <div class="feature">
                    <i class="fas fa-chart-line"></i>
                    <span>Progress Tracking</span>
                </div>
            </div>
        </div>
        
        <div class="right-panel">
            <div class="form-header">
                <h2>Sign In to Your Account</h2>
                <p>Enter your credentials to access your dashboard</p>
            </div>
            
            <form id="form1" name="form1" method="post" action="">
                
                
                <div class="form-group">
                    <label for="txt_email">Email Address</label>
                    <input type="email" name="txt_email" id="txt_email" required 
                           placeholder="Enter your email address" />
                    <div class="error-message">Please enter a valid email address</div>
                </div>

                <div class="form-group">
                    <label for="txt_password">Password</label>
                    <input type="password" name="txt_password" id="txt_password" required 
                           placeholder="Enter your password" />
                    <i class="fas fa-eye password-toggle" id="togglePassword"></i>
                    <div class="error-message">Please enter your password</div>
                </div>
                
                <div class="login-options">
                    <label class="remember-me">
                        <input type="checkbox" name="remember" id="remember">
                        <span>Remember me</span>
                    </label>
                    <a href="#" class="forgot-password">Forgot Password?</a>
                </div>

                <button type="submit" name="btn_submit" id="btn_submit" class="submit-btn">
                    <i class="fas fa-sign-in-alt"></i>
                    Sign In
                </button>
                
                <div class="register-link">
                    Don't have an account? <a href="User.php">Create Account</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Password visibility toggle
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('txt_password');
        
        togglePassword.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });
        
        // User type selection
        const userTypes = document.querySelectorAll('.user-type');
        userTypes.forEach(type => {
            type.addEventListener('click', function() {
                userTypes.forEach(t => t.classList.remove('selected'));
                this.classList.add('selected');
            });
        });
        
        // Form validation
        const form = document.getElementById('form1');
        const emailInput = document.getElementById('txt_email');
        const passwordInputField = document.getElementById('txt_password');
        
        form.addEventListener('submit', function(e) {
            let isValid = true;
            
            // Email validation
            if (!emailInput.value || !isValidEmail(emailInput.value)) {
                emailInput.closest('.form-group').classList.add('error');
                isValid = false;
            } else {
                emailInput.closest('.form-group').classList.remove('error');
            }
            
            // Password validation
            if (!passwordInputField.value) {
                passwordInputField.closest('.form-group').classList.add('error');
                isValid = false;
            } else {
                passwordInputField.closest('.form-group').classList.remove('error');
            }
            
            if (!isValid) {
                e.preventDefault();
            }
        });
        
        // Real-time validation
        emailInput.addEventListener('input', function() {
            if (this.value && isValidEmail(this.value)) {
                this.closest('.form-group').classList.remove('error');
            }
        });
        
        passwordInputField.addEventListener('input', function() {
            if (this.value) {
                this.closest('.form-group').classList.remove('error');
            }
        });
        
        function isValidEmail(email) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return emailRegex.test(email);
        }
        
        // Add focus effects
        const inputs = document.querySelectorAll('input');
        inputs.forEach(input => {
            input.addEventListener('focus', function() {
                this.parentNode.classList.add('focused');
            });
            input.addEventListener('blur', function() {
                this.parentNode.classList.remove('focused');
            });
        });
    </script>
</body>
</html>