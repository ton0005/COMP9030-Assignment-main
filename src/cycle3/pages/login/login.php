<?php
ob_start(); // start output buffering
require_once "../../inc/dbconn.inc.php";
require_once "../../inc/session.inc.php";

if (!isset($conn) || !$conn) {
    die("<p style='color:red;'>Database connection failed. Please check your configuration.</p>");
}

// Initialize error
$error_message = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    $statement = mysqli_stmt_init($conn);

    $sql = "
        SELECT u.id, u.email, u.full_name, u.is_admin, u.request_artist_role, u.avatar_url,
               a.request_status
        FROM users u
        LEFT JOIN artists a ON u.id = a.id
        WHERE u.email = ? AND u.password_hash = SHA2(?, 256)
        LIMIT 1
    ";

    if (mysqli_stmt_prepare($statement, $sql)) {
        mysqli_stmt_bind_param($statement, "ss", $email, $password);

        if (mysqli_stmt_execute($statement)) {
            $result = mysqli_stmt_get_result($statement);

            // Debug: log number of rows returned
            echo "<script>console.log('SQL executed, rows returned: " . mysqli_num_rows($result) . "');</script>";

            if (mysqli_num_rows($result) === 1) {
                $user = mysqli_fetch_assoc($result);

                // Debug: log fetched user data
                $user_json = json_encode($user);
                echo "<script>console.log('Fetched user:', $user_json);</script>";

                $_SESSION['loggedIn'] = true;
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['full_name'] = $user['full_name'];
                $_SESSION['avatar_url'] = $user['avatar_url'] ?? null;

                $role = 'user'; // default for everyone

                if (!empty($user['is_admin'])) {
                    $role = 'admin';
                } elseif (!empty($user['request_artist_role']) && ($user['request_status'] ?? '') === 'approved') {
                    $role = 'artist';
                }

                $_SESSION['role'] = $role;

                // Debug: log role assignment
                echo "<script>console.log('Assigned role:', '" . $role . "');</script>";

                mysqli_stmt_close($statement);
                mysqli_close($conn);

                // Check for redirect parameter
                $redirect = $_GET['redirect'] ?? '../../index.php';
                // Sanitize redirect to prevent open redirect vulnerabilities
                if (!empty($redirect) && strpos($redirect, '../') === 0) {
                    $redirectUrl = $redirect;
                } else {
                    $redirectUrl = '../../index.php';
                }

                echo "<script>console.log('Redirecting to " . addslashes($redirectUrl) . "');</script>";
                header("Location: " . $redirectUrl);
                exit();
            } else {
                $error_message = "Invalid email or password";
                echo "<script>console.log('No matching user found.');</script>";
            }
        } else {
            $error_message = "Database query failed";
            echo "<script>console.log('Statement execution failed.');</script>";
        }

        mysqli_stmt_close($statement);
    } else {
        $error_message = "Failed to prepare statement";
        echo "<script>console.log('Statement preparation failed.');</script>";
    }
}

if (isset($conn)) {
    mysqli_close($conn);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login</title>
    <link rel="stylesheet" href="../../shared/css/variables.css" />
    <link rel="stylesheet" href="../../shared/css/reset.css" />
    <link rel="stylesheet" href="../../shared/css/typography.css" />
    <link rel="stylesheet" href="../../shared/css/utilities.css" />
    <link rel="stylesheet" href="./login.css" />
</head>

<body class="login-body">
    <main class="login-page">
        <div class="image-container">
            <img src="../../shared/assets/logo.webp" alt="Indigenous Art Atlas Logo" class="responsive-image">
        </div>
        <h1>Welcome Back</h1>
        <p class="text-small">Please enter your credentials to continue.</p>

        <form id="login-form" method="POST" action="">
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="Enter email" required />
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <div class="form-group password-wrapper">
                    <div class="password-input">
                        <input type="password" id="password" name="password" placeholder="Enter password" required />
                        <button type="button" class="toggle-password" data-target="password" aria-label="Toggle password visibility">
                            <!-- default: eye icon -->
                            <svg class="icon-eye" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                <circle cx="12" cy="12" r="3" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Forgot Password -->
            <p class="text-small forgot-password">
                <a href="../reset-password/reset-password.php">Forgot Password?</a>
            </p>

            <button type="submit" class="btn btn-primary login-btn">Login</button>
        </form>

        <?php if (isset($error_message)): ?>
            <div id="login-error" class="error-msg"><?php echo htmlspecialchars($error_message); ?></div>
        <?php endif; ?>

        <p class="text-small" style="margin-top:16px;">
            Don't have an account?
            <a href="../register/register.php">Register here</a>
        </p>
    </main>

    <script type="module" src="./login.js"></script>
</body>

</html>

<?php ob_end_flush(); // send any remaining output
?>

<!-- #-# START COMMENT BLOCK #-#
AI Tool used
dima0050's Link 3
Provided translation of ideas into code
#-# END COMMENT BLOCK #-# -->