<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
    $request_id = intval($_POST['request_id']);
    $status = $_POST['status'];
    $notes = sanitizeInput($_POST['notes']);
    $price = floatval($_POST['price']);
    $reference_number = sanitizeInput($_POST['reference_number']);
    $payment_status = $_POST['payment_status'];
    
    $stmt = $conn->prepare("UPDATE document_requests SET status = ?, notes = ?, price = ?, reference_number = ?, payment_status = ?, processed_date = NOW() WHERE id = ?");
    $stmt->bind_param("ssdssi", $status, $notes, $price, $reference_number, $payment_status, $request_id);
    $stmt->execute();
    
    redirectWithMessage('document_requests.php', 'Request status updated successfully');
}

$requests = $conn->query("
    SELECT dr.*, u.full_name, u.email
    FROM document_requests dr
    JOIN users u ON dr.user_id = u.id
    ORDER BY dr.request_date DESC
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
                        <a class="nav-link active" href="document_requests.php">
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
                        <span class="navbar-brand mb-0 h1">Document Requests</span>
                        <span class="navbar-text">
                            <i class="bi bi-person-circle"></i> <?php echo $_SESSION['full_name']; ?>
                        </span>
                    </div>
                </nav>

                <div class="container-fluid p-4">
                    <?php displayMessage(); ?>

                    <h2 class="mb-4">All Document Requests</h2>

                    <div class="card">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Resident</th>
                                            <th>Document Type</th>
                                            <th>Purpose</th>
                                            <th>Price</th>
                                            <th>Payment Status</th>
                                            <th>Request Date</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($request = $requests->fetch_assoc()): ?>
                                            <tr>
                                                <td><?php echo $request['id']; ?></td>
                                                <td>
                                                    <strong><?php echo $request['full_name']; ?></strong><br>
                                                    <small class="text-muted"><?php echo $request['email']; ?></small>
                                                </td>
                                                <td><?php echo $request['document_type']; ?></td>
                                                <td><?php echo substr($request['purpose'], 0, 50) . '...'; ?></td>
                                                <td>
                                                    <?php if ($request['price'] > 0): ?>
                                                        <strong>₱<?php echo number_format($request['price'], 2); ?></strong>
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
                                                    $paymentClass = $paymentBadges[$request['payment_status']] ?? 'bg-secondary';
                                                    ?>
                                                    <span class="badge <?php echo $paymentClass; ?>"><?php echo $request['payment_status']; ?></span>
                                                </td>
                                                <td><?php echo date('M d, Y h:i A', strtotime($request['request_date'])); ?></td>
                                                <td><?php echo getStatusBadge($request['status']); ?></td>
                                                <td>
                                                    <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#updateModal<?php echo $request['id']; ?>">
                                                        <i class="bi bi-pencil"></i> Update
                                                    </button>
                                                </td>
                                            </tr>

                                            <!-- Update Modal -->
                                            <div class="modal fade" id="updateModal<?php echo $request['id']; ?>" tabindex="-1">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <form method="POST" action="">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title">Update Request Status</h5>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <input type="hidden" name="request_id" value="<?php echo $request['id']; ?>">
                                                                
                                                                <div class="mb-3">
                                                                    <label class="form-label"><strong>Resident:</strong></label>
                                                                    <p><?php echo $request['full_name']; ?></p>
                                                                </div>

                                                                <div class="mb-3">
                                                                    <label class="form-label"><strong>Document Type:</strong></label>
                                                                    <p><?php echo $request['document_type']; ?></p>
                                                                </div>

                                                                <div class="mb-3">
                                                                    <label class="form-label"><strong>Purpose:</strong></label>
                                                                    <p><?php echo $request['purpose']; ?></p>
                                                                </div>

                                                                <div class="mb-3">
                                                                    <label for="status" class="form-label">Status</label>
                                                                    <select class="form-select" name="status" required>
                                                                        <option value="Pending" <?php echo $request['status'] == 'Pending' ? 'selected' : ''; ?>>Pending</option>
                                                                        <option value="Processing" <?php echo $request['status'] == 'Processing' ? 'selected' : ''; ?>>Processing</option>
                                                                        <option value="Ready for Pickup" <?php echo $request['status'] == 'Ready for Pickup' ? 'selected' : ''; ?>>Ready for Pickup</option>
                                                                        <option value="Released" <?php echo $request['status'] == 'Released' ? 'selected' : ''; ?>>Released</option>
                                                                        <option value="Rejected" <?php echo $request['status'] == 'Rejected' ? 'selected' : ''; ?>>Rejected</option>
                                                                    </select>
                                                                </div>

                                                                <div class="mb-3">
                                                                    <label for="notes" class="form-label">Notes (Optional)</label>
                                                                    <textarea class="form-control" name="notes" rows="3"><?php echo $request['notes']; ?></textarea>
                                                                </div>

                                                                <hr>
                                                                <h6 class="mb-3">Payment Information</h6>

                                                                <div class="mb-3">
                                                                    <label for="price" class="form-label">Document Price (₱)</label>
                                                                    <input type="number" class="form-control" name="price" step="0.01" min="0" value="<?php echo $request['price']; ?>" placeholder="0.00">
                                                                    <small class="text-muted">Leave as 0 for free documents</small>
                                                                </div>

                                                                <div class="mb-3">
                                                                    <label for="payment_status" class="form-label">Payment Status</label>
                                                                    <select class="form-select" name="payment_status" required>
                                                                        <option value="Unpaid" <?php echo $request['payment_status'] == 'Unpaid' ? 'selected' : ''; ?>>Unpaid</option>
                                                                        <option value="Paid" <?php echo $request['payment_status'] == 'Paid' ? 'selected' : ''; ?>>Paid</option>
                                                                        <option value="Waived" <?php echo $request['payment_status'] == 'Waived' ? 'selected' : ''; ?>>Waived (Free)</option>
                                                                    </select>
                                                                </div>

                                                                <div class="mb-3">
                                                                    <label for="reference_number" class="form-label">Payment Reference Number</label>
                                                                    <input type="text" class="form-control" name="reference_number" value="<?php echo $request['reference_number']; ?>" placeholder="e.g., 7-11-XXXXX, BAYAD-XXXXX">
                                                                    <small class="text-muted">Payment center reference number (if applicable)</small>
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                                <button type="submit" name="update_status" class="btn btn-primary">Update Status</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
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