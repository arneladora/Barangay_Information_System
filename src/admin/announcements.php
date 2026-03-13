<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['create_announcement'])) {
    $title = sanitizeInput($_POST['title']);
    $content = sanitizeInput($_POST['content']);
    $posted_by = $_SESSION['user_id'];
    
    $stmt = $conn->prepare("INSERT INTO announcements (title, content, posted_by) VALUES (?, ?, ?)");
    $stmt->bind_param("ssi", $title, $content, $posted_by);
    $stmt->execute();
    
    redirectWithMessage('announcements.php', 'Announcement posted successfully');
}

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM announcements WHERE id = $id");
    redirectWithMessage('announcements.php', 'Announcement deleted successfully');
}

$announcements = $conn->query("
    SELECT a.*, u.full_name
    FROM announcements a
    JOIN users u ON a.posted_by = u.id
    ORDER BY a.posted_date DESC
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
                        <a class="nav-link active" href="announcements.php">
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
                        <span class="navbar-brand mb-0 h1">Announcements</span>
                        <span class="navbar-text">
                            <i class="bi bi-person-circle"></i> <?php echo $_SESSION['full_name']; ?>
                        </span>
                    </div>
                </nav>

                <div class="container-fluid p-4">
                    <?php displayMessage(); ?>

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h2>Manage Announcements</h2>
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createModal">
                            <i class="bi bi-plus-circle"></i> New Announcement
                        </button>
                    </div>

                    <!-- Create Announcement Modal -->
                    <div class="modal fade" id="createModal" tabindex="-1">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <form method="POST" action="">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Create New Announcement</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label for="title" class="form-label">Title</label>
                                            <input type="text" class="form-control" name="title" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="content" class="form-label">Content</label>
                                            <textarea class="form-control" name="content" rows="5" required></textarea>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                        <button type="submit" name="create_announcement" class="btn btn-primary">Post Announcement</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Announcements List -->
                    <div class="row">
                        <?php while ($announcement = $announcements->fetch_assoc()): ?>
                            <div class="col-md-12 mb-3">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <h5 class="card-title"><?php echo $announcement['title']; ?></h5>
                                                <p class="card-text"><?php echo nl2br($announcement['content']); ?></p>
                                                <small class="text-muted">
                                                    <i class="bi bi-person"></i> Posted by <?php echo $announcement['full_name']; ?> 
                                                    | <i class="bi bi-calendar"></i> <?php echo date('M d, Y h:i A', strtotime($announcement['posted_date'])); ?>
                                                </small>
                                            </div>
                                            <a href="?delete=<?php echo $announcement['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this announcement?')">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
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