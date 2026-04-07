<?php
/**
 * RideX - Admin Header (Standalone - No main navbar)
 */
$pageTitle = $pageTitle ?? 'Admin';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($pageTitle); ?> - RideX Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Poppins:wght@600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/css/main.css">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/css/admin.css">
    <style>
        :root {
            --primary: #6C63FF;
            --primary-dark: #5A52D5;
            --success: #10B981;
            --warning: #F59E0B;
            --danger: #EF4444;
            --bg-primary: #0a0a1a;
            --bg-secondary: #12122a;
            --bg-tertiary: #1a1a3e;
            --text-primary: #E2E8F0;
            --text-secondary: #94A3B8;
            --text-muted: #64748B;
            --border-color: rgba(255, 255, 255, 0.08);
            --glass-bg: rgba(18, 18, 42, 0.95);
            --glass-border: rgba(255, 255, 255, 0.1);
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Inter', sans-serif; 
            background: var(--bg-primary); 
            color: var(--text-primary); 
        }
        .admin-wrapper { display: flex; min-height: 100vh; }
        
        .admin-sidebar {
            width: 260px;
            background: var(--bg-secondary);
            border-right: 1px solid var(--border-color);
            padding: 24px 0;
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            overflow-y: auto;
            z-index: 100;
        }
        .admin-sidebar-header { padding: 0 24px 24px; border-bottom: 1px solid var(--border-color); margin-bottom: 24px; }
        .admin-logo { 
            font-family: 'Poppins', sans-serif; 
            font-size: 1.3rem; 
            font-weight: 700; 
            display: flex; 
            align-items: center; 
            gap: 8px; 
            color: #fff;
            text-decoration: none;
        }
        .admin-badge {
            font-size: 0.6rem;
            padding: 2px 8px;
            background: rgba(108,99,255,0.2);
            color: var(--primary);
            border-radius: 20px;
            font-weight: 700;
            letter-spacing: 0.5px;
        }
        .admin-nav { padding: 0 12px; }
        .admin-nav-section { margin-bottom: 24px; }
        .admin-nav-title { 
            font-size: 0.7rem; 
            font-weight: 700; 
            text-transform: uppercase; 
            letter-spacing: 1px; 
            color: var(--text-muted); 
            padding: 0 12px; 
            margin-bottom: 8px; 
        }
        .admin-nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 12px;
            border-radius: 10px;
            font-size: 0.9rem;
            font-weight: 500;
            color: var(--text-secondary);
            transition: all 0.2s;
            margin-bottom: 2px;
            text-decoration: none;
        }
        .admin-nav-link:hover { background: var(--bg-tertiary); color: var(--text-primary); }
        .admin-nav-link.active { background: rgba(108,99,255,0.15); color: var(--primary); font-weight: 600; }
        .logout-link:hover { color: var(--danger); background: rgba(239,68,68,0.1); }
        
        .admin-main { flex: 1; margin-left: 260px; min-height: 100vh; background: var(--bg-primary); }
        .admin-topbar {
            background: var(--bg-secondary);
            border-bottom: 1px solid var(--border-color);
            padding: 16px 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 50;
        }
        .admin-topbar h1 { font-family: 'Poppins', sans-serif; font-size: 1.3rem; font-weight: 700; }
        .admin-user-info { display: flex; align-items: center; gap: 12px; }
        .user-avatar {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, var(--primary), #00D9FF);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-weight: 700;
        }
        .user-info-text { text-align: right; }
        .user-name { font-weight: 600; font-size: 0.9rem; }
        .user-role { font-size: 0.75rem; color: var(--text-muted); }
        
        .admin-content { padding: 32px; }
        
        .admin-card {
            background: var(--bg-secondary);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            margin-bottom: 24px;
        }
        .admin-card-header {
            padding: 20px 24px;
            border-bottom: 1px solid var(--border-color);
        }
        .admin-card-header h3 { font-family: 'Poppins', sans-serif; font-size: 1.1rem; font-weight: 600; }
        
        .alert { padding: 14px 20px; border-radius: 12px; margin-bottom: 20px; font-size: 0.9rem; font-weight: 500; }
        .alert-danger { background: rgba(239, 68, 68, 0.15); border: 1px solid rgba(239, 68, 68, 0.3); color: #ef4444; }
        .alert-success { background: rgba(16, 185, 129, 0.15); border: 1px solid rgba(16, 185, 129, 0.3); color: #10B981; }
        
        .form-row { display: grid; grid-template-columns: repeat(2, 1fr); gap: 16px; }
        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; font-weight: 600; font-size: 0.9rem; margin-bottom: 8px; color: var(--text-primary); }
        .form-control {
            width: 100%;
            padding: 12px 16px;
            background: var(--bg-tertiary);
            border: 1px solid var(--border-color);
            border-radius: 10px;
            font-size: 0.95rem;
            color: var(--text-primary);
            transition: all 0.3s;
        }
        .form-control:focus { border-color: var(--primary); outline: none; box-shadow: 0 0 0 3px rgba(108, 99, 255, 0.15); }
        textarea.form-control { resize: vertical; min-height: 80px; }
        
        .btn { padding: 10px 20px; border-radius: 10px; font-weight: 600; font-size: 0.9rem; cursor: pointer; transition: all 0.3s; text-decoration: none; display: inline-block; border: none; }
        .btn-primary { background: linear-gradient(135deg, var(--primary), var(--primary-dark)); color: #fff; }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(108, 99, 255, 0.4); }
        .btn-secondary { background: var(--bg-tertiary); color: var(--text-primary); border: 1px solid var(--border-color); }
        .btn-danger { background: rgba(239, 68, 68, 0.15); color: #EF4444; border: 1px solid rgba(239, 68, 68, 0.3); }
        
        .data-table { width: 100%; border-collapse: collapse; }
        .data-table th { text-align: left; padding: 14px 16px; font-weight: 600; font-size: 0.85rem; color: var(--text-muted); border-bottom: 1px solid var(--border-color); }
        .data-table td { padding: 16px; border-bottom: 1px solid var(--border-color); font-size: 0.9rem; }
        .data-table tbody tr:hover { background: var(--bg-tertiary); }
        
        .status-badge { padding: 4px 10px; border-radius: 20px; font-size: 0.75rem; font-weight: 600; }
        .status-confirmed, .status-approved, .status-completed { background: rgba(16, 185, 129, 0.15); color: #10B981; }
        .status-pending { background: rgba(245, 158, 11, 0.15); color: #F59E0B; }
        .status-cancelled { background: rgba(239, 68, 68, 0.15); color: #EF4444; }
        
        .action-btns { display: flex; gap: 8px; }
        .action-btn { width: 32px; height: 32px; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 0.9rem; text-decoration: none; transition: all 0.2s; }
        .action-btn.edit { background: rgba(108, 99, 255, 0.15); color: var(--primary); }
        .action-btn.delete { background: rgba(239, 68, 68, 0.15); color: #EF4444; }
        .action-btn.view { background: rgba(16, 185, 129, 0.15); color: #10B981; }
        .action-btn:hover { transform: scale(1.1); }
        
        .theme-toggle { background: var(--bg-tertiary); border: 1px solid var(--border-color); border-radius: 10px; padding: 8px 12px; cursor: pointer; color: var(--text-secondary); }
        
        @media (max-width: 1024px) { .form-row { grid-template-columns: 1fr; } }
        @media (max-width: 768px) {
            .admin-sidebar { transform: translateX(-100%); }
            .admin-sidebar.open { transform: translateX(0); }
            .admin-main { margin-left: 0; }
            .sidebar-toggle { display: flex; }
        }
    </style>
</head>
<body>
    <div class="admin-wrapper">
        <aside class="admin-sidebar" id="adminSidebar">
            <div class="admin-sidebar-header">
                <a href="dashboard.php" class="admin-logo">
                    <span>&#128690;</span>
                    <span>RideX</span>
                    <span class="admin-badge">ADMIN</span>
                </a>
            </div>
            <nav class="admin-nav">
                <div class="admin-nav-section">
                    <div class="admin-nav-title">Overview</div>
                    <a href="dashboard.php" class="admin-nav-link">&#128200; Dashboard</a>
                </div>
                <div class="admin-nav-section">
                    <div class="admin-nav-title">Management</div>
                    <a href="manage_bikes.php" class="admin-nav-link">&#127949; Bikes</a>
                    <a href="view_bookings.php" class="admin-nav-link">&#128197; Bookings</a>
                    <a href="manage_users.php" class="admin-nav-link">&#128101; Users</a>
                </div>
                <div class="admin-nav-section">
                    <div class="admin-nav-title">Account</div>
                    <a href="<?php echo SITE_URL; ?>/index.php" class="admin-nav-link" target="_blank">&#127968; View Site</a>
                    <a href="logout.php" class="admin-nav-link logout-link">&#128682; Logout</a>
                </div>
            </nav>
        </aside>
        
        <main class="admin-main">
            <header class="admin-topbar">
                <div style="display:flex;align-items:center;gap:16px;">
                    <button class="sidebar-toggle" id="sidebarToggle" style="display:none;background:var(--bg-tertiary);border:1px solid var(--border-color);padding:8px;border-radius:8px;font-size:1.1rem;cursor:pointer;">&#9776;</button>
                    <h1><?php echo e($pageTitle); ?></h1>
                </div>
                <div class="admin-user-info">
                    <div class="user-info-text">
                        <div class="user-name"><?php echo e(adminUsername()); ?></div>
                        <div class="user-role">Administrator</div>
                    </div>
                    <div class="user-avatar"><?php echo strtoupper(substr(adminUsername(), 0, 1)); ?></div>
                </div>
            </header>
            
            <div class="admin-content">