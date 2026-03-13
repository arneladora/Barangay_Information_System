<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

requireAdmin();

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM users WHERE id = $id AND role = 'resident'");
    redirectWithMessage('residents.php', 'Resident deleted successfully');
}

$residents = $conn->query("
    SELECT u.*, r.address, r.contact_number, r.birthdate, r.gender, r.civil_status, r.occupation
    FROM users u
    LEFT JOIN residents r ON u.id = r.user_id
    WHERE u.role = 'resident'
    ORDER BY u.created_at DESC
");

$residents_array = [];
if ($residents->num_rows > 0) {
    while ($row = $residents->fetch_assoc()) {
        $residents_array[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barangay Information System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body {
            overflow-x: hidden;
        }
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: 250px;
            background: #2c3e50;
            overflow-y: auto;
            z-index: 1000;
            transition: transform 0.3s ease;
        }
        .main-content {
            margin-left: 250px;
            min-height: 100vh;
            transition: margin-left 0.3s ease;
        }
        .nav-link {
            color: #ecf0f1;
            transition: all 0.3s;
        }
        .nav-link:hover, .nav-link.active {
            background: #34495e;
            color: white;
        }
        .sidebar-toggle {
            display: none;
            position: fixed;
            top: 6rem;
            right: 0;
            transform: translateY(-50%);
            z-index: 1001;
            background: #2c3e50;
            color: white;
            border: none;
            padding: 15px 10px;
            border-radius: 5px 0 0 5px;
            cursor: pointer;
            box-shadow: -2px 0 5px rgba(0,0,0,0.2);
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        .sidebar-toggle.show {
            opacity: 1;
        }
        .sidebar-toggle i {
            display: block;
        }
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 999;
        }
        
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.active {
                transform: translateX(0);
            }
            .main-content {
                margin-left: 0;
            }
            .sidebar-toggle {
                display: block;
            }
            .sidebar-overlay.active {
                display: block;
            }
            .stat-card {
                margin-bottom: 1rem;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar Toggle Button -->
    <button class="sidebar-toggle" onclick="toggleSidebar()">
        <i class="bi bi-list"></i>
    </button>

    <!-- Sidebar Overlay -->
    <div class="sidebar-overlay" onclick="toggleSidebar()"></div>

    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="px-0">
                <div class="p-3 text-white">
                    <h4><i class="bi bi-buildings"></i> Admin</h4>
                    <hr class="text-white">
                </div>
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link" href="dashboard.php">
                            <i class="bi bi-speedometer2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="residents.php">
                            <i class="bi bi-people"></i> Residents
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="document_requests.php">
                            <i class="bi bi-file-earmark-text"></i> Document Requests
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="announcements.php">
                            <i class="bi bi-megaphone"></i> Announcements
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="officials.php">
                            <i class="bi bi-person-badge"></i> Barangay Officials
                        </a>
                    </li>
                    <li class="nav-item mt-3">
                        <a class="nav-link text-danger" href="../logout.php">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </a>
                    </li>
                </ul>
            </div>
        </div>


        <!-- Main Content -->
        <div class="main-content">
            <div class="col-md-12">
                <nav class="navbar navbar-light bg-light">
                    <div class="container-fluid">
                        <span class="navbar-brand mb-0 h1">Resident Management</span>
                        <span class="navbar-text">
                            <i class="bi bi-person-circle"></i> <?php echo $_SESSION['full_name']; ?>
                        </span>
                    </div>
                </nav>

                <div class="container-fluid p-4">
                    <?php displayMessage(); ?>

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h2>Registered Residents</h2>
                    </div>

                    <div class="card">
                        <div class="card-body">
                            <?php if (count($residents_array) > 0): ?>
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Full Name</th>
                                                <th>Email</th>
                                                <th>Address</th>
                                                <th>Contact</th>
                                                <th>Gender</th>
                                                <th>Registered</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($residents_array as $resident): ?>
                                                <tr>
                                                    <td><?php echo $resident['id']; ?></td>
                                                    <td><?php echo $resident['full_name']; ?></td>
                                                    <td><?php echo $resident['email']; ?></td>
                                                    <td><?php echo $resident['address'] ?? 'N/A'; ?></td>
                                                    <td><?php echo $resident['contact_number'] ?? 'N/A'; ?></td>
                                                    <td><?php echo $resident['gender'] ?? 'N/A'; ?></td>
                                                    <td><?php echo date('M d, Y', strtotime($resident['created_at'])); ?></td>
                                                    <td>
                                                        <button type="button" class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#viewModal<?php echo $resident['id']; ?>">
                                                            <i class="bi bi-eye"></i>
                                                        </button>
                                                        <a href="?delete=<?php echo $resident['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this resident?')">
                                                            <i class="bi bi-trash"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php else: ?>
                                <div class="text-center py-5">
                                    <i class="bi bi-people display-1 text-muted"></i>
                                    <h4 class="mt-3">No Residents Found</h4>
                                    <p class="text-muted">No residents have registered yet.</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- View Modals -->
    <?php foreach ($residents_array as $resident): ?>
        <div class="modal fade" id="viewModal<?php echo $resident['id']; ?>" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Resident Details</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <table class="table table-borderless">
                            <tr>
                                <th width="40%">Full Name:</th>
                                <td><?php echo $resident['full_name']; ?></td>
                            </tr>
                            <tr>
                                <th>Username:</th>
                                <td><?php echo $resident['username']; ?></td>
                            </tr>
                            <tr>
                                <th>Email:</th>
                                <td><?php echo $resident['email']; ?></td>
                            </tr>
                            <tr>
                                <th>Address:</th>
                                <td><?php echo $resident['address'] ?? 'N/A'; ?></td>
                            </tr>
                            <tr>
                                <th>Contact:</th>
                                <td><?php echo $resident['contact_number'] ?? 'N/A'; ?></td>
                            </tr>
                            <tr>
                                <th>Birthdate:</th>
                                <td><?php echo $resident['birthdate'] ? date('M d, Y', strtotime($resident['birthdate'])) : 'N/A'; ?></td>
                            </tr>
                            <tr>
                                <th>Gender:</th>
                                <td><?php echo $resident['gender'] ?? 'N/A'; ?></td>
                            </tr>
                            <tr>
                                <th>Civil Status:</th>
                                <td><?php echo $resident['civil_status'] ?? 'N/A'; ?></td>
                            </tr>
                            <tr>
                                <th>Occupation:</th>
                                <td><?php echo $resident['occupation'] ?? 'N/A'; ?></td>
                            </tr>
                            <tr>
                                <th>Registered:</th>
                                <td><?php echo date('F d, Y h:i A', strtotime($resident['created_at'])); ?></td>
                            </tr>
                        </table>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>