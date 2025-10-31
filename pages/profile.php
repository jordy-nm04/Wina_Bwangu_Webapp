<?php
$page_title = "Profile";
$page = 'profile';
?>

<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <h2>
                <i class="fas fa-user me-2"></i>
                Profile
            </h2>
            <div class="text-muted">
                <small id="current-datetime"></small>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-6">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">
                    <i class="fas fa-id-card me-2"></i>
                    Your Information
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <small class="text-muted d-block">Name</small>
                        <strong><?php echo htmlspecialchars($current_user['first_name'] . ' ' . $current_user['last_name']); ?></strong>
                    </div>
                    <div class="col-md-6 mb-3">
                        <small class="text-muted d-block">Username</small>
                        <strong><?php echo htmlspecialchars($current_user['username']); ?></strong>
                    </div>
                    <div class="col-md-6 mb-3">
                        <small class="text-muted d-block">Email</small>
                        <strong><?php echo htmlspecialchars($current_user['email']); ?></strong>
                    </div>
                    <div class="col-md-6 mb-3">
                        <small class="text-muted d-block">Role</small>
                        <span class="badge bg-secondary"><?php echo htmlspecialchars(ucfirst($current_user['role'])); ?></span>
                    </div>
                    <div class="col-md-6 mb-3">
                        <small class="text-muted d-block">Booth</small>
                        <strong><?php echo htmlspecialchars($current_user['booth_name'] ?? 'N/A'); ?></strong>
                    </div>
                    <div class="col-md-6 mb-3">
                        <small class="text-muted d-block">Location</small>
                        <strong><?php echo htmlspecialchars($current_user['location'] ?? 'N/A'); ?></strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
