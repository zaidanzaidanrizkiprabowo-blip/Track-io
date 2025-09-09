<?php
session_start();
require_once 'config.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Track'io</title>
    <link rel="stylesheet" href="css/styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Desktop Sidebar -->
    <aside class="dashboard-sidebar">
        <div class="sidebar-content">
            <!-- Logo -->
            <div class="sidebar-header">
                <div class="logo">
                    <div class="logo-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M3 3v18h18"/>
                            <path d="M18.7 8l-5.1 5.2-2.8-2.7L7 14.3"/>
                        </svg>
                    </div>
                    <span class="logo-text">Track'io Admin</span>
                </div>
            </div>

            <nav class="sidebar-nav">
                <a href="admin.php" class="nav-item nav-item-active">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                        <polyline points="9,22 9,12 15,12 15,22"/>
                    </svg>
                    Dashboard
                </a>
                <a href="pengguna.php" class="nav-item">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                    </svg>
                    Pengguna
                </a>
            </nav>

            <div class="sidebar-footer">
                <button class="sidebar-action">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/>
                        <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                    </svg>
                    Notifikasi
                    <span class="notification-badge">5</span>
                </button>
                <button class="sidebar-action logout-btn">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                        <polyline points="16,17 21,12 16,7"/>
                        <line x1="21" y1="12" x2="9" y2="12"/>
                    </svg>
                    Keluar
                </button>
            </div>
        </div>
    </aside>

    <header class="mobile-header">
        <div class="mobile-header-content">
            <div class="logo">
                <div class="logo-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M3 3v18h18"/>
                        <path d="M18.7 8l-5.1 5.2-2.8-2.7L7 14.3"/>
                    </svg>
                </div>
                <span class="logo-text">Track'io Admin</span>
            </div>

            <button class="mobile-menu-btn" onclick="toggleMobileMenu()" aria-label="Toggle mobile menu">
                <svg class="menu-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <line x1="3" y1="6" x2="21" y2="6"/>
                    <line x1="3" y1="12" x2="21" y2="12"/>
                    <line x1="3" y1="18" x2="21" y2="18"/>
                </svg>
                <svg class="close-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="display: none;" aria-hidden="true">
                    <line x1="18" y1="6" x2="6" y2="18"/>
                    <line x1="6" y1="6" x2="18" y2="18"/>
                </svg>
            </button>
        </div>

        <div class="mobile-menu" id="mobileMenu">
            <nav class="mobile-nav">
                <a href="admin.html" class="nav-item nav-item-active">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                        <polyline points="9,22 9,12 15,12 15,22"/>
                    </svg>
                    Dashboard
                </a>
                <a href="#" class="nav-item">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                    </svg>
                    Pengguna
                </a>
            </nav>

            <div class="mobile-actions">
                <button class="sidebar-action">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/>
                        <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                    </svg>
                    Notifikasi
                    <span class="notification-badge">5</span>
                </button>
                <button class="sidebar-action logout-btn">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                        <polyline points="16,17 21,12 16,7"/>
                        <line x1="21" y1="12" x2="9" y2="12"/>
                    </svg>
                    Keluar
                </button>
            </div>
        </div>
    </header>

    <div class="dashboard-main">
        <div class="admin-layout">
            <div class="admin-content">
                <div class="welcome-section">
                    <h1 class="welcome-title">Dashboard Admin</h1>
                    <p class="welcome-description">Kelola platform Track'io dan pantau aktivitas pengguna</p>
                </div>

                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-header">
                            <span class="stat-label">Total Pengguna</span>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="stat-icon">
                                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                                <circle cx="9" cy="7" r="4"/>
                                <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                                <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                            </svg>
                        </div>
                        <div class="stat-value primary">125,847</div>
                        <div class="stat-change">+8.2% dari bulan lalu</div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-header">
                            <span class="stat-label">Pengguna Aktif</span>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="stat-icon green">
                                <polyline points="22,7 13.5,15.5 8.5,10.5 2,17"/>
                                <polyline points="16,7 22,7 22,13"/>
                            </svg>
                        </div>
                        <div class="stat-value green">89,234</div>
                        <div class="stat-change">+12.5% dari bulan lalu</div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-header">
                            <span class="stat-label">Total Transaksi</span>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="stat-icon accent">
                                <line x1="12" y1="1" x2="12" y2="23"/>
                                <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
                            </svg>
                        </div>
                        <div class="stat-value accent">2.4M</div>
                        <div class="stat-change">+15.3% dari bulan lalu</div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-header">
                            <span class="stat-label">Revenue</span>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="stat-icon green">
                                <polyline points="22,12 18,12 15,21 9,3 6,12 2,12"/>
                            </svg>
                        </div>
                        <div class="stat-value green">Rp 2.8B</div>
                        <div class="stat-change">+22.1% dari bulan lalu</div>
                    </div>
                </div>

                <div class="dashboard-card">
                    <div class="card-header">
                        <div>
                            <h3 class="card-title">Manajemen Pengguna</h3>
                            <p class="card-description">Kelola akun pengguna dan aktivitas mereka</p>
                        </div>
                        <div class="admin-actions">
                            <button class="btn btn-outline btn-sm">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <polygon points="22,3 2,3 10,12.46 10,19 14,21 14,12.46 22,3"/>
                                </svg>
                                Filter
                            </button>
                            <button class="btn btn-outline btn-sm">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                    <polyline points="7,10 12,15 17,10"/>
                                    <line x1="12" y1="15" x2="12" y2="3"/>
                                </svg>
                                Export
                            </button>
                        </div>
                    </div>
                    <div class="card-content">
                        <div class="search-container">
                            <div class="search-input">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="search-icon">
                                    <circle cx="11" cy="11" r="8"/>
                                    <path d="M21 21l-4.35-4.35"/>
                                </svg>
                                <input type="text" placeholder="Cari pengguna..." class="form-input" id="userSearch">
                            </div>
                        </div>

                        <div class="user-list">
                            <div class="user-item">
                                <div class="user-info">
                                    <div class="user-avatar primary">JD</div>
                                    <div class="user-details">
                                        <p class="user-name">John Doe</p>
                                        <p class="user-email">john.doe@email.com</p>
                                    </div>
                                </div>
                                <div class="user-actions">
                                    <span class="status-badge active">Aktif</span>
                                    <button class="btn btn-ghost btn-sm" aria-label="View user details">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                            <circle cx="12" cy="12" r="3"/>
                                        </svg>
                                    </button>
                                    <button class="btn btn-ghost btn-sm" aria-label="Edit user">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            <div class="user-item">
                                <div class="user-info">
                                    <div class="user-avatar accent">SA</div>
                                    <div class="user-details">
                                        <p class="user-name">Sarah Ahmad</p>
                                        <p class="user-email">sarah.ahmad@email.com</p>
                                    </div>
                                </div>
                                <div class="user-actions">
                                    <span class="status-badge active">Aktif</span>
                                    <button class="btn btn-ghost btn-sm" aria-label="View user details">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                            <circle cx="12" cy="12" r="3"/>
                                        </svg>
                                    </button>
                                    <button class="btn btn-ghost btn-sm" aria-label="Edit user">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            <div class="user-item">
                                <div class="user-info">
                                    <div class="user-avatar red">MB</div>
                                    <div class="user-details">
                                        <p class="user-name">Michael Brown</p>
                                        <p class="user-email">michael.brown@email.com</p>
                                    </div>
                                </div>
                                <div class="user-actions">
                                    <span class="status-badge suspended">Suspended</span>
                                    <button class="btn btn-ghost btn-sm" aria-label="View user details">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                            <circle cx="12" cy="12" r="3"/>
                                        </svg>
                                    </button>
                                    <button class="btn btn-ghost btn-sm" aria-label="Edit user">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="view-all">
                            <button class="btn btn-outline btn-sm">Lihat Semua Pengguna</button>
                        </div>
                    </div>
                </div>

                <div class="dashboard-card">
                    <div class="card-header">
                        <div>
                            <h3 class="card-title">Analitik Sistem</h3>
                            <p class="card-description">Performa dan penggunaan platform</p>
                        </div>
                    </div>
                    <div class="card-content">
                        <div class="analytics-grid">
                            <div class="analytics-item">
                                <p class="analytics-label">Server Uptime</p>
                                <div class="analytics-progress">
                                    <div class="progress-bar">
                                        <div class="progress-fill green" data-width="99.9"></div>
                                    </div>
                                    <span class="analytics-value green">99.9%</span>
                                </div>
                            </div>

                            <div class="analytics-item">
                                <p class="analytics-label">Database Performance</p>
                                <div class="analytics-progress">
                                    <div class="progress-bar">
                                        <div class="progress-fill primary" data-width="85"></div>
                                    </div>
                                    <span class="analytics-value primary">85%</span>
                                </div>
                            </div>

                            <div class="analytics-item">
                                <p class="analytics-label">API Response Time</p>
                                <div class="analytics-progress">
                                    <div class="progress-bar">
                                        <div class="progress-fill accent" data-width="92"></div>
                                    </div>
                                    <span class="analytics-value accent">120ms</span>
                                </div>
                            </div>

                            <div class="analytics-item">
                                <p class="analytics-label">Storage Usage</p>
                                <div class="analytics-progress">
                                    <div class="progress-bar">
                                        <div class="progress-fill orange" data-width="68"></div>
                                    </div>
                                    <span class="analytics-value orange">68%</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="admin-sidebar">
                <div class="dashboard-card">
                    <div class="card-header">
                        <div>
                            <h3 class="card-title">Aksi Cepat</h3>
                            <p class="card-description">Tindakan admin yang sering digunakan</p>
                        </div>
                    </div>
                    <div class="card-content">
                        <div class="quick-actions-vertical">
                            <button class="btn btn-primary btn-full">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                                    <circle cx="9" cy="7" r="4"/>
                                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                                    <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                                </svg>
                                Tambah Pengguna Baru
                            </button>
                            <button class="btn btn-outline btn-full">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                    <polyline points="7,10 12,15 17,10"/>
                                    <line x1="12" y1="15" x2="12" y2="3"/>
                                </svg>
                                Export Data
                            </button>
                            <button class="btn btn-outline btn-full">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="12" cy="12" r="3"/>
                                    <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1 1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/>
                                </svg>
                                Pengaturan Sistem
                            </button>
                        </div>
                    </div>
                </div>

                <div class="dashboard-card">
                    <div class="card-header">
                        <div>
                            <h3 class="card-title">Aktivitas Terbaru</h3>
                            <p class="card-description">Log aktivitas sistem</p>
                        </div>
                    </div>
                    <div class="card-content">
                        <div class="activity-list">
                            <div class="activity-item">
                                <div class="activity-dot green"></div>
                                <div class="activity-content">
                                    <p class="activity-title">Pengguna baru terdaftar</p>
                                    <p class="activity-time">sarah.ahmad@email.com - 2 menit lalu</p>
                                </div>
                            </div>

                            <div class="activity-item">
                                <div class="activity-dot primary"></div>
                                <div class="activity-content">
                                    <p class="activity-title">Backup database selesai</p>
                                    <p class="activity-time">5 menit lalu</p>
                                </div>
                            </div>

                            <div class="activity-item">
                                <div class="activity-dot accent"></div>
                                <div class="activity-content">
                                    <p class="activity-title">Update sistem berhasil</p>
                                    <p class="activity-time">v2.1.3 - 1 jam lalu</p>
                                </div>
                            </div>

                            <div class="activity-item">
                                <div class="activity-dot red"></div>
                                <div class="activity-content">
                                    <p class="activity-title">Akun suspended</p>
                                    <p class="activity-time">michael.brown@email.com - 3 jam lalu</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="dashboard-card">
                    <div class="card-header">
                        <div>
                            <h3 class="card-title">Status Sistem</h3>
                            <p class="card-description">Kondisi infrastruktur saat ini</p>
                        </div>
                    </div>
                    <div class="card-content">
                        <div class="status-list">
                            <div class="status-item">
                                <span class="status-name">Web Server</span>
                                <span class="status-badge online">Online</span>
                            </div>
                            <div class="status-item">
                                <span class="status-name">Database</span>
                                <span class="status-badge online">Online</span>
                            </div>
                            <div class="status-item">
                                <span class="status-name">API Gateway</span>
                                <span class="status-badge online">Online</span>
                            </div>
                            <div class="status-item">
                                <span class="status-name">Payment Service</span>
                                <span class="status-badge maintenance">Maintenance</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleMobileMenu() {
            const menu = document.getElementById('mobileMenu');
            const menuIcon = document.querySelector('.menu-icon');
            const closeIcon = document.querySelector('.close-icon');

            if (menu.style.display === 'block') {
                menu.style.display = 'none';
                menuIcon.style.display = 'block';
                closeIcon.style.display = 'none';
            } else {
                menu.style.display = 'block';
                menuIcon.style.display = 'none';
                closeIcon.style.display = 'block';
            }
        }

        // Set progress bar widths
        document.addEventListener('DOMContentLoaded', function() {
            const progressFills = document.querySelectorAll('.progress-fill[data-width]');
            progressFills.forEach(fill => {
                const width = fill.getAttribute('data-width');
                fill.style.width = width + '%';
            });
        });

        // Logout functionality
        document.querySelectorAll('.logout-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                window.location.href = 'index.php';
            });
        });
    </script>
</body>
</html>
