/**
 * Grades & Assessment System - JavaScript Functions
 */

// Initialize when DOM is ready
document.addEventListener('DOMContentLoaded', function() {
    initializeFormValidation();
    initializeToasts();
});

/**
 * Form Validation
 */
function initializeFormValidation() {
    // Grade input validation
    const gradeInputs = document.querySelectorAll('input[name="grade"]');
    gradeInputs.forEach(input => {
        input.addEventListener('blur', function() {
            validateGradeInput(this);
        });
        input.addEventListener('input', function() {
            validateGradeInput(this);
        });
    });

    // Email validation in login form
    const emailInputs = document.querySelectorAll('input[type="email"]');
    emailInputs.forEach(input => {
        input.addEventListener('blur', function() {
            validateEmailInput(this);
        });
    });

    // Password validation
    const passwordInputs = document.querySelectorAll('input[type="password"]');
    passwordInputs.forEach(input => {
        input.addEventListener('blur', function() {
            validatePasswordInput(this);
        });
    });
}

/**
 * Validate grade is numeric and between 0-100
 */
function validateGradeInput(input) {
    const value = input.value.trim();
    const errorElement = input.nextElementSibling || createErrorElement(input);

    if (value === '') {
        removeErrorClass(input);
        return true;
    }

    const grade = parseFloat(value);
    
    if (isNaN(grade) || grade < 0 || grade > 100) {
        addErrorClass(input, 'Grade must be a number between 0 and 100');
        return false;
    }

    removeErrorClass(input);
    return true;
}

/**
 * Validate email format
 */
function validateEmailInput(input) {
    const email = input.value.trim();
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (email === '') {
        removeErrorClass(input);
        return true;
    }

    if (!emailRegex.test(email)) {
        addErrorClass(input, 'Please enter a valid email address');
        return false;
    }

    removeErrorClass(input);
    return true;
}

/**
 * Validate password
 */
function validatePasswordInput(input) {
    if (input.value.trim() === '') {
        addErrorClass(input, 'Password is required');
        return false;
    }
    removeErrorClass(input);
    return true;
}

/**
 * Add error styling to input
 */
function addErrorClass(input, message) {
    input.classList.add('error');
    input.classList.remove('valid');
    
    let errorElement = input.parentElement.querySelector('.error-text');
    if (!errorElement) {
        errorElement = document.createElement('div');
        errorElement.className = 'error-text';
        input.parentElement.appendChild(errorElement);
    }
    errorElement.textContent = message;
}

/**
 * Remove error styling from input
 */
function removeErrorClass(input) {
    input.classList.remove('error');
    input.classList.add('valid');
    
    const errorElement = input.parentElement.querySelector('.error-text');
    if (errorElement) {
        errorElement.remove();
    }
}

/**
 * Toast Notifications
 */
function initializeToasts() {
    // Auto-hide alerts after 5 seconds
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.animation = 'fadeOut 0.3s ease-out';
            setTimeout(() => alert.remove(), 300);
        }, 5000);
    });
}

/**
 * Show custom toast notification
 */
function showToast(message, type = 'info', duration = 3000) {
    const toast = document.createElement('div');
    toast.className = `alert alert-${type}`;
    toast.innerHTML = `
        <i class="fas fa-${getIconForType(type)}"></i>
        <span>${escapeHtml(message)}</span>
    `;

    const container = document.querySelector('.container') || document.body;
    container.insertBefore(toast, container.firstChild);

    setTimeout(() => {
        toast.style.animation = 'fadeOut 0.3s ease-out';
        setTimeout(() => toast.remove(), 300);
    }, duration);
}

/**
 * Get icon for toast type
 */
function getIconForType(type) {
    const icons = {
        'success': 'check-circle',
        'danger': 'exclamation-circle',
        'warning': 'exclamation-triangle',
        'info': 'info-circle'
    };
    return icons[type] || 'info-circle';
}

/**
 * Escape HTML special characters
 */
function escapeHtml(text) {
    const map = {
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    };
    return text.replace(/[&<>"']/g, m => map[m]);
}

/**
 * Confirm action before submission
 */
function confirmAction(message = 'Are you sure?') {
    return confirm(message);
}

/**
 * Format date for display
 */
function formatDate(dateString) {
    const options = { year: 'numeric', month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit' };
    return new Date(dateString).toLocaleDateString('en-US', options);
}

/**
 * Calculate average of numbers
 */
function calculateAverage(numbers) {
    if (numbers.length === 0) return 0;
    const sum = numbers.reduce((a, b) => a + b, 0);
    return (sum / numbers.length).toFixed(2);
}

/**
 * Show/Hide loading spinner on button
 */
function setButtonLoading(button, isLoading) {
    if (isLoading) {
        button.classList.add('btn-loading');
        button.disabled = true;
    } else {
        button.classList.remove('btn-loading');
        button.disabled = false;
    }
}

/**
 * Export table to CSV
 */
function exportTableToCSV(tableId, filename = 'export.csv') {
    const table = document.getElementById(tableId);
    if (!table) return;

    let csv = [];
    
    // Get table headers
    const headers = [];
    table.querySelectorAll('th').forEach(th => {
        headers.push('"' + th.innerText + '"');
    });
    csv.push(headers.join(','));
    
    // Get table rows
    table.querySelectorAll('tbody tr').forEach(row => {
        const cells = [];
        row.querySelectorAll('td').forEach(td => {
            cells.push('"' + td.innerText.replace(/"/g, '""') + '"');
        });
        csv.push(cells.join(','));
    });

    downloadCSV(csv.join('\n'), filename);
}

/**
 * Trigger CSV download
 */
function downloadCSV(csv, filename) {
    const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement('a');
    const url = URL.createObjectURL(blob);
    
    link.setAttribute('href', url);
    link.setAttribute('download', filename);
    link.style.visibility = 'hidden';
    
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}

/**
 * Debounce function for search
 */
function debounce(func, wait) {
    let timeout;
    return function(...args) {
        clearTimeout(timeout);
        timeout = setTimeout(() => func.apply(this, args), wait);
    };
}

/**
 * Search table rows
 */
function searchTable(inputId, tableId) {
    const input = document.getElementById(inputId);
    const table = document.getElementById(tableId);
    
    if (!input || !table) return;

    const searchTerm = input.value.toLowerCase();
    const rows = table.querySelectorAll('tbody tr');

    rows.forEach(row => {
        const text = row.innerText.toLowerCase();
        row.style.display = text.includes(searchTerm) ? '' : 'none';
    });
}

/**
 * Sort table by column
 */
function sortTable(tableId, columnIndex) {
    const table = document.getElementById(tableId);
    if (!table) return;

    const tbody = table.querySelector('tbody');
    const rows = Array.from(tbody.querySelectorAll('tr'));
    
    let isAscending = !table.dataset.sortAscending || table.dataset.sortAscending === 'false';
    
    rows.sort((a, b) => {
        const aValue = a.cells[columnIndex]?.innerText || '';
        const bValue = b.cells[columnIndex]?.innerText || '';
        
        // Try to sort as numbers
        const aNum = parseFloat(aValue);
        const bNum = parseFloat(bValue);
        
        if (!isNaN(aNum) && !isNaN(bNum)) {
            return isAscending ? aNum - bNum : bNum - aNum;
        }
        
        // Sort as strings
        return isAscending ? aValue.localeCompare(bValue) : bValue.localeCompare(aValue);
    });

    rows.forEach(row => tbody.appendChild(row));
    table.dataset.sortAscending = isAscending ? 'false' : 'true';
}

/**
 * Get grade status badge color
 */
function getStatusColor(status) {
    const colors = {
        'draft': 'badge-warning',
        'pending': 'badge-warning',
        'approved': 'badge-success',
        'rejected': 'badge-danger'
    };
    return colors[status] || 'badge-primary';
}

/**
 * Copy text to clipboard
 */
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(() => {
        showToast('Copied to clipboard!', 'success');
    }).catch(() => {
        alert('Failed to copy to clipboard');
    });
}

/**
 * Format currency (for future use)
 */
function formatCurrency(amount) {
    return new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'USD'
    }).format(amount);
}

/**
 * Validate form before submission
 */
function validateForm(formId) {
    const form = document.getElementById(formId);
    if (!form) return true;

    const inputs = form.querySelectorAll('input[required], select[required], textarea[required]');
    let isValid = true;

    inputs.forEach(input => {
        if (input.type === 'number') {
            if (!validateGradeInput(input)) {
                isValid = false;
            }
        } else if (input.type === 'email') {
            if (!validateEmailInput(input)) {
                isValid = false;
            }
        } else if (input.type === 'password') {
            if (!validatePasswordInput(input)) {
                isValid = false;
            }
        } else if (input.value.trim() === '') {
            addErrorClass(input, 'This field is required');
            isValid = false;
        }
    });

    return isValid;
}
