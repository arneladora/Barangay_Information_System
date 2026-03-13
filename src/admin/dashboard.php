<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

requireAdmin();

$total_residents = $conn->query("SELECT COUNT(*) as count FROM users WHERE role = 'resident'")->fetch_assoc()['count'];
$pending_requests = $conn->query("SELECT COUNT(*) as count FROM document_requests WHERE status = 'Pending'")->fetch_assoc()['count'];
$total_announcements = $conn->query("SELECT COUNT(*) as count FROM announcements")->fetch_assoc()['count'];
$total_documents = $conn->query("SELECT COUNT(*) as count FROM document_requests")->fetch_assoc()['count'];
$unpaid_requests = $conn->query("SELECT COUNT(*) as count FROM document_requests WHERE payment_status = 'Unpaid' AND price > 0")->fetch_assoc()['count'];

$recent_requests = $conn->query("
    SELECT dr.*, u.full_name 
    FROM document_requests dr 
    JOIN users u ON dr.user_id = u.id 
    ORDER BY dr.request_date DESC 
    LIMIT 5
");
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
        .stat-card {
            border-left: 4px solid;
            transition: transform 0.2s;
        }
        .stat-card:hover {
            transform: translateY(-5px);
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
                        <a class="nav-link active" href="dashboard.php">
                            <i class="bi bi-speedometer2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="residents.php">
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
                        <span class="navbar-brand mb-0 h1">Admin Dashboard</span>
                        <span class="navbar-text">
                            <i class="bi bi-person-circle"></i> <?php echo $_SESSION['full_name']; ?>
                        </span>
                    </div>
                </nav>

                <div class="container-fluid p-4">
                    <?php displayMessage(); ?>

                    <h2 class="mb-4">Dashboard Overview</h2>

                    <!-- Statistics Cards -->
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="card stat-card" style="border-left-color: #3498db;">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="text-muted">Total Residents</h6>
                                            <h3 class="mb-0"><?php echo $total_residents; ?></h3>
                                        </div>
                                        <i class="bi bi-people fs-1 text-primary"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="card stat-card" style="border-left-color: #f39c12;">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="text-muted">Pending Requests</h6>
                                            <h3 class="mb-0"><?php echo $pending_requests; ?></h3>
                                        </div>
                                        <i class="bi bi-hourglass-split fs-1 text-warning"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="card stat-card" style="border-left-color: #27ae60;">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="text-muted">Total Documents</h6>
                                            <h3 class="mb-0"><?php echo $total_documents; ?></h3>
                                        </div>
                                        <i class="bi bi-file-earmark-text fs-1 text-success"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="card stat-card" style="border-left-color: #e74c3c;">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="text-muted">Unpaid Documents</h6>
                                            <h3 class="mb-0"><?php echo $unpaid_requests; ?></h3>
                                        </div>
                                        <i class="bi bi-cash-coin fs-1 text-danger"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Requests -->
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0"><i class="bi bi-clock-history"></i> Recent Document Requests</h5>
                        </div>
                        <div class="card-body">
                            <?php if ($recent_requests->num_rows > 0): ?>
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Resident</th>
                                                <th>Document Type</th>
                                                <th>Price</th>
                                                <th>Payment</th>
                                                <th>Request Date</th>
                                                <th>Status</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php while ($row = $recent_requests->fetch_assoc()): ?>
                                                <tr>
                                                    <td><?php echo $row['id']; ?></td>
                                                    <td><?php echo $row['full_name']; ?></td>
                                                    <td><?php echo $row['document_type']; ?></td>
                                                    <td>
                                                        <?php if ($row['price'] > 0): ?>
                                                            ₱<?php echo number_format($row['price'], 2); ?>
                                                        <?php else: ?>
                                                            <span class="text-muted">Free</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <?php 
                                                        $paymentBadges = [
                                                            'Unpaid' => 'bg-danger',
                                                            'Paid' => 'bg-success',
                                                            'Waived' => 'bg-info'
                                                        ];
                                                        $paymentClass = $paymentBadges[$row['payment_status']] ?? 'bg-secondary';
                                                        ?>
                                                        <span class="badge <?php echo $paymentClass; ?>"><?php echo $row['payment_status']; ?></span>
                                                    </td>
                                                    <td><?php echo date('M d, Y', strtotime($row['request_date'])); ?></td>
                                                    <td><?php echo getStatusBadge($row['status']); ?></td>
                                                    <td>
                                                        <a href="document_requests.php" class="btn btn-sm btn-primary">
                                                            <i class="bi bi-eye"></i> View
                                                        </a>
                                                    </td>
                                                </tr>
                                            <?php endwhile; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php else: ?>
                                <p class="text-muted text-center mb-0">No recent requests</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('active');
            document.querySelector('.sidebar-overlay').classList.toggle('active');
        }

        let scrollTimer;
        const toggleBtn = document.querySelector('.sidebar-toggle');
        
        window.addEventListener('scroll', function() {
            if (window.innerWidth <= 768) {
                toggleBtn.classList.add('show');
                
                clearTimeout(scrollTimer);
                
                scrollTimer = setTimeout(function() {
                    toggleBtn.classList.remove('show');
                }, 2000);
            }
        });
    </script>
</body>
</html>