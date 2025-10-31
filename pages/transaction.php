<?php
$page_title = "New Transaction";
$page = 'transaction';
?>

<style>
 /* Increase contrast for small/helper text on dark headers */
 .card-header.bg-primary.text-white small,
 .card-header.bg-success.text-white small,
 .card-header.bg-info.text-white small,
 .card-header.bg-dark.text-white small,
 .card-header.bg-warning.text-white small,
 .card-header.bg-secondary.text-white small {
     color: rgba(255,255,255,0.85) !important;
 }

 /* Make muted text slightly brighter in dark backgrounds */
 .bg-primary .text-muted,
 .bg-success .text-muted,
 .bg-info .text-muted,
 .bg-dark .text-muted,
 .bg-warning .text-muted,
 .bg-secondary .text-muted {
     color: rgba(255,255,255,0.75) !important;
 }
</style>

<div class="row">
    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">
                    <i class="fas fa-plus-circle me-2"></i>
                    New Transaction Entry
                </h4>
                <small id="current-datetime" class="text-white-50"></small>
            </div>
            <div class="card-body">
                <div id="transaction_feedback" class="mb-3"></div>
                <form id="transactionForm" novalidate>
                    <div class="row">
                        <!-- Mobile Booth Selection -->
                        <div class="col-md-6 mb-3">
                            <label for="booth_id" class="form-label">
                                <i class="fas fa-store me-1"></i>
                                Mobile Booth <span class="text-danger">*</span>
                            </label>
                            <select class="form-select" id="booth_id" name="booth_id" required>
                                <option value="">Select Mobile Booth</option>
                            </select>
                            <div class="invalid-feedback">
                                Please select a mobile booth.
                            </div>
                        </div>

                        <!-- Location Display -->
                        <div class="col-md-6 mb-3">
                            <label for="location" class="form-label">
                                <i class="fas fa-map-marker-alt me-1"></i>
                                Location
                            </label>
                            <input type="text" class="form-control" id="location" readonly>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Service Selection -->
                        <div class="col-md-6 mb-3">
                            <label for="service_id" class="form-label">
                                <i class="fas fa-credit-card me-1"></i>
                                Service <span class="text-danger">*</span>
                            </label>
                            <select class="form-select" id="service_id" name="service_id" required>
                                <option value="">Select Service</option>
                            </select>
                            <div class="invalid-feedback">
                                Please select a service.
                            </div>
                        </div>

                        <!-- Revenue Per Kwacha Display -->
                        <div class="col-md-6 mb-3">
                            <label for="revenue_per_kwacha" class="form-label">
                                <i class="fas fa-percentage me-1"></i>
                                Revenue Per Kwacha
                            </label>
                            <input type="text" class="form-control" id="revenue_per_kwacha" readonly>
                        </div>
                    </div>

                    <!-- Transaction Amount -->
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="transaction_amount" class="form-label">
                                <i class="fas fa-money-bill-wave me-1"></i>
                                Transaction Amount (ZMW) <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">ZMW</span>
                                <input type="number" 
                                       class="form-control" 
                                       id="transaction_amount" 
                                       name="transaction_amount" 
                                       step="0.01" 
                                       min="0" 
                                       required>
                            </div>
                            <div class="invalid-feedback">
                                Please enter a valid transaction amount.
                            </div>
                        </div>

                        <!-- Remaining Limit Display -->
                        <div class="col-md-6 mb-3">
                            <label for="remaining_limit" class="form-label">
                                <i class="fas fa-chart-line me-1"></i>
                                Remaining Monthly Limit
                            </label>
                            <input type="text" class="form-control" id="remaining_limit" readonly>
                        </div>
                    </div>

                    <!-- Calculation Results -->
                    <div class="card bg-light mb-3">
                        <div class="card-header">
                            <h6 class="mb-0">
                                <i class="fas fa-calculator me-2"></i>
                                Transaction Calculations
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="text-center">
                                        <h6 class="text-muted">Revenue Generated</h6>
                                        <h5 class="text-success" id="revenue_display">ZMW 0.00</h5>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="text-center">
                                        <h6 class="text-muted">Tax Amount (15%)</h6>
                                        <h5 class="text-warning" id="tax_display">ZMW 0.00</h5>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="text-center">
                                        <h6 class="text-muted">Net Revenue</h6>
                                        <h5 class="text-info" id="net_revenue_display">ZMW 0.00</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tax Obligation Bar -->
                    <div class="mb-3">
                        <label class="form-label">
                            <i class="fas fa-chart-bar me-1"></i>
                            Tax Obligation Visualization
                        </label>
                        <div class="progress" style="height: 25px;">
                            <div class="progress-bar bg-success" id="revenue_bar" style="width: 0%">
                                Revenue
                            </div>
                            <div class="progress-bar bg-warning" id="tax_bar" style="width: 0%">
                                Tax (15%)
                            </div>
                        </div>
                        <small class="text-muted">
                            Green: Revenue Generated | Yellow: Tax Obligation
                        </small>
                    </div>

                    <!-- Form Actions -->
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <button type="button" class="btn btn-secondary me-md-2" onclick="resetForm()">
                            <i class="fas fa-undo me-1"></i>
                            Reset Form
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i>
                            Submit Transaction
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <!-- Service Limits Card -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0">
                    <i class="fas fa-chart-pie me-2"></i>
                    Service Limits
                </h5>
            </div>
            <div class="card-body">
                <div id="service_limits_container">
                    <div class="text-center text-muted">
                        <i class="fas fa-spinner fa-spin fa-2x mb-2"></i>
                        <p>Loading service limits...</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Transactions -->
        <div class="card shadow-sm">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">
                    <i class="fas fa-history me-2"></i>
                    Recent Transactions
                </h5>
            </div>
            <div class="card-body">
                <div id="recent_transactions_container">
                    <div class="text-center text-muted">
                        <i class="fas fa-spinner fa-spin fa-2x mb-2"></i>
                        <p>Loading recent transactions...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Transaction form functionality
function initTransactionPage() {
    loadBooths();
    loadServiceLimits();
    loadRecentTransactions();

    const boothEl = document.getElementById('booth_id');
    const serviceEl = document.getElementById('service_id');
    const amountEl = document.getElementById('transaction_amount');
    const formEl = document.getElementById('transactionForm');

    if (boothEl) {
        boothEl.addEventListener('change', function() {
            loadServicesForBooth(this.value);
            updateLocation();
        });
    }

    if (serviceEl) {
        serviceEl.addEventListener('change', function() {
            updateRevenueRate();
            updateRemainingLimit();
        });
    }

    if (amountEl) {
        amountEl.addEventListener('input', function() {
            calculateTransaction();
        });
    }

    // Do not attach a page-level submit handler here. The global handler in assets/js/app.js
    // listens for #transactionForm submissions and will process the request.
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initTransactionPage);
} else {
    // DOM already loaded
    initTransactionPage();
}

function loadBooths() {
    fetch('api/booths.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const boothSelect = document.getElementById('booth_id');
                boothSelect.innerHTML = '<option value="">Select Mobile Booth</option>';
                
                data.data.forEach(booth => {
                    const option = document.createElement('option');
                    option.value = booth.booth_id;
                    option.textContent = `${booth.booth_name} - ${booth.location}`;
                    boothSelect.appendChild(option);
                });
            } else {
                toastr.error('Failed to load booths');
            }
        })
        .catch(error => {
            console.error('Error loading booths:', error);
            toastr.error('Error loading booths');
        });
}

function loadServicesForBooth(boothId) {
    const serviceSelect = document.getElementById('service_id');
    serviceSelect.innerHTML = '<option value="">Select Service</option>';
    
    if (!boothId) {
        return;
    }
    
    fetch(`api/services.php?booth_id=${boothId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                data.data.forEach(service => {
                    const option = document.createElement('option');
                    option.value = service.service_id;
                    option.textContent = service.service_name;
                    option.dataset.revenueRate = service.revenue_per_kwacha;
                    option.dataset.monthlyLimit = service.monthly_limit;
                    serviceSelect.appendChild(option);
                });
            } else {
                toastr.error('Failed to load services');
            }
        })
        .catch(error => {
            console.error('Error loading services:', error);
            toastr.error('Error loading services');
        });
}

function updateLocation() {
    const boothSelect = document.getElementById('booth_id');
    const locationInput = document.getElementById('location');
    
    if (boothSelect.value) {
        const selectedOption = boothSelect.options[boothSelect.selectedIndex];
        const boothText = selectedOption.textContent;
        const location = boothText.split(' - ')[1] || '';
        locationInput.value = location;
    } else {
        locationInput.value = '';
    }
}

function updateRevenueRate() {
    const serviceSelect = document.getElementById('service_id');
    const revenueInput = document.getElementById('revenue_per_kwacha');
    
    if (serviceSelect.value) {
        const selectedOption = serviceSelect.options[serviceSelect.selectedIndex];
        const revenueRate = selectedOption.dataset.revenueRate || '0';
        revenueInput.value = `${(parseFloat(revenueRate) * 100).toFixed(2)}%`;
    } else {
        revenueInput.value = '';
    }
    
    calculateTransaction();
}

function updateRemainingLimit() {
    const serviceSelect = document.getElementById('service_id');
    const remainingLimitInput = document.getElementById('remaining_limit');
    
    if (serviceSelect.value) {
        const selectedOption = serviceSelect.options[serviceSelect.selectedIndex];
        const monthlyLimit = parseFloat(selectedOption.dataset.monthlyLimit || '0');
        
        // For now, show the full limit. In a real app, you'd calculate used amount
        remainingLimitInput.value = `ZMW ${monthlyLimit.toLocaleString()}`;
    } else {
        remainingLimitInput.value = '';
    }
}

function calculateTransaction() {
    const amount = parseFloat(document.getElementById('transaction_amount').value) || 0;
    const serviceSelect = document.getElementById('service_id');
    
    if (!serviceSelect.value) {
        resetCalculations();
        return;
    }
    
    const selectedOption = serviceSelect.options[serviceSelect.selectedIndex];
    const revenueRate = parseFloat(selectedOption.dataset.revenueRate || '0');
    
    const revenue = amount * revenueRate;
    const tax = revenue * 0.15; // 15% tax
    const netRevenue = revenue - tax;
    
    // Update displays
    document.getElementById('revenue_display').textContent = `ZMW ${revenue.toFixed(2)}`;
    document.getElementById('tax_display').textContent = `ZMW ${tax.toFixed(2)}`;
    document.getElementById('net_revenue_display').textContent = `ZMW ${netRevenue.toFixed(2)}`;
    
    // Update progress bar
    const total = revenue;
    const revenuePercentage = total > 0 ? (revenue / total) * 100 : 0;
    const taxPercentage = total > 0 ? (tax / total) * 100 : 0;
    
    document.getElementById('revenue_bar').style.width = `${revenuePercentage}%`;
    document.getElementById('tax_bar').style.width = `${taxPercentage}%`;
}

function resetCalculations() {
    document.getElementById('revenue_display').textContent = 'ZMW 0.00';
    document.getElementById('tax_display').textContent = 'ZMW 0.00';
    document.getElementById('net_revenue_display').textContent = 'ZMW 0.00';
    
    document.getElementById('revenue_bar').style.width = '0%';
    document.getElementById('tax_bar').style.width = '0%';
}

function submitTransaction() {
    const form = document.getElementById('transactionForm');
    
    if (!form.checkValidity()) {
        form.classList.add('was-validated');
        return;
    }
    
    const formData = {
        booth_id: parseInt(document.getElementById('booth_id').value),
        service_id: parseInt(document.getElementById('service_id').value),
        transaction_amount: parseFloat(document.getElementById('transaction_amount').value)
    };
    
    fetch('api/transactions.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(formData)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            toastr.success(`Transaction ${data.data.transaction_code} created successfully!`);
            const fb = document.getElementById('transaction_feedback');
            fb.innerHTML = `
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    Transaction <strong>${data.data.transaction_code}</strong> created successfully.
                    <a href="index.php?page=transactions" class="alert-link ms-2">View all transactions</a>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            `;
            resetForm();
            loadServiceLimits();
            loadRecentTransactions();
        } else {
            toastr.error(data.error || 'Failed to create transaction');
        }
    })
    .catch(error => {
        console.error('Error creating transaction:', error);
        toastr.error('Error creating transaction');
    });
}

function resetForm() {
    const form = document.getElementById('transactionForm');
    form.reset();
    form.classList.remove('was-validated');
    
    document.getElementById('location').value = '';
    document.getElementById('revenue_per_kwacha').value = '';
    document.getElementById('remaining_limit').value = '';
    
    resetCalculations();
}

function loadServiceLimits() {
    fetch('api/dashboard.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const container = document.getElementById('service_limits_container');
                let html = '';
                
                data.data.service_totals.forEach(service => {
                    const percentage = service.monthly_limit > 0 ? 
                        (service.total_transactions / service.monthly_limit) * 100 : 0;
                    
                    html += `
                        <div class="mb-3">
                            <div class="d-flex justify-content-between">
                                <small class="fw-bold">${service.service_name}</small>
                                <small class="text-muted">${percentage.toFixed(1)}%</small>
                            </div>
                            <div class="progress" style="height: 8px;">
                                <div class="progress-bar ${percentage > 80 ? 'bg-danger' : percentage > 60 ? 'bg-warning' : 'bg-success'}" 
                                     style="width: ${Math.min(percentage, 100)}%"></div>
                            </div>
                            <small class="text-muted">
                                ZMW ${parseFloat(service.total_transactions).toLocaleString()} / 
                                ZMW ${parseFloat(service.monthly_limit).toLocaleString()}
                            </small>
                        </div>
                    `;
                });
                
                container.innerHTML = html || '<p class="text-muted text-center">No data available</p>';
            }
        })
        .catch(error => {
            console.error('Error loading service limits:', error);
        });
}

function loadRecentTransactions() {
    fetch('api/transactions.php?limit=5')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const container = document.getElementById('recent_transactions_container');
                let html = '';
                
                data.data.forEach(transaction => {
                    html += `
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div>
                                <small class="fw-bold">${transaction.transaction_code}</small>
                                <br>
                                <small class="text-muted">${transaction.booth_name}</small>
                            </div>
                            <div class="text-end">
                                <small class="text-success">ZMW ${parseFloat(transaction.transaction_amount).toFixed(2)}</small>
                                <br>
                                <small class="text-muted">${transaction.service_name}</small>
                            </div>
                        </div>
                    `;
                });
                
                container.innerHTML = html || '<p class="text-muted text-center">No recent transactions</p>';
            } else {
                const container = document.getElementById('recent_transactions_container');
                container.innerHTML = `
                    <div class="text-center text-danger">
                        <i class="fas fa-exclamation-triangle fa-2x mb-2"></i>
                        <p>Failed to load recent transactions</p>
                    </div>
                `;
            }
        })
        .catch(error => {
            console.error('Error loading recent transactions:', error);
            const container = document.getElementById('recent_transactions_container');
            container.innerHTML = `
                <div class="text-center text-danger">
                    <i class="fas fa-exclamation-triangle fa-2x mb-2"></i>
                    <p>Error loading recent transactions</p>
                    <button class="btn btn-outline-light btn-sm" onclick="loadRecentTransactions()">
                        <i class=\"fas fa-redo\"></i> Retry
                    </button>
                </div>
            `;
        });
}
</script>

