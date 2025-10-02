<?php
session_start();

// Updated to Username and set a teal color for success messages
$valid_username = "user123"; 
$valid_password = "password123"; 

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username === $valid_username && $password === $valid_password) {
        
        $_SESSION['logged_in'] = true;
        $_SESSION['username'] = $username;
        // Success message using Bootstrap alert and the teal color scheme
        $message = "<div class='alert alert-success text-center' role='alert' style='background-color: #e6f7ff; color: #17a2b8; border-color: #b3e6ff;'>
                        Login successful! Welcome, **" . htmlspecialchars($username) . "**!
                    </div>";
    } else {
        // Error message using Bootstrap alert
        $message = "<div class='alert alert-danger text-center' role='alert' style='background-color: #f8d7da; color: #721c24; border-color: #f5c6cb;'>
                        Invalid username or password!
                    </div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modern User Login</title>
    
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            /* Light gray background for contrast (Same as registration) */
            background-color: #f0f2f5;
            font-family: 'Poppins', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .login-container {
            max-width: 400px; /* Kept it slightly smaller than the Register form */
            width: 100%;
            padding: 40px;
            background-color: white;
            border-radius: 15px; /* Consistent soft rounded corners */
            /* Consistent shadow */
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15); 
        }
        .login-container h2 {
            text-align: center;
            margin-bottom: 5px;
            font-size: 32px;
            font-weight: 700;
            color: #343a40; 
        }
        .login-container p.subtitle {
            text-align: center;
            margin-bottom: 30px;
            color: #6c757d;
        }
        .login-container label {
            font-weight: 600; /* Bolder label text */
            color: #495057; 
        }
        .form-control {
            border-radius: 8px; /* Consistent rounded input fields */
            padding: 12px 15px;
            font-size: 16px;
            border: 1px solid #ced4da;
        }
        .form-control:focus {
            border-color: #17a2b8; /* Consistent Teal focus color */
            box-shadow: 0 0 0 0.2rem rgba(23, 162, 184, 0.25);
        }
        .login-button {
            width: 100%;
            padding: 14px;
            font-size: 18px;
            font-weight: 600;
            background-color: #17a2b8; /* Consistent Teal button color */
            border: none;
            border-radius: 8px;
            transition: background-color 0.3s ease;
            margin-top: 15px;
        }
        .login-button:hover {
            background-color: #138496;
        }
        .alert {
            margin-bottom: 25px;
            padding: 15px;
            border-radius: 8px;
        }
    </style>
</head>
<body>

    <div class="login-container">
        <h2>Welcome Back</h2>
        <p class="subtitle">Sign in to continue</p>

        <?php echo $message; // Display the login message ?>
        
        <form action="login.php" method="POST">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" class="form-control" id="username" name="username" placeholder="Enter your username" required>
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" class="form-control" id="password" name="password" placeholder="Enter your password" required>
            </div>
            
            <button type="submit" class="btn btn-primary login-button">Login</button>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>