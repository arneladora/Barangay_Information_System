<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

requireLogin();

$user_id = $_SESSION['user_id'];

$total_requests = $conn->query("SELECT COUNT(*) as count FROM document_requests WHERE user_id = $user_id")->fetch_assoc()['count'];
$pending_requests = $conn->query("SELECT COUNT(*) as count FROM document_requests WHERE user_id = $user_id AND status = 'Pending'")->fetch_assoc()['count'];
$ready_requests = $conn->query("SELECT COUNT(*) as count FROM document_requests WHERE user_id = $user_id AND status = 'Ready for Pickup'")->fetch_assoc()['count'];

$recent_requests = $conn->query("
    SELECT * FROM document_requests 
    WHERE user_id = $user_id 
    ORDER BY request_date DESC 
    LIMIT 5
");

$announcements = $conn->query("
    SELECT a.*, u.full_name
    FROM announcements a
    JOIN users u ON a.posted_by = u.id
    ORDER BY a.posted_date DESC
    LIMIT 3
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
            background: #16a085;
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
            background: #138d75;
            color: white;
        }
         .sidebar-toggle {
            display: none;
            position: fixed;
            top: 6rem;
            right: 0;
            transform: translateY(-50%);
            z-index: 1001;
            background: #16a085;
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
                    <h4><i class="bi bi-house-door"></i> Resident</h4>
                    <hr class="text-white">
                </div>
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link active" href="dashboard.php">
                            <i class="bi bi-speedometer2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="request_document.php">
                            <i class="bi bi-file-earmark-plus"></i> Request Document
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="my_requests.php">
                            <i class="bi bi-file-earmark-text"></i> My Requests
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
                    <li class="nav-item">
                        <a class="nav-link" href="profile.php">
                            <i class="bi bi-person"></i> My Profile
                        </a>
                    </li>
                    <li class="nav-item mt-3">
                        <a class="nav-link text-warning" href="../logout.php">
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
                        <span class="navbar-brand mb-0 h1">Resident Dashboard</span>
                        <span class="navbar-text">
                            <i class="bi bi-person-circle"></i> <?php echo $_SESSION['full_name']; ?>
                        </span>
                    </div>
                </nav>

                <div class="container-fluid p-4">
                    <?php displayMessage(); ?>

                    <h2 class="mb-4">Welcome, <?php echo $_SESSION['full_name']; ?>!</h2>

                    <!-- Statistics Cards -->
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <div class="card stat-card" style="border-left-color: #3498db;">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="text-muted">Total Requests</h6>
                                            <h3 class="mb-0"><?php echo $total_requests; ?></h3>
                                        </div>
                                        <i class="bi bi-file-earmark-text fs-1 text-primary"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="card stat-card" style="border-left-color: #f39c12;">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="text-muted">Pending</h6>
                                            <h3 class="mb-0"><?php echo $pending_requests; ?></h3>
                                        </div>
                                        <i class="bi bi-hourglass-split fs-1 text-warning"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="card stat-card" style="border-left-color: #27ae60;">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="text-muted">Ready for Pickup</h6>
                                            <h3 class="mb-0"><?php echo $ready_requests; ?></h3>
                                        </div>
                                        <i class="bi bi-check-circle fs-1 text-success"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Recent Requests -->
                        <div class="col-md-7">
                            <div class="card">
                                <div class="card-header bg-primary text-white">
                                    <h5 class="mb-0"><i class="bi bi-clock-history"></i> Recent Requests</h5>
                                </div>
                                <div class="card-body">
                                    <?php if ($recent_requests->num_rows > 0): ?>
                                        <div class="list-group">
                                            <?php while ($request = $recent_requests->fetch_assoc()): ?>
                                                <div class="list-group-item">
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <div>
                                                            <h6 class="mb-1"><?php echo $request['document_type']; ?></h6>
                                                            <small class="text-muted">
                                                                <?php echo date('M d, Y', strtotime($request['request_date'])); ?>
                                                            </small>
                                                        </div>
                                                        <?php echo getStatusBadge($request['status']); ?>
                                                    </div>
                                                </div>
                                            <?php endwhile; ?>
                                        </div>
                                        <div class="text-center mt-3">
                                            <a href="my_requests.php" class="btn btn-sm btn-outline-primary">View All Requests</a>
                                        </div>
                                    <?php else: ?>
                                        <p class="text-center text-muted mb-0">No requests yet</p>
                                        <div class="text-center mt-3">
                                            <a href="request_document.php" class="btn btn-primary">Request a Document</a>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <!-- Announcements -->
                        <div class="col-md-5">
                            <div class="card">
                                <div class="card-header bg-success text-white">
                                    <h5 class="mb-0"><i class="bi bi-megaphone"></i> Latest Announcements</h5>
                                </div>
                                <div class="card-body" style="max-height: 400px; overflow-y: auto;">
                                    <?php if ($announcements->num_rows > 0): ?>
                                        <?php while ($announcement = $announcements->fetch_assoc()): ?>
                                            <div class="mb-3 pb-3 border-bottom">
                                                <h6><?php echo $announcement['title']; ?></h6>
                                                <p class="small mb-1"><?php echo substr($announcement['content'], 0, 100) . '...'; ?></p>
                                                <small class="text-muted">
                                                    <?php echo date('M d, Y', strtotime($announcement['posted_date'])); ?>
                                                </small>
                                            </div>
                                        <?php endwhile; ?>
                                        <div class="text-center">
                                            <a href="announcements.php" class="btn btn-sm btn-outline-success">View All</a>
                                        </div>
                                    <?php else: ?>
                                        <p class="text-center text-muted mb-0">No announcements yet</p>
                                    <?php endif; ?>
                                </div>
                            </div>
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