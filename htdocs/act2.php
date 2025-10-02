<?php
// PHP logic for handling registration (Placeholder)

// Note: In a real application, you would handle database connection, 
// input validation (sanitization and checking), password hashing, 
// and inserting the user data into a database here.

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and collect form data
    $first_name = filter_input(INPUT_POST, 'first_name', FILTER_SANITIZE_STRING);
    $last_name  = filter_input(INPUT_POST, 'last_name', FILTER_SANITIZE_STRING);
    $username   = filter_input(INPUT_POST, 'username', FILTER_SANITIZE_STRING);
    $password   = $_POST['password']; // Password handling (would be hashed in production)

    // Simple placeholder logic for a successful registration message
    if ($first_name && $last_name && $username && $password) {
        // In a real scenario: hash the password, check for existing username, save to DB.
        // $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        $message = "<div class='alert alert-success text-center' role='alert'>
                        Registration successful for **" . htmlspecialchars($username) . "**! You can now log in.
                    </div>";
    } else {
         $message = "<div class='alert alert-danger text-center' role='alert'>
                        Please fill out all fields.
                    </div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modern User Registration</title>
    
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            /* Light gray background for contrast */
            background-color: #f0f2f5;
            font-family: 'Poppins', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .register-container {
            max-width: 500px;
            width: 100%;
            padding: 40px;
            background-color: white;
            border-radius: 15px; /* Softer, larger rounded corners */
            /* Modern, slightly darker shadow */
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15); 
        }
        .register-container h2 {
            text-align: center;
            margin-bottom: 35px;
            font-size: 32px;
            font-weight: 700;
            color: #343a40; 
        }
        .register-container p.subtitle {
            text-align: center;
            margin-top: -20px;
            margin-bottom: 30px;
            color: #6c757d;
        }
        .register-container label {
            font-weight: 600; /* Bolder label text */
            color: #495057; 
        }
        .form-control {
            border-radius: 8px; /* Rounded input fields */
            padding: 12px 15px;
            font-size: 16px;
            border: 1px solid #ced4da;
            transition: border-color 0.3s, box-shadow 0.3s;
        }
        .form-control:focus {
            border-color: #17a2b8; /* A nice teal color for focus */
            box-shadow: 0 0 0 0.2rem rgba(23, 162, 184, 0.25);
        }
        /* Style for the Name fields to appear side-by-side */
        .name-row {
            display: flex;
            gap: 15px; /* Space between the two name inputs */
        }
        .name-row .form-group {
            flex: 1;
        }
        .register-button {
            width: 100%;
            padding: 14px; /* Slightly larger button */
            font-size: 18px;
            font-weight: 600;
            background-color: #17a2b8; /* Teal color for action */
            border: none;
            border-radius: 8px;
            transition: background-color 0.3s ease;
            margin-top: 15px;
        }
        .register-button:hover {
            background-color: #138496;
        }
    </style>
</head>
<body>

    <div class="register-container">
        <h2>Create an Account</h2>
        <p class="subtitle">Join us and start your journey!</p>
        
        <?php echo $message; // Display the registration message ?>

        <form action="register.php" method="POST">
            <div class="name-row">
                <div class="form-group">
                    <label for="first_name">First Name</label>
                    <input type="text" class="form-control" id="first_name" name="first_name" placeholder="Enter your first name" required>
                </div>
                <div class="form-group">
                    <label for="last_name">Last Name</label>
                    <input type="text" class="form-control" id="last_name" name="last_name" placeholder="Enter your last name" required>
                </div>
            </div>
            
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" class="form-control" id="username" name="username" placeholder="Choose a unique username" required>
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" class="form-control" id="password" name="password" placeholder="Create a strong password" required>
            </div>
            
            <button type="submit" class="btn btn-primary register-button">Register</button>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>