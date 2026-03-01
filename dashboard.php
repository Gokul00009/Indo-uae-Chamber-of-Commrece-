<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
// Simulated data - in a real app, these would come from the database
$user_name = $_SESSION['user_name'];
$user_role = $_SESSION['user_role'] ?? 'Member';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Member Dashboard | IUECC</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary: #30722d;
            --primary-light: #499050;
            --accent: #f4b400;
            --dark: #111;
            --light: #fff;
            --gray: #f4f7fa;
            --sidebar-width: 280px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Outfit', sans-serif;
        }

        body {
            background: var(--gray);
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            width: var(--sidebar-width);
            background: white;
            border-right: 1px solid #e0e0e0;
            display: flex;
            flex-direction: column;
            padding: 30px 20px;
            position: fixed;
            height: 100vh;
            z-index: 100;
        }

        .sidebar-logo {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 50px;
            padding-left: 10px;
        }

        .sidebar-logo img {
            height: 45px;
        }

        .sidebar-logo h2 {
            font-size: 20px;
            color: var(--primary);
            font-weight: 800;
        }

        .nav-menu {
            list-style: none;
            flex-grow: 1;
        }

        .nav-item {
            margin-bottom: 8px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            padding: 14px 18px;
            color: #666;
            text-decoration: none;
            border-radius: 15px;
            transition: 0.3s;
            font-weight: 500;
            gap: 15px;
        }

        .nav-link i {
            font-size: 18px;
        }

        .nav-link:hover,
        .nav-link.active {
            background: rgba(48, 114, 45, 0.08);
            color: var(--primary);
        }

        .nav-link.active {
            font-weight: 700;
        }

        .logout-btn {
            background: #fff0f0;
            color: #d12e2e;
            margin-top: auto;
        }

        .logout-btn:hover {
            background: #ffdada;
        }

        /* MAIN CONTENT */
        .main-content {
            margin-left: var(--sidebar-width);
            flex-grow: 1;
            padding: 40px;
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
        }

        .welcome-text h1 {
            font-size: 32px;
            color: var(--dark);
            font-weight: 700;
        }

        .welcome-text p {
            color: #888;
            margin-top: 5px;
        }

        .user-widget {
            display: flex;
            align-items: center;
            gap: 15px;
            background: white;
            padding: 10px 20px;
            border-radius: 50px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
        }

        .user-info {
            text-align: right;
        }

        .user-info .name {
            font-weight: 700;
            font-size: 15px;
            display: block;
        }

        .user-info .role {
            font-size: 12px;
            color: #888;
        }

        .avatar {
            width: 45px;
            height: 45px;
            background: var(--primary);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 18px;
        }

        /* DASHBOARD SECTION */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: white;
            padding: 30px;
            border-radius: 25px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.02);
            display: flex;
            align-items: center;
            gap: 20px;
            transition: 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(48, 114, 45, 0.08);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        .icon-green {
            background: rgba(48, 114, 45, 0.08);
            color: var(--primary);
        }

        .icon-gold {
            background: rgba(244, 180, 0, 0.1);
            color: var(--accent);
        }

        .stat-info h3 {
            font-size: 28px;
            font-weight: 800;
            color: var(--dark);
        }

        .stat-info p {
            color: #888;
            font-size: 14px;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 30px;
        }

        .data-card {
            background: white;
            padding: 35px;
            border-radius: 25px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.02);
        }

        .data-card h2 {
            font-size: 20px;
            margin-bottom: 25px;
            color: var(--primary);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .data-card h2 i {
            font-size: 18px;
        }

        .activity-item {
            display: flex;
            align-items: center;
            gap: 20px;
            padding: 15px 0;
            border-bottom: 1px solid #f0f0f0;
        }

        .activity-item:last-child {
            border-bottom: none;
        }

        .activity-icon {
            width: 45px;
            height: 45px;
            border-radius: 12px;
            background: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #666;
            font-size: 18px;
        }

        .activity-text h4 {
            font-size: 15px;
            color: var(--dark);
        }

        .activity-text p {
            font-size: 13px;
            color: #888;
        }

        .btn-action {
            padding: 12px 25px;
            background: var(--primary);
            color: white;
            border-radius: 12px;
            font-weight: 600;
            display: inline-block;
            margin-top: 20px;
            text-align: center;
        }

        @media (max-width: 1024px) {
            .dashboard-grid {
                grid-template-columns: 1fr;
            }

            .sidebar {
                width: 80px;
                padding: 20px 10px;
            }

            .sidebar-logo h2,
            .nav-link span {
                display: none;
            }

            .main-content {
                margin-left: 80px;
            }
        }
    </style>
</head>

<body>

    <aside class="sidebar">
        <div class="sidebar-logo">
            <img src="https://indouaecc.org/assets/images/logo.png" alt="IUECC Logo"
                onerror="this.src='https://placehold.co/150x60/30722d/ffffff?text=IUECC'">
            <h2>IUECC</h2>
        </div>

        <ul class="nav-menu">
            <li class="nav-item">
                <a href="#" class="nav-link active">
                    <i class="fas fa-chart-pie"></i>
                    <span>Overview</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link">
                    <i class="fas fa-users"></i>
                    <span>Members Directory</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link">
                    <i class="fas fa-calendar-alt"></i>
                    <span>Events & Summits</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link">
                    <i class="fas fa-folder-open"></i>
                    <span>Resources</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link">
                    <i class="fas fa-cog"></i>
                    <span>Settings</span>
                </a>
            </li>
        </ul>

        <a href="logout.php" class="nav-link logout-btn">
            <i class="fas fa-sign-out-alt"></i>
            <span>Sign Out</span>
        </a>
    </aside>

    <main class="main-content">
        <header>
            <div class="welcome-text">
                <h1>Hello, <?php echo explode(' ', $user_name)[0]; ?></h1>
                <p>Welcome to your Indo-UAE Chamber member portal.</p>
            </div>

            <div class="user-widget">
                <div class="user-info">
                    <span class="name"><?php echo $user_name; ?></span>
                    <span class="role"><?php echo $user_role; ?></span>
                </div>
                <div class="avatar"><?php echo strtoupper(substr($user_name, 0, 1)); ?></div>
            </div>
        </header>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon icon-green"><i class="fas fa-handshake"></i></div>
                <div class="stat-info">
                    <h3>24</h3>
                    <p>New Opportunities</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon icon-gold"><i class="fas fa-star"></i></div>
                <div class="stat-info">
                    <h3>05</h3>
                    <p>Upcoming Events</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon icon-green"><i class="fas fa-file-invoice-dollar"></i></div>
                <div class="stat-info">
                    <h3>12</h3>
                    <p>Trade Documents</p>
                </div>
            </div>
        </div>

        <div class="dashboard-grid">
            <div class="data-card">
                <h2><i class="fas fa-bolt-lightning"></i> Recent Chamber Activity</h2>

                <div class="activity-item">
                    <div class="activity-icon"><i class="fas fa-briefcase"></i></div>
                    <div class="activity-text">
                        <h4>Indo-UAE Trade Expo 2026</h4>
                        <p>Registration is now open for our flagship summit in Dubai.</p>
                    </div>
                </div>

                <div class="activity-item">
                    <div class="activity-icon"><i class="fas fa-user-plus"></i></div>
                    <div class="activity-text">
                        <h4>New Member Directory Update</h4>
                        <p>Check out 50+ new corporate members added this month.</p>
                    </div>
                </div>

                <div class="activity-item">
                    <div class="activity-icon"><i class="fas fa-file-lines"></i></div>
                    <div class="activity-text">
                        <h4>Updated Trade Policies 2026</h4>
                        <p>Comprehensive guide on new import/export regulations available.</p>
                    </div>
                </div>

                <a href="#" class="btn-action">View All Activity</a>
            </div>

            <div class="data-card">
                <h2><i class="fas fa-envelope"></i> Notifications</h2>
                <p style="font-size: 14px; color: #888;">No new messages at this time.</p>
                <hr style="margin: 20px 0; border: none; border-top: 1px solid #f0f0f0;">
                <p style="font-size: 14px; color: #666; font-weight: 600;">Upcoming Deadline:</p>
                <p style="font-size: 13px; color: #888; margin-top: 5px;">Membership Renewal: Feb 2027</p>
            </div>
        </div>
    </main>

</body>

</html>