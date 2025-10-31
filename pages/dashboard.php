<?php
$page_title = "Dashboard";
$page = 'dashboard';
?>

<style>
 /* Brighten helper text on dark card headers */
 .card-header.bg-primary.text-white small,
 .card-header.bg-success.text-white small,
 .card-header.bg-info.text-white small,
 .card-header.bg-dark.text-white small,
 .card-header.bg-warning.text-white small,
 .card-header.bg-secondary.text-white small {
     color: rgba(255,255,255,0.85) !important;
 }

 /* Make muted text a bit brighter when placed on colored backgrounds */
 .bg-primary .text-muted,
 .bg-success .text-muted,
 .bg-info .text-muted,
 .bg-dark .text-muted,
 .bg-warning .text-muted,
 .bg-secondary .text-muted {
     color: rgba(255,255,255,0.75) !important;
 }
</style>
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <h2>
                <i class="fas fa-tachometer-alt me-2"></i>
                Wina Bwangu Dashboard
            </h2>
            <div class="text-muted">
                <small id="current-datetime"></small>
            </div>
        </div>
    </div>
</div>

<!-- Company Summary Cards -->
<div class="row mb-4">
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card bg-primary text-white h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Total Revenue</h6>
                        <h4 id="total-revenue">ZMW 0.00</h4>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-money-bill-wave fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card bg-success text-white h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Total Transactions</h6>
                        <h4 id="total-transactions">0</h4>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-exchange-alt fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card bg-info text-white h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Capital Required</h6>
                        <h4 id="total-capital">ZMW 0.00</h4>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-coins fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card bg-warning text-white h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Tax Obligations</h6>
                        <h4 id="total-tax">ZMW 0.00</h4>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-receipt fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Service Limits and Remaining Credits -->
    <div class="col-lg-6 mb-4">
        <div class="card shadow-sm">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0">
                    <i class="fas fa-chart-line me-2"></i>
                    Service Limits & Remaining Credits
                </h5>
            </div>
            <div class="card-body">
                <div id="service-limits-container">
                    <div class="text-center">
                        <i class="fas fa-spinner fa-spin fa-2x mb-2"></i>
                        <p>Loading service limits...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Revenue by Service Pie Chart -->
    <div class="col-lg-6 mb-4">
        <div class="card shadow-sm">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">
                    <i class="fas fa-chart-pie me-2"></i>
                    Revenue by Service
                </h5>
            </div>
            <div class="card-body">
                <canvas id="revenueChart" width="400" height="300"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Booth Revenue -->
    <div class="col-lg-6 mb-4">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">
                    <i class="fas fa-store me-2"></i>
                    Booth Revenue Performance
                </h5>
            </div>
            <div class="card-body">
                <div id="booth-revenue-container">
                    <div class="text-center">
                        <i class="fas fa-spinner fa-spin fa-2x mb-2"></i>
                        <p>Loading booth revenue...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Service Frequency by Booth -->
    <div class="col-lg-6 mb-4">
        <div class="card shadow-sm">
            <div class="card-header bg-secondary text-white">
                <h5 class="mb-0">
                    <i class="fas fa-chart-bar me-2"></i>
                    Service Frequency by Booth
                </h5>
            </div>
            <div class="card-body">
                <div id="service-frequency-container">
                    <div class="text-center">
                        <i class="fas fa-spinner fa-spin fa-2x mb-2"></i>
                        <p>Loading service frequency...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Transactions -->
<div class="row">
    <div class="col-12">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">
                    <i class="fas fa-history me-2"></i>
                    Recent Transactions
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover" id="recent-transactions-table">
                        <thead class="table-light">
                            <tr>
                                <th>Transaction Code</th>
                                <th>Booth</th>
                                <th>Service</th>
                                <th>Amount</th>
                                <th>Revenue</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td colspan="6" class="text-center">
                                    <i class="fas fa-spinner fa-spin me-2"></i>
                                    Loading recent transactions...
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
let revenueChart = null;

document.addEventListener('DOMContentLoaded', function() {
    loadDashboardData();
    
    // Refresh data every 30 seconds
    setInterval(loadDashboardData, 30000);
});

function loadDashboardData() {
    fetch('api/dashboard.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                updateCompanyTotals(data.data.company_totals);
                updateServiceLimits(data.data.service_totals);
                updateBoothRevenue(data.data.booth_revenue);
                updateServiceFrequency(data.data.service_frequency);
                updateRevenueChart(data.data.revenue_by_service);
                updateRecentTransactions(data.data.recent_transactions);
            } else {
                toastr.error('Failed to load dashboard data');
            }
        })
        .catch(error => {
            console.error('Error loading dashboard data:', error);
            toastr.error('Error loading dashboard data');
        });
}

function updateCompanyTotals(totals) {
    document.getElementById('total-revenue').textContent = 
        `ZMW ${parseFloat(totals.total_revenue_generated || 0).toLocaleString('en-ZA', {minimumFractionDigits: 2})}`;
    
    document.getElementById('total-transactions').textContent = 
        (totals.total_transactions || 0).toLocaleString();
    
    document.getElementById('total-capital').textContent = 
        `ZMW ${parseFloat(totals.total_capital_required || 0).toLocaleString('en-ZA', {minimumFractionDigits: 2})}`;
    
    document.getElementById('total-tax').textContent = 
        `ZMW ${parseFloat(totals.total_tax_amount || 0).toLocaleString('en-ZA', {minimumFractionDigits: 2})}`;
}

function updateServiceLimits(services) {
    const container = document.getElementById('service-limits-container');
    let html = '';
    
    services.forEach(service => {
        const usedAmount = parseFloat(service.total_transactions || 0);
        const limit = parseFloat(service.monthly_limit || 0);
        const percentage = limit > 0 ? (usedAmount / limit) * 100 : 0;
        const remaining = limit - usedAmount;
        
        let statusClass = 'success';
        let statusIcon = 'check-circle';
        
        if (percentage > 80) {
            statusClass = 'danger';
            statusIcon = 'exclamation-triangle';
        } else if (percentage > 60) {
            statusClass = 'warning';
            statusIcon = 'exclamation-circle';
        }
        
        html += `
            <div class="mb-3">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <h6 class="mb-0">${service.service_name}</h6>
                    <span class="badge bg-${statusClass}">
                        <i class="fas fa-${statusIcon} me-1"></i>
                        ${percentage.toFixed(1)}%
                    </span>
                </div>
                <div class="progress mb-2" style="height: 10px;">
                    <div class="progress-bar bg-${statusClass}" 
                         style="width: ${Math.min(percentage, 100)}%"></div>
                </div>
                <div class="row text-center">
                    <div class="col-4">
                        <small class="text-muted">Used</small>
                        <br>
                        <strong class="text-${statusClass}">
                            ZMW ${usedAmount.toLocaleString('en-ZA', {minimumFractionDigits: 2})}
                        </strong>
                    </div>
                    <div class="col-4">
                        <small class="text-muted">Limit</small>
                        <br>
                        <strong>ZMW ${limit.toLocaleString('en-ZA', {minimumFractionDigits: 2})}</strong>
                    </div>
                    <div class="col-4">
                        <small class="text-muted">Remaining</small>
                        <br>
                        <strong class="text-${remaining > 0 ? 'success' : 'danger'}">
                            ZMW ${remaining.toLocaleString('en-ZA', {minimumFractionDigits: 2})}
                        </strong>
                    </div>
                </div>
            </div>
        `;
    });
    
    container.innerHTML = html;
}

function updateBoothRevenue(booths) {
    const container = document.getElementById('booth-revenue-container');
    let html = '';
    
    // Sort by revenue descending
    booths.sort((a, b) => parseFloat(b.total_revenue) - parseFloat(a.total_revenue));
    
    booths.forEach(booth => {
        const revenue = parseFloat(booth.total_revenue || 0);
        const transactionCount = parseInt(booth.transaction_count || 0);
        
        html += `
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h6 class="mb-1">${booth.booth_name}</h6>
                    <small class="text-muted">${booth.location}</small>
                </div>
                <div class="text-end">
                    <strong class="text-success">
                        ZMW ${revenue.toLocaleString('en-ZA', {minimumFractionDigits: 2})}
                    </strong>
                    <br>
                    <small class="text-muted">${transactionCount} transactions</small>
                </div>
            </div>
        `;
    });
    
    container.innerHTML = html;
}

function updateServiceFrequency(frequencies) {
    const container = document.getElementById('service-frequency-container');
    let html = '';
    
    // Group by booth
    const boothData = {};
    frequencies.forEach(item => {
        if (!boothData[item.booth_name]) {
            boothData[item.booth_name] = {};
        }
        boothData[item.booth_name][item.service_name] = parseInt(item.service_count || 0);
    });
    
    Object.keys(boothData).forEach(boothName => {
        html += `
            <div class="mb-3">
                <h6 class="mb-2">${boothName}</h6>
                <div class="row">
        `;
        
        Object.keys(boothData[boothName]).forEach(serviceName => {
            const count = boothData[boothName][serviceName];
            if (count > 0) {
                html += `
                    <div class="col-6 mb-1">
                        <small class="text-muted">${serviceName}</small>
                        <span class="badge bg-primary ms-1">${count}</span>
                    </div>
                `;
            }
        });
        
        html += `
                </div>
            </div>
        `;
    });
    
    container.innerHTML = html;
}

function updateRevenueChart(revenueData) {
    const ctx = document.getElementById('revenueChart').getContext('2d');
    
    // Destroy existing chart if it exists
    if (revenueChart) {
        revenueChart.destroy();
    }
    
    const labels = revenueData.map(item => item.service_name);
    const data = revenueData.map(item => parseFloat(item.total_revenue || 0));
    
    const colors = [
        '#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF',
        '#FF9F40', '#FF6384', '#C9CBCF', '#4BC0C0', '#FF6384'
    ];
    
    revenueChart = new Chart(ctx, {
        type: 'pie',
        data: {
            labels: labels,
            datasets: [{
                data: data,
                backgroundColor: colors.slice(0, labels.length),
                borderWidth: 2,
                borderColor: '#fff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 20,
                        usePointStyle: true
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const value = context.parsed;
                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                            const percentage = ((value / total) * 100).toFixed(1);
                            return `${context.label}: ZMW ${value.toLocaleString('en-ZA', {minimumFractionDigits: 2})} (${percentage}%)`;
                        }
                    }
                }
            }
        }
    });
}

function updateRecentTransactions(transactions) {
    const tbody = document.querySelector('#recent-transactions-table tbody');
    let html = '';
    
    transactions.forEach(transaction => {
        const date = new Date(transaction.transaction_date);
        const formattedDate = date.toLocaleDateString('en-ZA') + ' ' + date.toLocaleTimeString('en-ZA', {hour: '2-digit', minute: '2-digit'});
        
        html += `
            <tr>
                <td>
                    <span class="badge bg-primary">${transaction.transaction_code}</span>
                </td>
                <td>${transaction.booth_name}</td>
                <td>${transaction.service_name}</td>
                <td class="text-end">
                    ZMW ${parseFloat(transaction.transaction_amount).toLocaleString('en-ZA', {minimumFractionDigits: 2})}
                </td>
                <td class="text-end text-success">
                    ZMW ${parseFloat(transaction.revenue_generated).toLocaleString('en-ZA', {minimumFractionDigits: 2})}
                </td>
                <td class="text-muted">${formattedDate}</td>
            </tr>
        `;
    });
    
    if (html === '') {
        html = `
            <tr>
                <td colspan="6" class="text-center text-muted">
                    No recent transactions found
                </td>
            </tr>
        `;
    }
    
    tbody.innerHTML = html;
}
</script>

