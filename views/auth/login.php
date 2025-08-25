<?php
// Start the session if you need to use session variables for error or success messages
session_start();

unset($_SESSION['user']);

// Fetch error and success parameters from the URL (using GET method)
$error = isset($_GET['error']) ? $_GET['error'] : null;
$success = isset($_GET['success']) ? $_GET['success'] : null;

$username = isset($_COOKIE['username']) ? $_COOKIE['username'] : '';
$password = isset($_COOKIE['password']) ? $_COOKIE['password'] : '';

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <!-- CSS -->
    <link rel="stylesheet" href="../../assets/css/loginAndSignup.css">
    <link rel="icon" type="image/png" href="../../assets/images/logo3.png" />

    <!-- JavaScript -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="../../assets/js/showPassword.js"></script>
    <script src="/assets/js/blockInspect.js"></script>
</head>

<body>
    <section class="container forms">
        <div class="form login">
            <div class="form-content">
                <header>Login</header>

                <!-- Error message -->
                <?php if ($error !== null && $error === "1"): ?>
                    <div class="form-link">
                        <span style="color:red">Login error! Invalid username or password</span>
                    </div>
                <?php endif; ?>

                <?php if (isset($_GET['error']) && $_GET['error'] === "too_many_attempts") { ?>
                    <div class="form-link">
                        <span style="color:red">Too many login attempts. Please try again later.</span>
                    </div>
                <?php } else if (isset($_SESSION['login_attempts']) && $_SESSION['login_attempts'] != 0) { ?>
                    <div class="form-link">
                        <span style="color:red"><?php echo (3 - $_SESSION['login_attempts']) ?> Login attempts left</span>
                    </div>
                <?php } ?>

                <!-- Success message -->
                <?php if ($success !== null && $success === "1"): ?>
                    <div class="form-link">
                        <span style="color:greenyellow">Account created successfully!</span>
                    </div>
                <?php endif; ?>

                <form action="../../controllers/loginController.php" method="post">
                    <div class="field input-field">
                        <input type="text" placeholder="Username" class="input" name="username" id="username" value="<?php echo htmlspecialchars($username); ?>">
                    </div>

                    <div class="field input-field">
                        <input type="password" placeholder="Password" class="password" name="password" id="password" value="<?php echo htmlspecialchars($password); ?>">
                    </div>

                    <div>
                        <input type="checkbox" id="showPassword">
                        <label for="showPassword">Show Password</label>
                    </div>
                    <div>
                        <input type="checkbox" id="rememberMe" name="remember_me" value="remember" <?php echo isset($_COOKIE['username']) ? 'checked' : ''; ?>>
                        <label for="rememberMe">Remember Me</label>
                    </div>

                    <div class="form-link">
                        <a href="/views/auth/forgotPassword.php" class="forgot-pass">Forgot password?</a>
                    </div>

                    <div class="form-link">
                        <a href="/" class="back-main">Back to Main Page</a>
                    </div>

                    <div class="field button-field">
                        <button>Login</button>
                    </div>
                </form>

                <div class="form-link">
                    <span>Don't have an account? <a href="verify_gmail.php" class="link signup-link">Signup</a></span>
                </div>

            </div>
        </div>
    </section>
</body>

</html>