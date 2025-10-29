<?php
if (!defined('ADMIN_PAGE')) {
    die('Direkter Zugriff nicht erlaubt');
}

requireLogin();
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'Admin-Dashboard' ?> - Praxis Dr. Kleiber</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: system-ui, -apple-system, sans-serif;
            background: #F7FAFC;
            color: #2D3748;
            line-height: 1.6;
        }
        
        .admin-wrapper {
            display: flex;
            min-height: 100vh;
        }
        
        /* Sidebar */
        .sidebar {
            width: 260px;
            background: #2C7A7B;
            color: white;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            z-index: 1000;
        }
        
        .sidebar-header {
            padding: 20px;
            background: #234E52;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .sidebar-header h1 {
            font-size: 18px;
            margin-bottom: 5px;
        }
        
        .sidebar-header p {
            font-size: 12px;
            opacity: 0.8;
        }
        
        .sidebar-menu {
            padding: 20px 0;
        }
        
        .menu-section {
            margin-bottom: 20px;
        }
        
        .menu-section-title {
            padding: 10px 20px;
            font-size: 11px;
            text-transform: uppercase;
            opacity: 0.6;
            font-weight: 600;
            letter-spacing: 0.5px;
        }
        
        .menu-item {
            display: block;
            padding: 12px 20px;
            color: white;
            text-decoration: none;
            transition: all 0.3s;
            border-left: 3px solid transparent;
        }
        
        .menu-item:hover {
            background: rgba(255,255,255,0.1);
            border-left-color: #38B2AC;
        }
        
        .menu-item.active {
            background: rgba(255,255,255,0.15);
            border-left-color: #38B2AC;
            font-weight: 500;
        }
        
        .menu-item-icon {
            margin-right: 10px;
            font-size: 16px;
        }
        
        .sidebar-footer {
            padding: 20px;
            border-top: 1px solid rgba(255,255,255,0.1);
            margin-top: auto;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
        }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            background: #38B2AC;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 10px;
            font-weight: bold;
        }
        
        .user-details {
            flex: 1;
        }
        
        .user-name {
            font-size: 14px;
            font-weight: 500;
        }
        
        .user-role {
            font-size: 11px;
            opacity: 0.7;
        }
        
        .btn-logout {
            display: block;
            width: 100%;
            padding: 8px;
            background: rgba(255,255,255,0.1);
            color: white;
            text-align: center;
            text-decoration: none;
            font-size: 13px;
            transition: background 0.3s;
        }
        
        .btn-logout:hover {
            background: rgba(255,255,255,0.2);
        }
        
        /* Main Content */
        .main-content {
            flex: 1;
            margin-left: 260px;
            padding: 30px;
        }
        
        .page-header {
            margin-bottom: 30px;
        }
        
        .page-header h1 {
            font-size: 28px;
            color: #2D3748;
            margin-bottom: 5px;
        }
        
        .page-header p {
            color: #718096;
            font-size: 14px;
        }
        
        .breadcrumb {
            display: flex;
            gap: 10px;
            font-size: 13px;
            color: #718096;
            margin-bottom: 10px;
        }
        
        .breadcrumb a {
            color: #2C7A7B;
            text-decoration: none;
        }
        
        .breadcrumb a:hover {
            text-decoration: underline;
        }
        
        /* Cards */
        .card {
            background: white;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        
        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid #E2E8F0;
        }
        
        .card-title {
            font-size: 18px;
            font-weight: 600;
            color: #2D3748;
        }
        
        /* Buttons */
        .btn {
            display: inline-block;
            padding: 10px 20px;
            font-size: 14px;
            font-weight: 500;
            text-decoration: none;
            cursor: pointer;
            border: none;
            transition: all 0.3s;
        }
        
        .btn-primary {
            background: #2C7A7B;
            color: white;
        }
        
        .btn-primary:hover {
            background: #234E52;
        }
        
        .btn-secondary {
            background: #718096;
            color: white;
        }
        
        .btn-secondary:hover {
            background: #4A5568;
        }
        
        .btn-success {
            background: #38A169;
            color: white;
        }
        
        .btn-success:hover {
            background: #2F855A;
        }
        
        .btn-danger {
            background: #E53E3E;
            color: white;
        }
        
        .btn-danger:hover {
            background: #C53030;
        }
        
        .btn-sm {
            padding: 6px 12px;
            font-size: 12px;
        }
        
        /* Forms */
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
            font-size: 14px;
            color: #2D3748;
        }
        
        .form-group input[type="text"],
        .form-group input[type="email"],
        .form-group input[type="password"],
        .form-group input[type="number"],
        .form-group input[type="url"],
        .form-group input[type="tel"],
        .form-group input[type="date"],
        .form-group input[type="time"],
        .form-group input[type="color"],
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #E2E8F0;
            font-size: 14px;
            font-family: inherit;
        }
        
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #2C7A7B;
        }
        
        .form-group textarea {
            min-height: 100px;
            resize: vertical;
        }
        
        .form-group small {
            display: block;
            margin-top: 5px;
            font-size: 12px;
            color: #718096;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }
        
        /* Tables */
        .table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .table th,
        .table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #E2E8F0;
        }
        
        .table th {
            background: #F7FAFC;
            font-weight: 600;
            font-size: 13px;
            color: #4A5568;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .table tbody tr:hover {
            background: #F7FAFC;
        }
        
        /* Alerts */
        .alert {
            padding: 15px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        
        .alert-success {
            background: #C6F6D5;
            color: #22543D;
        }
        
        .alert-error {
            background: #FED7D7;
            color: #742A2A;
        }
        
        .alert-info {
            background: #BEE3F8;
            color: #2C5282;
        }
        
        .alert-warning {
            background: #FEEBC8;
            color: #744210;
        }
        
        /* Stats */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            padding: 20px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        
        .stat-card-icon {
            font-size: 32px;
            margin-bottom: 10px;
        }
        
        .stat-card-value {
            font-size: 32px;
            font-weight: 700;
            color: #2C7A7B;
            margin-bottom: 5px;
        }
        
        .stat-card-label {
            font-size: 14px;
            color: #718096;
        }
        
        /* Badge */
        .badge {
            display: inline-block;
            padding: 4px 8px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .badge-success {
            background: #C6F6D5;
            color: #22543D;
        }
        
        .badge-danger {
            background: #FED7D7;
            color: #742A2A;
        }
        
        .badge-warning {
            background: #FEEBC8;
            color: #744210;
        }
        
        .badge-info {
            background: #BEE3F8;
            color: #2C5282;
        }
        
        /* Toggle Switch */
        .toggle-switch {
            position: relative;
            display: inline-block;
            width: 50px;
            height: 24px;
        }
        
        .toggle-switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }
        
        .toggle-slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #CBD5E0;
            transition: 0.4s;
        }
        
        .toggle-slider:before {
            position: absolute;
            content: "";
            height: 18px;
            width: 18px;
            left: 3px;
            bottom: 3px;
            background-color: white;
            transition: 0.4s;
        }
        
        input:checked + .toggle-slider {
            background-color: #2C7A7B;
        }
        
        input:checked + .toggle-slider:before {
            transform: translateX(26px);
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="admin-wrapper">
        <aside class="sidebar">
            <div class="sidebar-header">
                <h1>⚕️ Praxis CMS</h1>
                <p>Dr. Kleiber</p>
            </div>
            
            <nav class="sidebar-menu">
                <div class="menu-section">
                    <div class="menu-section-title">Hauptmenü</div>
                    <a href="index.php" class="menu-item <?= basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : '' ?>">
                        <span class="menu-item-icon">📊</span> Dashboard
                    </a>
                </div>
                
                <div class="menu-section">
                    <div class="menu-section-title">Inhalte</div>
                    <a href="hero.php" class="menu-item <?= basename($_SERVER['PHP_SELF']) == 'hero.php' ? 'active' : '' ?>">
                        <span class="menu-item-icon">🎯</span> Hero-Bereich
                    </a>
                    <a href="infobox.php" class="menu-item <?= basename($_SERVER['PHP_SELF']) == 'infobox.php' ? 'active' : '' ?>">
                        <span class="menu-item-icon">📢</span> Info-Box
                    </a>
                    <a href="opening-hours.php" class="menu-item <?= basename($_SERVER['PHP_SELF']) == 'opening-hours.php' ? 'active' : '' ?>">
                        <span class="menu-item-icon">🕐</span> Öffnungszeiten
                    </a>
                    <a href="services.php" class="menu-item <?= basename($_SERVER['PHP_SELF']) == 'services.php' ? 'active' : '' ?>">
                        <span class="menu-item-icon">⚕️</span> Leistungen
                    </a>
                    <a href="news.php" class="menu-item <?= basename($_SERVER['PHP_SELF']) == 'news.php' ? 'active' : '' ?>">
                        <span class="menu-item-icon">📰</span> Aktuelles
                    </a>
                    <a href="team.php" class="menu-item <?= basename($_SERVER['PHP_SELF']) == 'team.php' ? 'active' : '' ?>">
                        <span class="menu-item-icon">👥</span> Team
                    </a>
                    <a href="testimonials.php" class="menu-item <?= basename($_SERVER['PHP_SELF']) == 'testimonials.php' ? 'active' : '' ?>">
                        <span class="menu-item-icon">⭐</span> Bewertungen
                    </a>
                    <a href="faqs.php" class="menu-item <?= basename($_SERVER['PHP_SELF']) == 'faqs.php' ? 'active' : '' ?>">
                        <span class="menu-item-icon">❓</span> FAQs
                    </a>
                    <a href="gallery.php" class="menu-item <?= basename($_SERVER['PHP_SELF']) == 'gallery.php' ? 'active' : '' ?>">
                        <span class="menu-item-icon">🖼️</span> Galerie
                    </a>
                </div>
                
                <div class="menu-section">
                    <div class="menu-section-title">Seiten</div>
                    <a href="legal.php" class="menu-item <?= basename($_SERVER['PHP_SELF']) == 'legal.php' ? 'active' : '' ?>">
                        <span class="menu-item-icon">⚖️</span> Impressum & Datenschutz
                    </a>
                    <a href="contact.php" class="menu-item <?= basename($_SERVER['PHP_SELF']) == 'contact.php' ? 'active' : '' ?>">
                        <span class="menu-item-icon">📧</span> Kontakt
                    </a>
                </div>
                
                <div class="menu-section">
                    <div class="menu-section-title">Design & Einstellungen</div>
                    <a href="design.php" class="menu-item <?= basename($_SERVER['PHP_SELF']) == 'design.php' ? 'active' : '' ?>">
                        <span class="menu-item-icon">🎨</span> Design
                    </a>
                    <a href="settings.php" class="menu-item <?= basename($_SERVER['PHP_SELF']) == 'settings.php' ? 'active' : '' ?>">
                        <span class="menu-item-icon">⚙️</span> Einstellungen
                    </a>
                    <a href="seo.php" class="menu-item <?= basename($_SERVER['PHP_SELF']) == 'seo.php' ? 'active' : '' ?>">
                        <span class="menu-item-icon">🔍</span> SEO
                    </a>
                </div>
                
                <div class="menu-section">
                    <div class="menu-section-title">Verwaltung</div>
                    <a href="messages.php" class="menu-item <?= basename($_SERVER['PHP_SELF']) == 'messages.php' ? 'active' : '' ?>">
                        <span class="menu-item-icon">💬</span> Nachrichten
                    </a>
                    <a href="appointments.php" class="menu-item <?= basename($_SERVER['PHP_SELF']) == 'appointments.php' ? 'active' : '' ?>">
                        <span class="menu-item-icon">📅</span> Termine
                    </a>
                    <a href="newsletter.php" class="menu-item <?= basename($_SERVER['PHP_SELF']) == 'newsletter.php' ? 'active' : '' ?>">
                        <span class="menu-item-icon">📬</span> Newsletter
                    </a>
                    <a href="users.php" class="menu-item <?= basename($_SERVER['PHP_SELF']) == 'users.php' ? 'active' : '' ?>">
                        <span class="menu-item-icon">👤</span> Benutzer
                    </a>
                    <a href="activity.php" class="menu-item <?= basename($_SERVER['PHP_SELF']) == 'activity.php' ? 'active' : '' ?>">
                        <span class="menu-item-icon">📋</span> Aktivitätslog
                    </a>
                </div>
            </nav>
            
            <div class="sidebar-footer">
                <div class="user-info">
                    <div class="user-avatar">
                        <?= strtoupper(substr($_SESSION['username'], 0, 1)) ?>
                    </div>
                    <div class="user-details">
                        <div class="user-name"><?= escape($_SESSION['username']) ?></div>
                        <div class="user-role"><?= escape($_SESSION['role']) ?></div>
                    </div>
                </div>
                <a href="logout.php" class="btn-logout">Abmelden</a>
            </div>
        </aside>
        
        <main class="main-content">
