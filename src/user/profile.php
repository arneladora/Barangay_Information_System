<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

requireLogin();

$user_id = $_SESSION['user_id'];

$user_query = $conn->query("
    SELECT u.*, r.address, r.contact_number, r.birthdate, r.gender, r.civil_status, r.occupation
    FROM users u
    LEFT JOIN residents r ON u.id = r.user_id
    WHERE u.id = $user_id
");
$user = $user_query->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = sanitizeInput($_POST['full_name']);
    $email = sanitizeInput($_POST['email']);
    $address = sanitizeInput($_POST['address']);
    $contact_number = sanitizeInput($_POST['contact_number']);
    $birthdate = $_POST['birthdate'];
    $gender = $_POST['gender'];
    $civil_status = $_POST['civil_status'];
    $occupation = sanitizeInput($_POST['occupation']);
    
    $stmt = $conn->prepare("UPDATE users SET full_name = ?, email = ? WHERE id = ?");
    $stmt->bind_param("ssi", $full_name, $email, $user_id);
    $stmt->execute();
    
    $stmt = $conn->prepare("UPDATE residents SET address = ?, contact_number = ?, birthdate = ?, gender = ?, civil_status = ?, occupation = ? WHERE user_id = ?");
    $stmt->bind_param("ssssssi", $address, $contact_number, $birthdate, $gender, $civil_status, $occupation, $user_id);
    $stmt->execute();
    
    $_SESSION['full_name'] = $full_name;
    redirectWithMessage('profile.php', 'Profile updated successfully');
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
        .profile-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 40px;
            border-radius: 10px 10px 0 0;
        }
        .profile-avatar {
            width: 120px;
            height: 120px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 48px;
            color: #667eea;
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
                        <a class="nav-link active" href="profile.php">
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
                        <span class="navbar-brand mb-0 h1">My Profile</span>
                        <span class="navbar-text">
                            <i class="bi bi-person-circle"></i> <?php echo $_SESSION['full_name']; ?>
                        </span>
                    </div>
                </nav>

                <div class="container-fluid p-4">
                    <?php displayMessage(); ?>

                    <div class="card">
                        <div class="profile-header">
                            <div class="profile-avatar">
                                <i class="bi bi-person"></i>
                            </div>
                            <h3 class="text-center"><?php echo $user['full_name']; ?></h3>
                            <p class="text-center mb-0">
                                <i class="bi bi-envelope"></i> <?php echo $user['email']; ?> 
                                | <i class="bi bi-person-badge"></i> Resident
                            </p>
                        </div>

                        <div class="card-body p-4">
                            <h5 class="mb-4">Update Profile Information</h5>

                            <form method="POST" action="">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="full_name" class="form-label">Full Name</label>
                                        <input type="text" class="form-control" id="full_name" name="full_name" value="<?php echo $user['full_name']; ?>" required>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="email" class="form-label">Email</label>
                                        <input type="email" class="form-control" id="email" name="email" value="<?php echo $user['email']; ?>" required>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="address" class="form-label">Address</label>
                                    <textarea class="form-control" id="address" name="address" rows="2" required><?php echo $user['address']; ?></textarea>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="contact_number" class="form-label">Contact Number</label>
                                        <input type="text" class="form-control" id="contact_number" name="contact_number" value="<?php echo $user['contact_number']; ?>">
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="birthdate" class="form-label">Birthdate</label>
                                        <input type="date" class="form-control" id="birthdate" name="birthdate" value="<?php echo $user['birthdate']; ?>">
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label for="gender" class="form-label">Gender</label>
                                        <select class="form-select" id="gender" name="gender">
                                            <option value="Male" <?php echo $user['gender'] == 'Male' ? 'selected' : ''; ?>>Male</option>
                                            <option value="Female" <?php echo $user['gender'] == 'Female' ? 'selected' : ''; ?>>Female</option>
                                            <option value="Other" <?php echo $user['gender'] == 'Other' ? 'selected' : ''; ?>>Other</option>
                                        </select>
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label for="civil_status" class="form-label">Civil Status</label>
                                        <select class="form-select" id="civil_status" name="civil_status">
                                            <option value="Single" <?php echo $user['civil_status'] == 'Single' ? 'selected' : ''; ?>>Single</option>
                                            <option value="Married" <?php echo $user['civil_status'] == 'Married' ? 'selected' : ''; ?>>Married</option>
                                            <option value="Widowed" <?php echo $user['civil_status'] == 'Widowed' ? 'selected' : ''; ?>>Widowed</option>
                                            <option value="Divorced" <?php echo $user['civil_status'] == 'Divorced' ? 'selected' : ''; ?>>Divorced</option>
                                        </select>
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label for="occupation" class="form-label">Occupation</label>
                                        <input type="text" class="form-control" id="occupation" name="occupation" value="<?php echo $user['occupation']; ?>">
                                    </div>
                                </div>

                                <hr class="my-4">

                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-check-circle"></i> Update Profile
                                    </button>
                                </div>
                            </form>

                            <div class="mt-4">
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <h6><i class="bi bi-info-circle"></i> Account Information</h6>
                                        <p class="mb-1"><strong>Username:</strong> <?php echo $user['username']; ?></p>
                                        <p class="mb-0"><strong>Member Since:</strong> <?php echo date('F d, Y', strtotime($user['created_at'])); ?></p>
                                    </div>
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