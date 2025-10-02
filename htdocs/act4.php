<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Items Management</title>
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
        }

        /* --- Table Specific Styles --- */
        .table {
            margin-top: 15px;
        }
        .table thead th {
            background-color: var(--primary-color); /* Teal header */
            color: white;
            font-weight: 600;
            vertical-align: middle;
            border: none;
            text-align: left;
            padding: 12px 15px;
        }
        .table tbody td {
            text-align: left;
            vertical-align: middle;
            padding: 12px 15px;
        }
        .table tbody tr:hover {
            background-color: #f7f9fb; /* Light hover effect */
        }
        .table-bordered th, .table-bordered td {
            border-color: #e9ecef !important;
        }
        .btn-action {
            padding: 5px 10px;
            font-size: 0.85rem;
            border-radius: 6px;
            transition: all 0.2s;
        }
        /* Style for the Add Item button */
        .btn-primary-custom {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            font-weight: 600;
            padding: 10px 20px;
            border-radius: 8px;
        }
        .btn-primary-custom:hover {
            background-color: #138496;
            border-color: #138496;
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
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1>Items Inventory</h1>
                <!-- Add Item Button -->
                <button class="btn btn-primary-custom"><i class="fas fa-plus mr-2"></i> Add New Item</button>
            </div>

            <!-- Items Table: ID, Name, Action (Edit/Delete) -->
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th style="width: 10%;">ID</th>
                            <th style="width: 60%;">Name</th>
                            <th style="width: 30%;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Example Item 1 -->
                        <tr>
                            <td>101</td>
                            <td class="font-weight-bold">sample1</td>
                            <td>
                                <button class="btn btn-sm btn-warning btn-action mr-2"><i class="fas fa-edit"></i> Edit</button>
                                <button class="btn btn-sm btn-danger btn-action"><i class="fas fa-trash-alt"></i> Delete</button>
                            </td>
                        </tr>
                        <!-- Example Item 2 -->
                        <tr>
                            <td>102</td>
                            <td class="font-weight-bold">sample2</td>
                            <td>
                                <button class="btn btn-sm btn-warning btn-action mr-2"><i class="fas fa-edit"></i> Edit</button>
                                <button class="btn btn-sm btn-danger btn-action"><i class="fas fa-trash-alt"></i> Delete</button>
                            </td>
                        </tr>
                        <!-- Example Item 3 -->
                        <tr>
                            <td>103</td>
                            <td class="font-weight-bold">sample3</td>
                            <td>
                                <button class="btn btn-sm btn-warning btn-action mr-2"><i class="fas fa-edit"></i> Edit</button>
                                <button class="btn btn-sm btn-danger btn-action"><i class="fas fa-trash-alt"></i> Delete</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Bootstrap 4.5.2 JS and dependencies -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
