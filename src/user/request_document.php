<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

requireLogin();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $document_type = $_POST['document_type'];
    $purpose = sanitizeInput($_POST['purpose']);
    
    $stmt = $conn->prepare("INSERT INTO document_requests (user_id, document_type, purpose) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $user_id, $document_type, $purpose);
    
    if ($stmt->execute()) {
        redirectWithMessage('my_requests.php', 'Document request submitted successfully');
    } else {
        $error = 'Failed to submit request. Please try again.';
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
        .document-card {
            transition: all 0.3s;
            cursor: pointer;
            border: 2px solid transparent;
        }
        .document-card:hover {
            border-color: #16a085;
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .document-card.selected {
            border-color: #16a085;
            background-color: #f0fdf4;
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
                        <a class="nav-link active" href="request_document.php">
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
                        <span class="navbar-brand mb-0 h1">Request Document</span>
                        <span class="navbar-text">
                            <i class="bi bi-person-circle"></i> <?php echo $_SESSION['full_name']; ?>
                        </span>
                    </div>
                </nav>

                <div class="container-fluid p-4">
                    <h2 class="mb-4">Request a Barangay Document</h2>

                    <?php if (isset($error)): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>

                    <form method="POST" action="" id="requestForm">
                        <div class="mb-4">
                            <h5 class="mb-3">Select Document Type</h5>
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <div class="card document-card" onclick="selectDocument('Barangay Clearance', this)">
                                        <div class="card-body text-center p-4">
                                            <i class="bi bi-file-earmark-check display-4 text-primary mb-3"></i>
                                            <h5>Barangay Clearance</h5>
                                            <p class="text-muted small">Required for various transactions and employment</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="card document-card" onclick="selectDocument('Certificate of Residency', this)">
                                        <div class="card-body text-center p-4">
                                            <i class="bi bi-house-check display-4 text-success mb-3"></i>
                                            <h5>Certificate of Residency</h5>
                                            <p class="text-muted small">Proof of residence in the barangay</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="card document-card" onclick="selectDocument('Certificate of Indigency', this)">
                                        <div class="card-body text-center p-4">
                                            <i class="bi bi-file-earmark-medical display-4 text-info mb-3"></i>
                                            <h5>Certificate of Indigency</h5>
                                            <p class="text-muted small">For medical, educational, or financial assistance</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <input type="hidden" name="document_type" id="document_type" required>
                        </div>

                        <div class="card">
                            <div class="card-body">
                                <h5 class="mb-3">Request Details</h5>
                                
                                <div class="mb-3">
                                    <label class="form-label">Selected Document</label>
                                    <input type="text" class="form-control" id="selected_display" readonly>
                                </div>

                                <div class="mb-3">
                                    <label for="purpose" class="form-label">Purpose of Request *</label>
                                    <textarea class="form-control" id="purpose" name="purpose" rows="4" required placeholder="Please specify the purpose of your document request..."></textarea>
                                    <small class="text-muted">Provide a clear and detailed purpose for your document request.</small>
                                </div>

                                <div class="alert alert-info">
                                    <i class="bi bi-info-circle"></i> <strong>Processing Time:</strong> Document requests are typically processed within 3-5 business days. You will be notified once your document is ready for pickup.
                                </div>

                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                    <a href="dashboard.php" class="btn btn-secondary">
                                        <i class="bi bi-x-circle"></i> Cancel
                                    </a>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-send"></i> Submit Request
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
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
        
        function selectDocument(docType, element) {
            document.querySelectorAll('.document-card').forEach(card => {
                card.classList.remove('selected');
            });
            
            element.classList.add('selected');
            document.getElementById('document_type').value = docType;
            document.getElementById('selected_display').value = docType;
        }
    </script>
</body>
</html>