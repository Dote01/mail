<?php include 'includes/header.php'; ?>

<!-- Hero Section -->
<div class="hero-section">
    <div class="container">
        <div class="row align-items-center min-vh-75">
            <div class="col-lg-6">
                <div class="hero-content">
                    <h1 class="hero-title">
                        <span class="text-gradient">📧 Mail Management</span><br>
                        <span class="text-white">System</span>
                    </h1>
                    <p class="hero-subtitle text-white-50 mb-4">
                        Streamline your organizational communication with our modern,
                        efficient mail management platform. Track, manage, and approve
                        mail submissions with ease.
                    </p>
                    <div class="hero-buttons">
                        <a href="submit-mail.php" class="btn btn-light btn-lg me-3 mb-2">
                            <i class="fas fa-paper-plane me-2"></i>Submit Mail
                        </a>
                        <a href="view-mails.php" class="btn btn-outline-light btn-lg mb-2">
                            <i class="fas fa-eye me-2"></i>View All Mails
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="hero-image text-center">
                    <div class="floating-card">
                        <div class="card shadow-lg border-0">
                            <div class="card-body p-4">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="status-indicator bg-success me-3"></div>
                                    <div>
                                        <h6 class="mb-0">System Status</h6>
                                        <small class="text-muted">All systems operational</small>
                                    </div>
                                </div>
                                <div class="stats-row">
                                    <div class="stat-item">
                                        <h4 class="text-primary mb-0">24/7</h4>
                                        <small>Available</small>
                                    </div>
                                    <div class="stat-item">
                                        <h4 class="text-success mb-0">100%</h4>
                                        <small>Secure</small>
                                    </div>
                                    <div class="stat-item">
                                        <h4 class="text-info mb-0">Fast</h4>
                                        <small>Processing</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Features Section -->
<div class="features-section py-5">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center mb-5">
                <h2 class="section-title">🚀 Powerful Features</h2>
                <p class="section-subtitle text-muted">
                    Everything you need to manage organizational mail efficiently
                </p>
            </div>
        </div>

        <div class="row g-4">
            <!-- Submit Mail Feature -->
            <div class="col-lg-4 col-md-6">
                <div class="feature-card h-100">
                    <div class="feature-icon bg-primary">
                        📬
                    </div>
                    <h4 class="feature-title">Submit Mail</h4>
                    <p class="feature-description">
                        Easy-to-use form for submitting mail with file attachments.
                        Support for PDF, DOCX, and image files up to 2MB.
                    </p>
                    <div class="feature-list">
                        <div class="feature-item">✓ File attachments</div>
                        <div class="feature-item">✓ Instant confirmation</div>
                        <div class="feature-item">✓ Reference tracking</div>
                    </div>
                    <a href="submit-mail.php" class="btn btn-primary btn-feature">
                        Get Started <i class="fas fa-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>

            <!-- View Mails Feature -->
            <div class="col-lg-4 col-md-6">
                <div class="feature-card h-100">
                    <div class="feature-icon bg-info">
                        📋
                    </div>
                    <h4 class="feature-title">Mail Tracking</h4>
                    <p class="feature-description">
                        Comprehensive view of all submitted mails with real-time
                        status updates and detailed information.
                    </p>
                    <div class="feature-list">
                        <div class="feature-item">✓ Status tracking</div>
                        <div class="feature-item">✓ Search & filter</div>
                        <div class="feature-item">✓ Detailed view</div>
                    </div>
                    <a href="view-mails.php" class="btn btn-info btn-feature">
                        View Mails <i class="fas fa-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>

            <!-- Dashboard Feature -->
            <div class="col-lg-4 col-md-6">
                <div class="feature-card h-100">
                    <div class="feature-icon bg-success">
                        📊
                    </div>
                    <h4 class="feature-title">Leader Dashboard</h4>
                    <p class="feature-description">
                        Advanced dashboard for leaders to review, approve, and
                        manage mail summaries with bulk actions.
                    </p>
                    <div class="feature-list">
                        <div class="feature-item">✓ Bulk approvals</div>
                        <div class="feature-item">✓ Summary review</div>
                        <div class="feature-item">✓ Action tracking</div>
                    </div>
                    <a href="leader-dashboard.php" class="btn btn-success btn-feature">
                        Access Dashboard <i class="fas fa-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Stats Section -->
<div class="stats-section py-5">
    <div class="container">
        <div class="row text-center">
            <div class="col-md-3 col-6 mb-4">
                <div class="stat-card">
                    <div class="stat-number text-primary">24/7</div>
                    <div class="stat-label">System Availability</div>
                </div>
            </div>
            <div class="col-md-3 col-6 mb-4">
                <div class="stat-card">
                    <div class="stat-number text-success">100%</div>
                    <div class="stat-label">Data Security</div>
                </div>
            </div>
            <div class="col-md-3 col-6 mb-4">
                <div class="stat-card">
                    <div class="stat-number text-info">2MB</div>
                    <div class="stat-label">Max File Size</div>
                </div>
            </div>
            <div class="col-md-3 col-6 mb-4">
                <div class="stat-card">
                    <div class="stat-number text-warning">Fast</div>
                    <div class="stat-label">Processing Speed</div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
