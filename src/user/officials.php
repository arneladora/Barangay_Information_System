<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

requireLogin();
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
        .official-card {
            transition: all 0.3s;
            border-left: 4px solid;
        }
        .official-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .section-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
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
                    <a class="nav-link active" href="officials.php">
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
                    <span class="navbar-brand mb-0 h1">Barangay Officials & Organization</span>
                    <span class="navbar-text">
                        <i class="bi bi-person-circle"></i> <?php echo $_SESSION['full_name']; ?>
                    </span>
                </div>
            </nav>

            <div class="container-fluid p-4">
                <!-- Header -->
                <div class="text-center mb-4">
                    <h2 class="mb-2">Brgy. Sanjose Area 6, Phase 1A</h2>
                    <h5 class="text-muted">Rodriguez, Rizal</h5>
                </div>

                <!-- 1. Leadership -->
                <div class="section-header">
                    <h4 class="mb-0"><i class="bi bi-award"></i> Ang Pamunuan (The Leadership)</h4>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6 mb-3">
                        <div class="card official-card" style="border-left-color: #e74c3c;">
                            <div class="card-body">
                                <h5 class="card-title text-danger"><i class="bi bi-star-fill"></i> Punong Barangay</h5>
                                <h6 class="mb-1">Kapitan Glenn S. Evangelista</h6>
                                <p class="text-muted small mb-0">Barangay Captain</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <div class="card official-card" style="border-left-color: #3498db;">
                            <div class="card-body">
                                <h5 class="card-title text-primary"><i class="bi bi-pencil-square"></i> Kalihim</h5>
                                <h6 class="mb-1">Minerva D. Quita</h6>
                                <p class="text-muted small mb-0">Barangay Secretary</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <div class="card official-card" style="border-left-color: #27ae60;">
                            <div class="card-body">
                                <h5 class="card-title text-success"><i class="bi bi-cash-coin"></i> Ingat-Yaman</h5>
                                <h6 class="mb-1">Priscilla A. Canuto</h6>
                                <p class="text-muted small mb-0">Barangay Treasurer</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <div class="card official-card" style="border-left-color: #f39c12;">
                            <div class="card-body">
                                <h5 class="card-title text-warning"><i class="bi bi-people-fill"></i> SK Chairperson</h5>
                                <h6 class="mb-1">Generous Joy J. Bauto</h6>
                                <p class="text-muted small mb-0">Youth Leader</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Barangay Council -->
                <h5 class="mb-3"><i class="bi bi-people"></i> Mga Kagawad ng Barangay (Council Members)</h5>
                <div class="row mb-4">
                    <?php 
                    $kagawads = [
                        'Janet B. De Vera',
                        'Elmer E. Espiritu',
                        'Roland C. Nery',
                        'James Philip C. Marcelo',
                        'Bernardo B. Leona',
                        'Vernon E. Relox Jr.'
                    ];
                    foreach ($kagawads as $kagawad):
                    ?>
                    <div class="col-md-4 mb-3">
                        <div class="card">
                            <div class="card-body">
                                <i class="bi bi-person-badge text-primary"></i>
                                <strong><?php echo $kagawad; ?></strong>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <!-- 2. Peace and Justice -->
                <div class="section-header">
                    <h4 class="mb-0"><i class="bi bi-shield-check"></i> Kapayapaan at Katarungan (Peace and Justice)</h4>
                </div>

                <div class="row mb-4">
                    <div class="col-md-12 mb-3">
                        <div class="card official-card" style="border-left-color: #8e44ad;">
                            <div class="card-body">
                                <h5 class="card-title text-purple"><i class="bi bi-shield-fill-check"></i> Chief Tanod</h5>
                                <h6 class="mb-1">Roland C. Nery</h6>
                                <p class="text-muted small mb-0">Head of Peace and Order</p>
                            </div>
                        </div>
                    </div>
                </div>

                <h6 class="mb-3">Barangay Tanods (Peace Officers)</h6>
                <div class="row mb-4">
                    <?php 
                    $tanods = [
                        'G. Edgardo "Edgar" S. Ramos',
                        'G. Mariano "Nano" D. Castro',
                        'G. Roberto "Bert" L. Villamor',
                        'G. Francisco "Frank" M. De Guzman',
                        'G. Orlando "Orly" P. Mendoza',
                        'G. Danilo "Danny" B. Reyes',
                        'Boswil Mapola Sr'
                    ];
                    foreach ($tanods as $tanod):
                    ?>
                    <div class="col-md-4 mb-2">
                        <div class="card">
                            <div class="card-body py-2">
                                <small><i class="bi bi-shield text-secondary"></i> <?php echo $tanod; ?></small>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <!-- 3. Health and Wellness -->
                <div class="section-header">
                    <h4 class="mb-0"><i class="bi bi-heart-pulse"></i> Kalusugan at Kagalingan (Health and Wellness)</h4>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <h6><i class="bi bi-hospital"></i> Barangay Health Workers</h6>
                        <?php 
                        $bhw = [
                            'Gng. Salvacion "Vacion" D. Magtibay',
                            'Gng. Milagros "Mila" S. Evangelista',
                            'Bb. Jocelyn R. Panganiban'
                        ];
                        foreach ($bhw as $worker):
                        ?>
                        <div class="card mb-2">
                            <div class="card-body py-2">
                                <small><?php echo $worker; ?></small>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="col-md-6">
                        <h6><i class="bi bi-apple"></i> Nutrition Scholars</h6>
                        <?php 
                        $bns = [
                            'Gng. Felicidad "Fely" T. Mercado',
                            'Gng. Rosenda M. Alcantara'
                        ];
                        foreach ($bns as $scholar):
                        ?>
                        <div class="card mb-2">
                            <div class="card-body py-2">
                                <small><?php echo $scholar; ?></small>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="col-md-6 mt-3">
                        <h6><i class="bi bi-bandaid"></i> Vaccination Coordinators</h6>
                        <?php 
                        $vax = [
                            'G. Eduardo "Ed" L. Villanueva',
                            'Bb. Carmela "Mela" G. Soliman'
                        ];
                        foreach ($vax as $coordinator):
                        ?>
                        <div class="card mb-2">
                            <div class="card-body py-2">
                                <small><?php echo $coordinator; ?></small>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="col-md-6 mt-3">
                        <h6><i class="bi bi-clipboard-check"></i> Sanitary Inspectors</h6>
                        <?php 
                        $sanitary = [
                            'G. Ricardo "Rico" B. Ilustre',
                            'G. Hernando P. De Guzman'
                        ];
                        foreach ($sanitary as $inspector):
                        ?>
                        <div class="card mb-2">
                            <div class="card-body py-2">
                                <small><?php echo $inspector; ?></small>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- 4. Social Services -->
                <div class="section-header">
                    <h4 class="mb-0"><i class="bi bi-heart"></i> Serbisyong Panlipunan (Social Services)</h4>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <h6><i class="bi bi-person-wheelchair"></i> Senior Citizen Heads</h6>
                        <div class="card mb-2">
                            <div class="card-body py-2">
                                <small>G. Reynaldo M. Dela Cruz</small>
                            </div>
                        </div>
                        <div class="card mb-2">
                            <div class="card-body py-2">
                                <small>Gng. Corazon S. Bautista</small>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <h6><i class="bi bi-universal-access"></i> PWD Coordinators</h6>
                        <div class="card mb-2">
                            <div class="card-body py-2">
                                <small>G. Antonio "Tony" P. Mercado</small>
                            </div>
                        </div>
                        <div class="card mb-2">
                            <div class="card-body py-2">
                                <small>Bb. Elena L. Ramos</small>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 mt-3">
                        <h6><i class="bi bi-shield-fill-exclamation"></i> VAWC Desk Officers</h6>
                        <div class="card mb-2">
                            <div class="card-body py-2">
                                <small>Gng. Teresita "Tessie" G. Santos</small>
                            </div>
                        </div>
                        <div class="card mb-2">
                            <div class="card-body py-2">
                                <small>Gng. Josefina R. Castro</small>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 mt-3">
                        <h6><i class="bi bi-book"></i> Daycare Workers</h6>
                        <div class="card mb-2">
                            <div class="card-body py-2">
                                <small>Bb. Maria Rowena D. Lopez</small>
                            </div>
                        </div>
                        <div class="card mb-2">
                            <div class="card-body py-2">
                                <small>Gng. Perlita V. Mendoza</small>
                            </div>
                        </div>
                        <div class="card mb-2">
                            <div class="card-body py-2">
                                <small>G. Jonathan F. Reyes</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 5. Disaster Readiness -->
                <div class="section-header">
                    <h4 class="mb-0"><i class="bi bi-cone-striped"></i> Kahandaan sa Sakuna (Disaster Readiness)</h4>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6 mb-3">
                        <div class="card official-card" style="border-left-color: #e67e22;">
                            <div class="card-body">
                                <h6><i class="bi bi-exclamation-triangle"></i> BDRRM Officer</h6>
                                <p class="mb-0">Geoffrey Matuguina</p>
                                <small class="text-muted">Disaster Risk Reduction Management</small>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <div class="card official-card" style="border-left-color: #c0392b;">
                            <div class="card-body">
                                <h6><i class="bi bi-life-preserver"></i> Rescue Team</h6>
                                <p class="mb-1">Sir Darcy</p>
                                <p class="mb-0">Sir Jessie Villamor</p>
                                <small class="text-muted">Emergency Response Team</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Contact Information -->
                <div class="card bg-light">
                    <div class="card-body">
                        <h5 class="card-title"><i class="bi bi-telephone"></i> Barangay Hall & Area 6 Contacts</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <p class="mb-2"><strong>Area 6 Hotline:</strong> <a href="tel:09304577489">0930-457-7489</a></p>
                                <p class="mb-2"><strong>Barangay Hall:</strong> <a href="tel:0289019940">(02) 8-901-9940</a></p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-2"><strong>TFAC:</strong> <a href="tel:83773333">8-377-3333</a></p>
                                <p class="mb-2"><strong>PNP Rodriguez:</strong> <a href="tel:09985985621">0998-598-5621</a></p>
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