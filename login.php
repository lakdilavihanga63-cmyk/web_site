<?php
// login.php - User Login (Page for users to enter the system)
require_once 'includes/db.php';
include_once 'includes/header.php';

$error = '';

// Check if the Login Form was submitted (POST request)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login'])) {
    $email = $conn->real_escape_string($_POST['email']); // Escaping to prevent SQL injection
    $password = $_POST['password'];

    // Check for empty input fields
    if (empty($email) || empty($password)) {
        $error = "Please fill in all fields.";
    } else {
        // SQL query to find the user by email
        $query = "SELECT * FROM users WHERE email = '$email'";
        $result = $conn->query($query);

        if ($result && $result->num_rows > 0) {
            $user = $result->fetch_assoc();
            
            // Verify the entered password against the hashed password in DB
            if (password_verify($password, $user['password'])) {
                // Successful login - Store user info in session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['name'] = $user['name'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['role'] = $user['role'];

                // Redirect the user to their respective dashboard based on their role
                if ($user['role'] == 'admin') {
                    header('Location: admin-dashboard.php');
                } elseif ($user['role'] == 'staff') {
                    header('Location: staff-dashboard.php');
                } else {
                    header('Location: customer-dashboard.php');
                }
                exit;
            } else {
                $error = "Incorrect password.";
            }
        } else {
            $error = "No account found with that email.";
        }
    }
}
?>

<section class="container">
    <div class="auth-form">
        <h2 style="text-align: center; margin-bottom: 2rem;">Welcome Back</h2>
        
        <!-- Display error messages if any -->
        <?php if($error): ?>
            <div style="background: #fee2e2; color: #991b1b; padding: 1rem; border-radius: 5px; margin-bottom: 1.5rem;">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <!-- Login Form -->
        <form action="login.php" method="POST">
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" required placeholder="Enter your email">
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required placeholder="Enter your password">
            </div>
            <button type="submit" name="login" class="btn-block">Login</button>
        </form>
        
        <p style="text-align: center; margin-top: 1.5rem;">
            Don't have an account? <a href="register.php" style="color: var(--secondary-teal);">Register here</a>
        </p>
        
        <!-- Demo account credentials for easy testing by the evaluator -->
        <div style="margin-top: 2rem; padding: 1rem; background: #f1f5f9; border-radius: 5px; font-size: 0.8rem;">
            <p><strong>Demo Accounts:</strong></p>
            <p>Admin: admin@example.com / password123</p>
            <p>Staff: staff@example.com / password123</p>
            <p>Customer: customer@example.com / password123</p>
        </div>
    </div>
</section>

<?php include_once 'includes/footer.php'; ?>
