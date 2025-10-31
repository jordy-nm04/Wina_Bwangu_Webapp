<?php
/**
 * Main Entry Point for Wina Bwangu Mobile Money Booth Application
 * Zambian fintech company operating mobile money booths in Lusaka
 */

$page = $_GET['page'] ?? 'transaction';

// Include authentication check
include 'includes/header.php';

// Route to appropriate page
switch ($page) {
    case 'transaction':
        include 'pages/transaction.php';
        break;
    case 'dashboard':
        include 'pages/dashboard.php';
        break;
    case 'transactions':
        include 'pages/transactions.php';
        break;
    case 'profile':
        include 'pages/profile.php';
        break;
    case 'settings':
        include 'pages/settings.php';
        break;
    case 'logout':
        header('Location: auth/logout.php');
        exit;
    default:
        include 'pages/transaction.php';
}

// Include footer
include 'includes/footer.php';
?>
