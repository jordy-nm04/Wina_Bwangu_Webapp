/**
 * Wina Bwangu Mobile Money Booth Application
 * Main JavaScript file for client-side functionality
 */

// Global application state
const AppState = {
    currentUser: null,
    selectedBooth: null,
    selectedService: null,
    transactions: [],
    dashboard: null
};

// API Configuration
const API = {
    baseUrl: '',
    endpoints: {
        booths: 'api/booths.php',
        services: 'api/services.php',
        transactions: 'api/transactions.php',
        dashboard: 'api/dashboard.php'
    }
};

// Utility Functions
const Utils = {
    /**
     * Format currency for Zambian Kwacha
     */
    formatCurrency: (amount) => {
        return new Intl.NumberFormat('en-ZA', {
            style: 'currency',
            currency: 'ZMW',
            minimumFractionDigits: 2
        }).format(amount);
    },

    /**
     * Format number with thousands separator
     */
    formatNumber: (number) => {
        return new Intl.NumberFormat('en-ZA').format(number);
    },

    /**
     * Format date for display
     */
    formatDate: (dateString) => {
        const date = new Date(dateString);
        return date.toLocaleDateString('en-ZA', {
            year: 'numeric',
            month: 'short',
            day: 'numeric'
        });
    },

    /**
     * Format date and time for display
     */
    formatDateTime: (dateString) => {
        const date = new Date(dateString);
        return date.toLocaleString('en-ZA', {
            year: 'numeric',
            month: 'short',
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        });
    },

    /**
     * Generate random transaction ID for testing
     */
    generateTransactionId: () => {
        const timestamp = Date.now().toString(36);
        const random = Math.random().toString(36).substr(2, 5);
        return `WB${timestamp}${random}`.toUpperCase();
    },

    /**
     * Validate email format
     */
    isValidEmail: (email) => {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    },

    /**
     * Validate phone number format (Zambian)
     */
    isValidPhone: (phone) => {
        const phoneRegex = /^(\+260|0)[0-9]{9}$/;
        return phoneRegex.test(phone.replace(/\s/g, ''));
    },

    /**
     * Debounce function to limit API calls
     */
    debounce: (func, wait) => {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    },

    /**
     * Show loading state
     */
    showLoading: (element) => {
        if (element) {
            element.innerHTML = `
                <div class="text-center">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-2 text-muted">Loading...</p>
                </div>
            `;
        }
    },

    /**
     * Show error state
     */
    showError: (element, message = 'An error occurred') => {
        if (element) {
            element.innerHTML = `
                <div class="text-center text-danger">
                    <i class="fas fa-exclamation-triangle fa-2x mb-2"></i>
                    <p>${message}</p>
                </div>
            `;
        }
    }
};

// API Helper Functions
const APIHelper = {
    /**
     * Make GET request to API
     */
    get: async (endpoint, params = {}) => {
        try {
            const url = new URL(API.endpoints[endpoint], window.location.origin);
            Object.keys(params).forEach(key => {
                if (params[key]) {
                    url.searchParams.append(key, params[key]);
                }
            });

            const response = await fetch(url);
            
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            return await response.json();
        } catch (error) {
            console.error(`API GET Error (${endpoint}):`, error);
            throw error;
        }
    },

    /**
     * Make POST request to API
     */
    post: async (endpoint, data) => {
        try {
            const response = await fetch(API.endpoints[endpoint], {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(data)
            });

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            return await response.json();
        } catch (error) {
            console.error(`API POST Error (${endpoint}):`, error);
            throw error;
        }
    },

    /**
     * Handle API response
     */
    handleResponse: (response) => {
        if (response.success) {
            return response.data;
        } else {
            throw new Error(response.error || 'Unknown API error');
        }
    }
};

// Form Validation
const FormValidator = {
    /**
     * Validate transaction form
     */
    validateTransactionForm: (formData) => {
        const errors = [];

        if (!formData.booth_id) {
            errors.push('Please select a mobile booth');
        }

        if (!formData.service_id) {
            errors.push('Please select a service');
        }

        if (!formData.transaction_amount || formData.transaction_amount <= 0) {
            errors.push('Please enter a valid transaction amount');
        }

        if (formData.transaction_amount > 10000) {
            errors.push('Transaction amount cannot exceed ZMW 10,000');
        }

        return {
            isValid: errors.length === 0,
            errors: errors
        };
    },

    /**
     * Show form validation errors
     */
    showValidationErrors: (errors) => {
        errors.forEach(error => {
            toastr.error(error);
        });
    },

    /**
     * Clear form validation
     */
    clearValidation: (formElement) => {
        formElement.classList.remove('was-validated');
        const invalidElements = formElement.querySelectorAll('.is-invalid');
        invalidElements.forEach(element => {
            element.classList.remove('is-invalid');
        });
    }
};

// Data Management
const DataManager = {
    /**
     * Cache for storing frequently accessed data
     */
    cache: {
        booths: null,
        services: null,
        lastUpdated: null,
        cacheDuration: 5 * 60 * 1000 // 5 minutes
    },

    /**
     * Check if cache is valid
     */
    isCacheValid: () => {
        if (!DataManager.cache.lastUpdated) return false;
        return (Date.now() - DataManager.cache.lastUpdated) < DataManager.cache.cacheDuration;
    },

    /**
     * Get booths data (with caching)
     */
    getBooths: async () => {
        if (DataManager.cache.booths && DataManager.isCacheValid()) {
            return DataManager.cache.booths;
        }

        try {
            const response = await APIHelper.get('booths');
            const data = APIHelper.handleResponse(response);
            
            DataManager.cache.booths = data;
            DataManager.cache.lastUpdated = Date.now();
            
            return data;
        } catch (error) {
            console.error('Error loading booths:', error);
            throw error;
        }
    },

    /**
     * Get services data (with caching)
     */
    getServices: async (boothId = null) => {
        try {
            const params = boothId ? { booth_id: boothId } : {};
            const response = await APIHelper.get('services', params);
            return APIHelper.handleResponse(response);
        } catch (error) {
            console.error('Error loading services:', error);
            throw error;
        }
    },

    /**
     * Get transactions data
     */
    getTransactions: async (params = {}) => {
        try {
            const response = await APIHelper.get('transactions', params);
            return APIHelper.handleResponse(response);
        } catch (error) {
            console.error('Error loading transactions:', error);
            throw error;
        }
    },

    /**
     * Get dashboard data
     */
    getDashboardData: async () => {
        try {
            const response = await APIHelper.get('dashboard');
            return APIHelper.handleResponse(response);
        } catch (error) {
            console.error('Error loading dashboard data:', error);
            throw error;
        }
    },

    /**
     * Create new transaction
     */
    createTransaction: async (transactionData) => {
        try {
            const response = await APIHelper.post('transactions', transactionData);
            return APIHelper.handleResponse(response);
        } catch (error) {
            console.error('Error creating transaction:', error);
            throw error;
        }
    }
};

// UI Components
const UIComponents = {
    /**
     * Create booth option element
     */
    createBoothOption: (booth) => {
        const option = document.createElement('option');
        option.value = booth.booth_id;
        option.textContent = `${booth.booth_name} - ${booth.location}`;
        return option;
    },

    /**
     * Create service option element
     */
    createServiceOption: (service) => {
        const option = document.createElement('option');
        option.value = service.service_id;
        option.textContent = service.service_name;
        option.dataset.revenueRate = service.revenue_per_kwacha;
        option.dataset.monthlyLimit = service.monthly_limit;
        return option;
    },

    /**
     * Create transaction row element
     */
    createTransactionRow: (transaction) => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td><span class="badge bg-primary">${transaction.transaction_code}</span></td>
            <td>${transaction.booth_name}</td>
            <td class="text-muted">${transaction.location}</td>
            <td><span class="badge bg-secondary">${transaction.service_name}</span></td>
            <td class="text-end"><strong>${Utils.formatCurrency(transaction.transaction_amount)}</strong></td>
            <td class="text-end text-success">${Utils.formatCurrency(transaction.revenue_generated)}</td>
            <td class="text-end text-warning">${Utils.formatCurrency(transaction.tax_amount)}</td>
            <td class="text-muted">
                <small>${Utils.formatDate(transaction.transaction_date)}</small>
                <br>
                <small>${Utils.formatDateTime(transaction.transaction_date).split(', ')[1]}</small>
            </td>
            <td>
                <button class="btn btn-outline-primary btn-sm" onclick="UIComponents.showTransactionDetails('${transaction.transaction_code}')">
                    <i class="fas fa-eye"></i>
                </button>
            </td>
        `;
        return row;
    },

    /**
     * Show transaction details modal
     */
    showTransactionDetails: (transactionCode) => {
        // Implementation for showing transaction details
        toastr.info(`Transaction details for ${transactionCode} would be displayed here.`);
    }
};

// Event Handlers
const EventHandlers = {
    /**
     * Handle booth selection change
     */
    onBoothChange: async (boothId, serviceSelectElement) => {
        if (!boothId) {
            serviceSelectElement.innerHTML = '<option value="">Select Service</option>';
            return;
        }

        try {
            Utils.showLoading(serviceSelectElement.parentElement);
            const services = await DataManager.getServices(boothId);
            
            serviceSelectElement.innerHTML = '<option value="">Select Service</option>';
            services.forEach(service => {
                serviceSelectElement.appendChild(UIComponents.createServiceOption(service));
            });
        } catch (error) {
            Utils.showError(serviceSelectElement.parentElement, 'Failed to load services');
            toastr.error('Failed to load services for selected booth');
        }
    },

    /**
     * Handle service selection change
     */
    onServiceChange: (serviceElement, revenueElement, limitElement) => {
        if (!serviceElement.value) {
            revenueElement.value = '';
            limitElement.value = '';
            return;
        }

        const selectedOption = serviceElement.options[serviceElement.selectedIndex];
        const revenueRate = parseFloat(selectedOption.dataset.revenueRate || '0');
        const monthlyLimit = parseFloat(selectedOption.dataset.monthlyLimit || '0');

        revenueElement.value = `${(revenueRate * 100).toFixed(2)}%`;
        limitElement.value = `ZMW ${Utils.formatNumber(monthlyLimit)}`;
    },

    /**
     * Handle transaction amount input
     */
    onAmountChange: (amount, serviceElement, calculationElements) => {
        if (!amount || !serviceElement.value) {
            EventHandlers.resetCalculations(calculationElements);
            return;
        }

        const selectedOption = serviceElement.options[serviceElement.selectedIndex];
        const revenueRate = parseFloat(selectedOption.dataset.revenueRate || '0');
        
        const revenue = amount * revenueRate;
        const tax = revenue * 0.15; // 15% tax
        const netRevenue = revenue - tax;

        calculationElements.revenue.textContent = Utils.formatCurrency(revenue);
        calculationElements.tax.textContent = Utils.formatCurrency(tax);
        calculationElements.netRevenue.textContent = Utils.formatCurrency(netRevenue);

        // Update progress bars
        const total = revenue;
        const revenuePercentage = total > 0 ? (revenue / total) * 100 : 0;
        const taxPercentage = total > 0 ? (tax / total) * 100 : 0;

        calculationElements.revenueBar.style.width = `${revenuePercentage}%`;
        calculationElements.taxBar.style.width = `${taxPercentage}%`;
    },

    /**
     * Reset calculation displays
     */
    resetCalculations: (elements) => {
        elements.revenue.textContent = 'ZMW 0.00';
        elements.tax.textContent = 'ZMW 0.00';
        elements.netRevenue.textContent = 'ZMW 0.00';
        
        elements.revenueBar.style.width = '0%';
        elements.taxBar.style.width = '0%';
    }
};

// Application Initialization
const App = {
    /**
     * Initialize the application
     */
    init: () => {
        console.log('Wina Bwangu Application Initialized');
        
        // Set up global event listeners
        App.setupGlobalEventListeners();
        
        // Initialize page-specific functionality
        App.initializePage();
        
        // Set up periodic updates
        App.setupPeriodicUpdates();
    },

    /**
     * Set up global event listeners
     */
    setupGlobalEventListeners: () => {
        // Handle form submissions
        document.addEventListener('submit', (e) => {
            if (e.target.id === 'transactionForm') {
                e.preventDefault();
                App.handleTransactionSubmission(e.target);
            }
        });

        // Handle network status changes
        window.addEventListener('online', () => {
            toastr.success('Connection restored');
        });

        window.addEventListener('offline', () => {
            toastr.warning('You are offline. Some features may not work.');
        });
    },

    /**
     * Initialize page-specific functionality
     */
    initializePage: () => {
        const currentPage = document.body.getAttribute('data-page');
        
        switch (currentPage) {
            case 'transaction':
                App.initializeTransactionPage();
                break;
            case 'dashboard':
                App.initializeDashboardPage();
                break;
            case 'transactions':
                App.initializeTransactionsPage();
                break;
        }
    },

    /**
     * Initialize transaction page
     */
    initializeTransactionPage: async () => {
        try {
            // Load booths
            const booths = await DataManager.getBooths();
            const boothSelect = document.getElementById('booth_id');
            boothSelect.innerHTML = '<option value="">Select Mobile Booth</option>';
            booths.forEach(booth => {
                boothSelect.appendChild(UIComponents.createBoothOption(booth));
            });

            // Set up event listeners
            boothSelect.addEventListener('change', (e) => {
                EventHandlers.onBoothChange(e.target.value, document.getElementById('service_id'));
            });

        } catch (error) {
            toastr.error('Failed to initialize transaction page');
            console.error('Transaction page initialization error:', error);
        }
    },

    /**
     * Initialize dashboard page
     */
    initializeDashboardPage: async () => {
        try {
            await App.loadDashboardData();
        } catch (error) {
            toastr.error('Failed to initialize dashboard');
            console.error('Dashboard initialization error:', error);
        }
    },

    /**
     * Initialize transactions page
     */
    initializeTransactionsPage: async () => {
        try {
            await App.loadTransactionsData();
        } catch (error) {
            toastr.error('Failed to initialize transactions page');
            console.error('Transactions page initialization error:', error);
        }
    },

    /**
     * Handle transaction form submission
     */
    handleTransactionSubmission: async (form) => {
        const formData = {
            booth_id: parseInt(form.booth_id.value),
            service_id: parseInt(form.service_id.value),
            transaction_amount: parseFloat(form.transaction_amount.value)
        };

        // Validate form data
        const validation = FormValidator.validateTransactionForm(formData);
        if (!validation.isValid) {
            FormValidator.showValidationErrors(validation.errors);
            form.classList.add('was-validated');
            return;
        }

        try {
            // Show loading state
            const submitButton = form.querySelector('button[type="submit"]');
            const originalText = submitButton.innerHTML;
            submitButton.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Processing...';
            submitButton.disabled = true;

            // Submit transaction
            const result = await DataManager.createTransaction(formData);
            
            toastr.success(`Transaction ${result.transaction_code} created successfully!`);
            form.reset();
            form.classList.remove('was-validated');
            
            // Reset calculations
            EventHandlers.resetCalculations({
                revenue: document.getElementById('revenue_display'),
                tax: document.getElementById('tax_display'),
                netRevenue: document.getElementById('net_revenue_display'),
                revenueBar: document.getElementById('revenue_bar'),
                taxBar: document.getElementById('tax_bar')
            });

        } catch (error) {
            toastr.error(error.message || 'Failed to create transaction');
        } finally {
            // Restore button state
            const submitButton = form.querySelector('button[type="submit"]');
            submitButton.innerHTML = '<i class="fas fa-save me-1"></i>Submit Transaction';
            submitButton.disabled = false;
        }
    },

    /**
     * Load dashboard data
     */
    loadDashboardData: async () => {
        try {
            const dashboardData = await DataManager.getDashboardData();
            App.updateDashboard(dashboardData);
        } catch (error) {
            console.error('Error loading dashboard data:', error);
        }
    },

    /**
     * Load transactions data
     */
    loadTransactionsData: async () => {
        try {
            const transactions = await DataManager.getTransactions({ limit: 50 });
            App.updateTransactionsTable(transactions);
        } catch (error) {
            console.error('Error loading transactions data:', error);
        }
    },

    /**
     * Update dashboard display
     */
    updateDashboard: (data) => {
        // Implementation for updating dashboard
        console.log('Dashboard data:', data);
    },

    /**
     * Update transactions table
     */
    updateTransactionsTable: (transactions) => {
        // Implementation for updating transactions table
        console.log('Transactions data:', transactions);
    },

    /**
     * Set up periodic updates
     */
    setupPeriodicUpdates: () => {
        // Update dashboard data every 30 seconds
        setInterval(() => {
            if (document.body.getAttribute('data-page') === 'dashboard') {
                App.loadDashboardData();
            }
        }, 30000);
    }
};

// Initialize application when DOM is loaded
document.addEventListener('DOMContentLoaded', App.init);

// Export for global access
window.WinaBwanguApp = {
    App,
    Utils,
    DataManager,
    UIComponents,
    EventHandlers,
    FormValidator,
    APIHelper
};
