<?php
$page_title = "Developers";
?>

<?php include 'includes/header.php'; ?>

<div class="row mb-4">
    <div class="col-12">
        <h2 class="fw-bold text-primary mb-3"><i class="fas fa-users me-2"></i>Project Developers</h2>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-4 col-md-6">
        <div class="card h-100 text-center border-0 shadow">
            <div class="card-body py-5">
                <div class="avatar mx-auto mb-3">
                    <i class="fas fa-user-tie fa-4x text-primary"></i>
                </div>
                <h5 class="card-title">Lead Developer</h5>
                <h6 class="text-primary mb-3">John Doe</h6>
                <p class="card-text text-muted">
                    Full-stack developer responsible for system architecture, 
                    database design, and core functionality.
                </p>
                <div class="mb-3">
                    <span class="badge bg-primary me-1">PHP</span>
                    <span class="badge bg-success me-1">MySQL</span>
                    <span class="badge bg-info">Bootstrap</span>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4 col-md-6">
        <div class="card h-100 text-center border-0 shadow">
            <div class="card-body py-5">
                <div class="avatar mx-auto mb-3">
                    <i class="fas fa-laptop-code fa-4x text-success"></i>
                </div>
                <h5 class="card-title">Frontend Developer</h5>
                <h6 class="text-success mb-3">Jane Smith</h6>
                <p class="card-text text-muted">
                    UI/UX designer and frontend specialist. Created responsive 
                    design and improved user experience.
                </p>
                <div class="mb-3">
                    <span class="badge bg-info me-1">HTML/CSS</span>
                    <span class="badge bg-warning me-1">Bootstrap</span>
                    <span class="badge bg-light text-dark">JavaScript</span>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4 col-md-6">
        <div class="card h-100 text-center border-0 shadow">
            <div class="card-body py-5">
                <div class="avatar mx-auto mb-3">
                    <i class="fas fa-database fa-4x text-warning"></i>
                </div>
                <h5 class="card-title">Database Specialist</h5>
                <h6 class="text-warning mb-3">Mike Johnson</h6>
                <p class="card-text text-muted">
                    Database administrator and backend developer. Designed 
                    optimized queries and data relationships.
                </p>
                <div class="mb-3">
                    <span class="badge bg-secondary me-1">MySQL</span>
                    <span class="badge bg-dark text-white me-1">SQL</span>
                    <span class="badge bg-primary">PHP</span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-5">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0"><i class="fas fa-code-branch me-2"></i>Version Information</h5>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-md-3 mb-3">
                        <h4 class="text-primary">1.0.0</h4>
                        <p class="text-muted mb-0">Initial Release</p>
                    </div>
                    <div class="col-md-3 mb-3">
                        <h4 class="text-success">100%</h4>
                        <p class="text-muted mb-0">Features Complete</p>
                    </div>
                    <div class="col-md-3 mb-3">
                        <h4 class="text-info">0 Issues</h4>
                        <p class="text-muted mb-0">Production Ready</p>
                    </div>
                    <div class="col-md-3 mb-3">
                        <h4 class="text-warning">WAMP 3.4.0</h4>
                        <p class="text-muted mb-0">Tested Compatible</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>