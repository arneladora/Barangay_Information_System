<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

requireLogin();

$user_id = $_SESSION['user_id'];

$requests = $conn->query("
    SELECT * FROM document_requests 
    WHERE user_id = $user_id 
    ORDER BY request_date DESC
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
        .timeline {
            position: relative;
            padding: 20px 0;
        }
        .timeline-item {
            padding-left: 40px;
            position: relative;
            padding-bottom: 20px;
        }
        .timeline-item:before {
            content: '';
            position: absolute;
            left: 10px;
            top: 5px;
            width: 2px;
            height: 100%;
            background: #e0e0e0;
        }
        .timeline-item:last-child:before {
            display: none;
        }
        .timeline-marker {
            position: absolute;
            left: 0;
            top: 0;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: #16a085;
            border: 3px solid white;
            box-shadow: 0 0 0 2px #16a085;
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
                        <a class="nav-link" href="dashboard.php">
                            <i class="bi bi-speedometer2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="request_document.php">
                            <i class="bi bi-file-earmark-plus"></i> Request Document
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="my_requests.php">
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
                        <span class="navbar-brand mb-0 h1">My Document Requests</span>
                        <span class="navbar-text">
                            <i class="bi bi-person-circle"></i> <?php echo $_SESSION['full_name']; ?>
                        </span>
                    </div>
                </nav>

                <div class="container-fluid p-4">
                    <?php displayMessage(); ?>

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h2>My Requests</h2>
                        <a href="request_document.php" class="btn btn-primary">
                            <i class="bi bi-plus-circle"></i> New Request
                        </a>
                    </div>

                    <?php if ($requests->num_rows > 0): ?>
                        <div class="row">
                            <?php while ($request = $requests->fetch_assoc()): ?>
                                <div class="col-md-12 mb-3">
                                    <div class="card">
                                        <div class="card-header d-flex justify-content-between align-items-center">
                                            <h5 class="mb-0">
                                                <i class="bi bi-file-earmark-text"></i>
                                                <?php echo $request['document_type']; ?>
                                            </h5>
                                            <div>
                                                <?php echo getStatusBadge($request['status']); ?>
                                                <?php 
                                                $paymentBadges = [
                                                    'Unpaid' => 'bg-danger',
                                                    'Paid' => 'bg-success',
                                                    'Waived' => 'bg-info'
                                                ];
                                                $paymentClass = $paymentBadges[$request['payment_status']] ?? 'bg-secondary';
                                                ?>
                                                <span class="badge <?php echo $paymentClass; ?> ms-2"><?php echo $request['payment_status']; ?></span>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-8">
                                                    <h6>Purpose:</h6>
                                                    <p><?php echo nl2br($request['purpose']); ?></p>
                                                    
                                                    <?php if ($request['notes']): ?>
                                                        <h6>Admin Notes:</h6>
                                                        <div class="alert alert-info">
                                                            <i class="bi bi-info-circle"></i>
                                                            <?php echo nl2br($request['notes']); ?>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="timeline">
                                                        <div class="timeline-item">
                                                            <div class="timeline-marker"></div>
                                                            <small class="text-muted">Requested</small>
                                                            <p class="mb-0"><?php echo date('M d, Y h:i A', strtotime($request['request_date'])); ?></p>
                                                        </div>
                                                        
                                                        <?php if ($request['processed_date']): ?>
                                                        <div class="timeline-item">
                                                            <div class="timeline-marker"></div>
                                                            <small class="text-muted">Last Updated</small>
                                                            <p class="mb-0"><?php echo date('M d, Y h:i A', strtotime($request['processed_date'])); ?></p>
                                                        </div>
                                                        <?php endif; ?>
                                                    </div>

                                                    <?php if ($request['status'] === 'Ready for Pickup'): ?>
                                                        <div class="alert alert-success">
                                                            <i class="bi bi-check-circle"></i>
                                                            Your document is ready for pickup at the barangay hall!
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        </div>
                    <?php else: ?>
                        <div class="card">
                            <div class="card-body text-center py-5">
                                <i class="bi bi-inbox display-1 text-muted"></i>
                                <h4 class="mt-3">No Requests Yet</h4>
                                <p class="text-muted">You haven't made any document requests.</p>
                                <a href="request_document.php" class="btn btn-primary">
                                    <i class="bi bi-plus-circle"></i> Request Your First Document
                                </a>
                            </div>
                        </div>
                    <?php endif; ?>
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