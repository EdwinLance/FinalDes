<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Existing Item</title>
    <!-- Bootstrap 4.5.2 CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <!-- Google Font (Poppins) for modern feel -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #17a2b8; /* Consistent Teal color */
            --secondary-color: #f0f2f5; /* Light Gray background */
            --text-color: #343a40;
        }
        body {
            /* Consistent light gray background and Poppins font */
            background-color: var(--secondary-color);
            font-family: 'Poppins', sans-serif;
            color: var(--text-color);
            min-height: 100vh;
        }
        
        /* --- Navbar Styles (Consistent with Dashboard) --- */
        .navbar {
            background-color: white !important;
            border-bottom: 1px solid #dee2e6;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            margin-bottom: 30px;
        }
        .navbar-brand {
            font-weight: 700;
            color: var(--primary-color) !important;
            font-size: 24px;
        }
        .nav-link {
            font-weight: 600;
            color: var(--text-color) !important;
            transition: color 0.2s;
        }
        /* Keep 'Items' or similar active to show context */
        .nav-item.active .nav-link {
            color: var(--primary-color) !important;
            border-bottom: 2px solid var(--primary-color);
        }
        .nav-link:hover {
            color: var(--primary-color) !important;
        }

        /* --- Content Area Styles --- */
        .content {
            padding: 30px; 
            background-color: white;
            border-radius: 10px; 
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1); 
        }
        .content h1 {
            font-size: 28px;
            font-weight: 700;
            color: var(--text-color);
            margin-bottom: 30px; /* Added spacing below title */
        }
        
        /* Style for the Update button (using custom primary style) */
        .btn-primary-custom {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            font-weight: 600;
            padding: 10px 20px;
            border-radius: 8px;
            transition: background-color 0.2s, border-color 0.2s;
        }
        .btn-primary-custom:hover {
            background-color: #138496;
            border-color: #138496;
        }
        /* Ensure focus styling remains clean */
        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(23, 162, 184, 0.25);
        }
    </style>
</head>
<body>

    <!-- Navbar: Dashboard, Items, Logout -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="#">Dashboard</a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" 
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#"><i class="fas fa-tachometer-alt mr-1"></i> Dashboard</a>
                    </li>
                    <li class="nav-item active">
                        <a class="nav-link" href="#"><i class="fas fa-box-open mr-1"></i> Items</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-outline-danger btn-sm" href="#"><i class="fas fa-sign-out-alt"></i> Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container">
        <div class="content">
            <h1>Edit Item</h1>
            
            <!-- Simple Form for Item Name Input -->
            <form>
                <div class="form-group">
                    <label for="itemName" style="font-weight: 600;">Item Name</label>
                    <input 
                        type="text" 
                        class="form-control" 
                        id="itemName" 
                        placeholder="Enter item name"
                        required 
                    />
                    <!-- Update button with custom styling -->
                    <button type="submit" class="btn btn-primary-custom mt-4">
                        <i class="fas fa-pen-square mr-2"></i> Update Item
                    </button>
                    <!-- Optional: Cancel button to return to table -->
                    <a href="#" class="btn btn-outline-secondary mt-4 ml-2" style="border-radius: 8px; padding: 10px 20px;">Cancel</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Bootstrap 4.5.2 JS and dependencies -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
