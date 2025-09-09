<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Kelola target keuangan Anda dengan Track'io - Tetapkan tujuan, pantau progress, dan capai impian finansial Anda.">
    <title>Target - Track'io</title>
    <link rel="stylesheet" href="css/styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <aside class="dashboard-sidebar">
        <div class="sidebar-content">
            <div class="sidebar-header">
                <div class="logo">
                    <div class="logo-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M3 3v18h18"/>
                            <path d="M18.7 8l-5.1 5.2-2.8-2.7L7 14.3"/>
                        </svg>
                    </div>
                    <span class="logo-text">Track'io</span>
                </div>
            </div>

            <nav class="sidebar-nav">
                <a href="dashboard.php" class="nav-item">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                        <polyline points="9,22 9,12 15,12 15,22"/>
                    </svg>
                    Dashboard
                </a>
                <a href="transactions.php" class="nav-item">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="1" y="4" width="22" height="16" rx="2" ry="2"/>
                        <line x1="1" y1="10" x2="23" y2="10"/>
                    </svg>
                    Transaksi
                </a>
                <a href="analytics.php" class="nav-item">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M21.21 15.89A10 10 0 1 1 8 2.83"/>
                        <path d="M22 12A10 10 0 0 0 12 2v10z"/>
                    </svg>
                    Analitik
                </a>
                <a href="targets.php" class="nav-item nav-item-active">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"/>
                        <path d="M9 12l2 2 4-4"/>
                    </svg>
                    Target
                </a>
            </nav>

            <div class="sidebar-footer">
                <button class="sidebar-action">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/>
                        <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                    </svg>
                    Notifikasi
                    <span class="notification-badge">3</span>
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
                <span class="logo-text">Track'io</span>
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
                <a href="dashboard.html" class="nav-item">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                        <polyline points="9,22 9,12 15,12 15,22"/>
                    </svg>
                    Dashboard
                </a>
                <a href="transactions.html" class="nav-item">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="1" y="4" width="22" height="16" rx="2" ry="2"/>
                        <line x1="1" y1="10" x2="23" y2="10"/>
                    </svg>
                    Transaksi
                </a>
                <a href="analytics.html" class="nav-item">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M21.21 15.89A10 10 0 1 1 8 2.83"/>
                        <path d="M22 12A10 10 0 0 0 12 2v10z"/>
                    </svg>
                    Analitik
                </a>
                <a href="targets.html" class="nav-item nav-item-active">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"/>
                        <path d="M9 12l2 2 4-4"/>
                    </svg>
                    Target
                </a>
            </nav>

            <div class="mobile-actions">
                <button class="sidebar-action">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/>
                        <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                    </svg>
                    Notifikasi
                    <span class="notification-badge">3</span>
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
        <div class="dashboard-content">
             Header 
            <div class="page-header">
                <div class="page-header-content">
                    <div>
                        <h1 class="page-title">Target Keuangan</h1>
                        <p class="page-description">Tetapkan dan pantau progress tujuan keuangan Anda</p>
                    </div>
                    <button class="btn btn-primary" aria-label="Tambah target keuangan baru">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <line x1="12" y1="5" x2="12" y2="19"/>
                            <line x1="5" y1="12" x2="19" y2="12"/>
                        </svg>
                        Tambah Target Baru
                    </button>
                </div>
            </div>

            <div class="summary-grid">
                <div class="summary-card">
                    <div class="summary-header">
                        <span class="summary-label">Total Target</span>
                    </div>
                    <div class="summary-value">5</div>
                    <div class="summary-period">3 aktif, 2 tercapai</div>
                </div>

                <div class="summary-card">
                    <div class="summary-header">
                        <span class="summary-label">Total Nilai Target</span>
                    </div>
                    <div class="summary-value primary">Rp 25M</div>
                    <div class="summary-period">Target yang sedang berjalan</div>
                </div>

                <div class="summary-card">
                    <div class="summary-header">
                        <span class="summary-label">Progress Rata-rata</span>
                    </div>
                    <div class="summary-value accent">68%</div>
                    <div class="summary-period">Dari semua target aktif</div>
                </div>
            </div>

            <div class="dashboard-card">
                <div class="card-header">
                    <div>
                        <h3 class="card-title">Target Aktif</h3>
                        <p class="card-description">Target yang sedang dalam progress</p>
                    </div>
                </div>
                <div class="card-content">
                    <div class="targets-list">
                        <div class="target-item">
                            <div class="target-header">
                                <div class="target-info">
                                    <div class="target-icon primary">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                            <circle cx="12" cy="12" r="10"/>
                                            <path d="M9 12l2 2 4-4"/>
                                        </svg>
                                    </div>
                                    <div class="target-details">
                                        <h3 class="target-name">Dana Darurat</h3>
                                        <p class="target-amount">Target: Rp 10.000.000</p>
                                    </div>
                                </div>
                                <div class="target-actions">
                                    <span class="priority-badge high">Prioritas Tinggi</span>
                                <button class="btn btn-ghost btn-sm" aria-label="Edit target Dana Darurat">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                    </svg>
                                </button>
                                </div>
                            </div>

                            <div class="target-progress">
                                <div class="progress-info">
                                    <span class="progress-label">Progress</span>
                                    <span class="progress-amount">Rp 7.500.000 / Rp 10.000.000</span>
                                </div>
                                <div class="progress-bar">
                                    <div class="progress-fill primary" data-width="75"></div>
                                </div>
                                <div class="progress-details">
                                    <span class="progress-percentage primary">75% tercapai</span>
                                    <span class="progress-remaining">Sisa: Rp 2.500.000</span>
                                </div>
                            </div>

                            <div class="target-stats">
                                <div class="target-stat">
                                    <p class="stat-label">Target Tanggal</p>
                                    <p class="stat-value">31 Maret 2025</p>
                                </div>
                                <div class="target-stat">
                                    <p class="stat-label">Kontribusi Bulanan</p>
                                    <p class="stat-value">Rp 1.250.000</p>
                                </div>
                                <div class="target-stat">
                                    <p class="stat-label">Estimasi Selesai</p>
                                    <p class="stat-value green">Februari 2025</p>
                                </div>
                            </div>
                        </div>

                        <div class="target-item">
                            <div class="target-header">
                                <div class="target-info">
                                    <div class="target-icon accent">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                                            <line x1="16" y1="2" x2="16" y2="6"/>
                                            <line x1="8" y1="2" x2="8" y2="6"/>
                                            <line x1="3" y1="10" x2="21" y2="10"/>
                                        </svg>
                                    </div>
                                    <div class="target-details">
                                        <h3 class="target-name">Liburan Bali</h3>
                                        <p class="target-amount">Target: Rp 5.000.000</p>
                                    </div>
                                </div>
                                <div class="target-actions">
                                    <span class="priority-badge medium">Prioritas Sedang</span>
                                    <button class="btn btn-ghost btn-sm" aria-label="Edit target Liburan Bali">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            <div class="target-progress">
                                <div class="progress-info">
                                    <span class="progress-label">Progress</span>
                                    <span class="progress-amount">Rp 2.250.000 / Rp 5.000.000</span>
                                </div>
                                <div class="progress-bar">
                                    <div class="progress-fill accent" data-width="45"></div>
                                </div>
                                <div class="progress-details">
                                    <span class="progress-percentage accent">45% tercapai</span>
                                    <span class="progress-remaining">Sisa: Rp 2.750.000</span>
                                </div>
                            </div>

                            <div class="target-stats">
                                <div class="target-stat">
                                    <p class="stat-label">Target Tanggal</p>
                                    <p class="stat-value">15 Juni 2025</p>
                                </div>
                                <div class="target-stat">
                                    <p class="stat-label">Kontribusi Bulanan</p>
                                    <p class="stat-value">Rp 500.000</p>
                                </div>
                                <div class="target-stat">
                                    <p class="stat-label">Estimasi Selesai</p>
                                    <p class="stat-value green">Mei 2025</p>
                                </div>
                            </div>
                        </div>

                        <div class="target-item">
                            <div class="target-header">
                                <div class="target-info">
                                    <div class="target-icon green">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                            <polyline points="22,12 18,12 15,21 9,3 6,12 2,12"/>
                                        </svg>
                                    </div>
                                    <div class="target-details">
                                        <h3 class="target-name">Investasi Saham</h3>
                                        <p class="target-amount">Target: Rp 10.000.000</p>
                                    </div>
                                </div>
                                <div class="target-actions">
                                    <span class="priority-badge long-term">Jangka Panjang</span>
                                    <button class="btn btn-ghost btn-sm" aria-label="Edit target Investasi Saham">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            <div class="target-progress">
                                <div class="progress-info">
                                    <span class="progress-label">Progress</span>
                                    <span class="progress-amount">Rp 6.800.000 / Rp 10.000.000</span>
                                </div>
                                <div class="progress-bar">
                                    <div class="progress-fill green" data-width="68"></div>
                                </div>
                                <div class="progress-details">
                                    <span class="progress-percentage green">68% tercapai</span>
                                    <span class="progress-remaining">Sisa: Rp 3.200.000</span>
                                </div>
                            </div>

                            <div class="target-stats">
                                <div class="target-stat">
                                    <p class="stat-label">Target Tanggal</p>
                                    <p class="stat-value">31 Desember 2025</p>
                                </div>
                                <div class="target-stat">
                                    <p class="stat-label">Kontribusi Bulanan</p>
                                    <p class="stat-value">Rp 800.000</p>
                                </div>
                                <div class="target-stat">
                                    <p class="stat-label">Estimasi Selesai</p>
                                    <p class="stat-value green">Oktober 2025</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="dashboard-card">
                <div class="card-header">
                    <div>
                        <h3 class="card-title">Target Tercapai</h3>
                        <p class="card-description">Target yang sudah berhasil diselesaikan</p>
                    </div>
                </div>
                <div class="card-content">
                    <div class="completed-targets">
                        <div class="completed-target">
                            <div class="completed-info">
                                <div class="completed-icon">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                                        <polyline points="22,4 12,14.01 9,11.01"/>
                                    </svg>
                                </div>
                                <div class="completed-details">
                                    <p class="completed-name">Laptop Baru</p>
                                    <p class="completed-date">Tercapai pada 15 November 2024</p>
                                </div>
                            </div>
                            <div class="completed-amount">
                                <p class="completed-value">Rp 15.000.000</p>
                                <span class="completed-badge">Selesai</span>
                            </div>
                        </div>

                        <div class="completed-target">
                            <div class="completed-info">
                                <div class="completed-icon">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                                        <polyline points="22,4 12,14.01 9,11.01"/>
                                    </svg>
                                </div>
                                <div class="completed-details">
                                    <p class="completed-name">Motor Baru</p>
                                    <p class="completed-date">Tercapai pada 28 September 2024</p>
                                </div>
                            </div>
                            <div class="completed-amount">
                                <p class="completed-value">Rp 25.000.000</p>
                                <span class="completed-badge">Selesai</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="dashboard-card">
                <div class="card-header">
                    <div>
                        <h3 class="card-title">Tambah Target Cepat</h3>
                        <p class="card-description">Buat target keuangan baru dengan mudah</p>
                    </div>
                </div>
                <div class="card-content">
                    <div class="target-form">
                        <div class="form-column">
                            <div class="form-group">
                                <label for="target-name" class="form-label">Nama Target</label>
                                <input type="text" id="target-name" class="form-input" placeholder="Contoh: Dana Pendidikan">
                            </div>
                            <div class="form-group">
                                <label for="target-amount" class="form-label">Jumlah Target (Rp)</label>
                                <input type="number" id="target-amount" class="form-input" placeholder="5000000">
                            </div>
                            <div class="form-group">
                                <label for="target-date" class="form-label">Target Tanggal</label>
                                <input type="date" id="target-date" class="form-input">
                            </div>
                        </div>
                        <div class="form-column">
                            <div class="form-group">
                                <label for="target-priority" class="form-label">Prioritas</label>
                                <select id="target-priority" class="form-select" aria-label="Pilih prioritas target">
                                    <option value="">Pilih prioritas</option>
                                    <option value="high">Tinggi</option>
                                    <option value="medium">Sedang</option>
                                    <option value="low">Rendah</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="monthly-contribution" class="form-label">Kontribusi Bulanan (Rp)</label>
                                <input type="number" id="monthly-contribution" class="form-input" placeholder="500000">
                            </div>
                            <div class="form-group form-submit">
                                <button class="btn btn-primary btn-full" aria-label="Buat target keuangan baru">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <line x1="12" y1="5" x2="12" y2="19"/>
                                        <line x1="5" y1="12" x2="19" y2="12"/>
                                    </svg>
                                    Buat Target
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Set progress bar widths
        document.addEventListener('DOMContentLoaded', function() {
            const progressFills = document.querySelectorAll('.progress-fill[data-width]');
            progressFills.forEach(fill => {
                const width = fill.getAttribute('data-width');
                fill.style.width = width + '%';
            });
        });

        // Mobile menu toggle functionality
        function toggleMobileMenu() {
            const mobileMenu = document.getElementById('mobileMenu');
            const menuIcon = document.querySelector('.menu-icon');
            const closeIcon = document.querySelector('.close-icon');

            if (mobileMenu.style.display === 'block') {
                mobileMenu.style.display = 'none';
                menuIcon.style.display = 'block';
                closeIcon.style.display = 'none';
            } else {
                mobileMenu.style.display = 'block';
                menuIcon.style.display = 'none';
                closeIcon.style.display = 'block';
            }
        }

        // Close mobile menu when clicking outside
        document.addEventListener('click', function(event) {
            const mobileMenu = document.getElementById('mobileMenu');
            const mobileMenuBtn = document.querySelector('.mobile-menu-btn');

            if (!mobileMenu.contains(event.target) && !mobileMenuBtn.contains(event.target)) {
                mobileMenu.style.display = 'none';
                document.querySelector('.menu-icon').style.display = 'block';
                document.querySelector('.close-icon').style.display = 'none';
            }
        });
    </script>
</body>
</html>
