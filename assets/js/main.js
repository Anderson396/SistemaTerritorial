/**
 * Main JavaScript file for Sistema de Gestión Territorial Educativa
 * Handles common functionality, UI interactions, and utilities
 */

// Global app object
window.SistemaGT = {
    config: {
        apiUrl: './api',
        mapCenter: [13.6929, -89.2182], // San Salvador, El Salvador
        mapZoom: 8
    },
    
    // Current user data
    user: null,
    
    // Initialize the application
    init: function() {
        this.setupEventListeners();
        this.loadUserData();
        this.initializeComponents();
        this.handleMobileMenu();
        this.setupFormValidation();
        this.initializeTooltips();
        this.setupTableEnhancements();
    },
    
    // Setup global event listeners
    setupEventListeners: function() {
        // Handle form submissions with loading states
        document.addEventListener('submit', this.handleFormSubmit.bind(this));
        
        // Handle AJAX navigation
        document.addEventListener('click', this.handleAjaxLinks.bind(this));
        
        // Handle keyboard shortcuts
        document.addEventListener('keydown', this.handleKeyboardShortcuts.bind(this));
        
        // Handle window resize
        window.addEventListener('resize', this.debounce(this.handleResize.bind(this), 250));
        
        // Handle connection status
        window.addEventListener('online', this.handleConnectionChange.bind(this));
        window.addEventListener('offline', this.handleConnectionChange.bind(this));
    },
    
    // Load current user data
    loadUserData: function() {
        fetch(`${this.config.apiUrl}/auth.php/status`)
            .then(response => response.json())
            .then(data => {
                if (data.authenticated) {
                    this.user = data.user;
                }
            })
            .catch(error => {
                console.warn('Failed to load user data:', error);
            });
    },
    
    // Initialize UI components
    initializeComponents: function() {
        this.initializeDropdowns();
        this.initializeDatePickers();
        this.initializeFileUploads();
        this.initializeDataTables();
        this.initializeNotifications();
        this.initializeProgressBars();
    },
    
    // Handle mobile menu
    handleMobileMenu: function() {
        const menuButton = document.getElementById('mobile-menu-button');
        const mobileMenu = document.getElementById('mobile-menu');
        
        if (menuButton && mobileMenu) {
            menuButton.addEventListener('click', () => {
                const isHidden = mobileMenu.classList.contains('hidden');
                mobileMenu.classList.toggle('hidden');
                
                // Update button icon
                const icon = menuButton.querySelector('i');
                if (icon) {
                    icon.className = isHidden ? 'fas fa-times text-xl' : 'fas fa-bars text-xl';
                }
            });
            
            // Close menu when clicking outside
            document.addEventListener('click', (e) => {
                if (!menuButton.contains(e.target) && !mobileMenu.contains(e.target)) {
                    mobileMenu.classList.add('hidden');
                    const icon = menuButton.querySelector('i');
                    if (icon) {
                        icon.className = 'fas fa-bars text-xl';
                    }
                }
            });
        }
    },
    
    // Setup form validation
    setupFormValidation: function() {
        const forms = document.querySelectorAll('form[data-validate]');
        forms.forEach(form => {
            form.addEventListener('submit', (e) => {
                if (!this.validateForm(form)) {
                    e.preventDefault();
                }
            });
            
            // Real-time validation
            const inputs = form.querySelectorAll('input, select, textarea');
            inputs.forEach(input => {
                input.addEventListener('blur', () => {
                    this.validateField(input);
                });
            });
        });
    },
    
    // Validate form
    validateForm: function(form) {
        let isValid = true;
        const inputs = form.querySelectorAll('input[required], select[required], textarea[required]');
        
        inputs.forEach(input => {
            if (!this.validateField(input)) {
                isValid = false;
            }
        });
        
        return isValid;
    },
    
    // Validate individual field
    validateField: function(field) {
        const value = field.value.trim();
        const type = field.type;
        let isValid = true;
        let message = '';
        
        // Required validation
        if (field.required && !value) {
            isValid = false;
            message = 'Este campo es requerido';
        }
        
        // Email validation
        else if (type === 'email' && value && !this.isValidEmail(value)) {
            isValid = false;
            message = 'Formato de correo inválido';
        }
        
        // Phone validation
        else if (type === 'tel' && value && !this.isValidPhone(value)) {
            isValid = false;
            message = 'Formato de teléfono inválido';
        }
        
        // Password strength
        else if (type === 'password' && value && value.length < 6) {
            isValid = false;
            message = 'La contraseña debe tener al menos 6 caracteres';
        }
        
        // Update field appearance
        this.updateFieldValidation(field, isValid, message);
        
        return isValid;
    },
    
    // Update field validation appearance
    updateFieldValidation: function(field, isValid, message) {
        const container = field.closest('.form-group') || field.parentElement;
        
        // Remove existing classes
        field.classList.remove('border-red-500', 'border-green-500');
        
        // Remove existing message
        const existingMessage = container.querySelector('.validation-message');
        if (existingMessage) {
            existingMessage.remove();
        }
        
        if (!isValid) {
            field.classList.add('border-red-500');
            
            // Add error message
            const messageEl = document.createElement('div');
            messageEl.className = 'validation-message text-red-600 text-sm mt-1';
            messageEl.textContent = message;
            container.appendChild(messageEl);
        } else if (field.value.trim()) {
            field.classList.add('border-green-500');
        }
    },
    
    // Initialize dropdowns
    initializeDropdowns: function() {
        const dropdowns = document.querySelectorAll('[data-dropdown]');
        dropdowns.forEach(dropdown => {
            const trigger = dropdown.querySelector('[data-dropdown-trigger]');
            const menu = dropdown.querySelector('[data-dropdown-menu]');
            
            if (trigger && menu) {
                trigger.addEventListener('click', (e) => {
                    e.stopPropagation();
                    menu.classList.toggle('hidden');
                });
                
                // Close when clicking outside
                document.addEventListener('click', () => {
                    menu.classList.add('hidden');
                });
            }
        });
    },
    
    // Initialize date pickers
    initializeDatePickers: function() {
        const dateInputs = document.querySelectorAll('input[type="date"]');
        dateInputs.forEach(input => {
            // Set max date to today for past dates
            if (input.dataset.maxToday) {
                input.max = new Date().toISOString().split('T')[0];
            }
            
            // Set min date to today for future dates
            if (input.dataset.minToday) {
                input.min = new Date().toISOString().split('T')[0];
            }
        });
    },
    
    // Initialize file uploads
    initializeFileUploads: function() {
        const fileInputs = document.querySelectorAll('input[type="file"]');
        fileInputs.forEach(input => {
            input.addEventListener('change', (e) => {
                const files = e.target.files;
                const container = input.closest('.file-upload-container');
                
                if (container && files.length > 0) {
                    const preview = container.querySelector('.file-preview');
                    if (preview) {
                        this.updateFilePreview(preview, files[0]);
                    }
                }
            });
        });
    },
    
    // Update file preview
    updateFilePreview: function(container, file) {
        container.innerHTML = '';
        
        const item = document.createElement('div');
        item.className = 'flex items-center gap-3 p-3 bg-gray-50 rounded border';
        
        const icon = this.getFileIcon(file.type);
        const size = this.formatFileSize(file.size);
        
        item.innerHTML = `
            <i class="${icon} text-2xl text-gray-500"></i>
            <div class="flex-1">
                <div class="font-medium text-gray-900">${file.name}</div>
                <div class="text-sm text-gray-500">${size}</div>
            </div>
            <button type="button" class="text-red-500 hover:text-red-700" onclick="this.closest('.file-preview').innerHTML=''">
                <i class="fas fa-times"></i>
            </button>
        `;
        
        container.appendChild(item);
    },
    
    // Get file icon based on type
    getFileIcon: function(type) {
        if (type.startsWith('image/')) return 'fas fa-image';
        if (type.includes('pdf')) return 'fas fa-file-pdf';
        if (type.includes('word')) return 'fas fa-file-word';
        if (type.includes('excel') || type.includes('spreadsheet')) return 'fas fa-file-excel';
        return 'fas fa-file';
    },
    
    // Format file size
    formatFileSize: function(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    },
    
    // Initialize data tables
    initializeDataTables: function() {
        const tables = document.querySelectorAll('.data-table');
        tables.forEach(table => {
            this.enhanceTable(table);
        });
    },
    
    // Enhance table functionality
    enhanceTable: function(table) {
        // Add sorting
        const headers = table.querySelectorAll('th[data-sortable]');
        headers.forEach(header => {
            header.style.cursor = 'pointer';
            header.addEventListener('click', () => {
                this.sortTable(table, header);
            });
            
            // Add sort icon
            if (!header.querySelector('.sort-icon')) {
                const icon = document.createElement('i');
                icon.className = 'sort-icon fas fa-sort ml-2 text-gray-400';
                header.appendChild(icon);
            }
        });
        
        // Add search if container exists
        const searchContainer = table.closest('.table-container')?.querySelector('.table-search');
        if (searchContainer) {
            this.addTableSearch(table, searchContainer);
        }
    },
    
    // Sort table
    sortTable: function(table, header) {
        const tbody = table.querySelector('tbody');
        const rows = Array.from(tbody.querySelectorAll('tr'));
        const index = Array.from(header.parentNode.children).indexOf(header);
        const isNumeric = header.dataset.type === 'numeric';
        const isDate = header.dataset.type === 'date';
        
        // Determine sort direction
        const currentDirection = header.dataset.sortDirection || 'asc';
        const newDirection = currentDirection === 'asc' ? 'desc' : 'asc';
        header.dataset.sortDirection = newDirection;
        
        // Update sort icons
        table.querySelectorAll('.sort-icon').forEach(icon => {
            icon.className = 'sort-icon fas fa-sort ml-2 text-gray-400';
        });
        
        const icon = header.querySelector('.sort-icon');
        icon.className = `sort-icon fas fa-sort-${newDirection === 'asc' ? 'up' : 'down'} ml-2 text-blue-500`;
        
        // Sort rows
        rows.sort((a, b) => {
            const aValue = a.children[index]?.textContent.trim() || '';
            const bValue = b.children[index]?.textContent.trim() || '';
            
            let comparison = 0;
            
            if (isNumeric) {
                comparison = parseFloat(aValue) - parseFloat(bValue);
            } else if (isDate) {
                comparison = new Date(aValue) - new Date(bValue);
            } else {
                comparison = aValue.localeCompare(bValue);
            }
            
            return newDirection === 'asc' ? comparison : -comparison;
        });
        
        // Reorder rows
        rows.forEach(row => tbody.appendChild(row));
    },
    
    // Add table search
    addTableSearch: function(table, container) {
        const input = document.createElement('input');
        input.type = 'text';
        input.placeholder = 'Buscar en la tabla...';
        input.className = 'w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500';
        
        container.appendChild(input);
        
        input.addEventListener('input', this.debounce(() => {
            this.filterTable(table, input.value);
        }, 300));
    },
    
    // Filter table
    filterTable: function(table, query) {
        const tbody = table.querySelector('tbody');
        const rows = tbody.querySelectorAll('tr');
        
        query = query.toLowerCase();
        
        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(query) ? '' : 'none';
        });
    },
    
    // Initialize notifications
    initializeNotifications: function() {
        // Auto-hide alerts after 5 seconds
        const alerts = document.querySelectorAll('.alert[data-auto-hide]');
        alerts.forEach(alert => {
            setTimeout(() => {
                this.hideAlert(alert);
            }, 5000);
        });
    },
    
    // Show notification
    showNotification: function(message, type = 'info', duration = 5000) {
        const container = document.getElementById('notifications') || this.createNotificationContainer();
        
        const notification = document.createElement('div');
        notification.className = `alert alert-${type} notification-item`;
        notification.innerHTML = `
            <i class="fas fa-${this.getNotificationIcon(type)}"></i>
            <div class="flex-1">${message}</div>
            <button type="button" class="text-gray-400 hover:text-gray-600" onclick="SistemaGT.hideAlert(this.parentElement)">
                <i class="fas fa-times"></i>
            </button>
        `;
        
        container.appendChild(notification);
        
        // Auto-hide
        if (duration > 0) {
            setTimeout(() => {
                this.hideAlert(notification);
            }, duration);
        }
        
        return notification;
    },
    
    // Create notification container
    createNotificationContainer: function() {
        const container = document.createElement('div');
        container.id = 'notifications';
        container.className = 'fixed top-4 right-4 z-50 space-y-2 max-w-md';
        document.body.appendChild(container);
        return container;
    },
    
    // Get notification icon
    getNotificationIcon: function(type) {
        const icons = {
            success: 'check-circle',
            error: 'exclamation-circle',
            warning: 'exclamation-triangle',
            info: 'info-circle'
        };
        return icons[type] || 'info-circle';
    },
    
    // Hide alert
    hideAlert: function(alert) {
        alert.style.animation = 'alertSlideOut 0.3s ease-out forwards';
        setTimeout(() => {
            alert.remove();
        }, 300);
    },
    
    // Initialize progress bars
    initializeProgressBars: function() {
        const progressBars = document.querySelectorAll('.progress-bar[data-value]');
        progressBars.forEach(bar => {
            const value = parseInt(bar.dataset.value);
            setTimeout(() => {
                bar.style.width = `${value}%`;
            }, 100);
        });
    },
    
    // Initialize tooltips
    initializeTooltips: function() {
        const tooltipElements = document.querySelectorAll('[data-tooltip]');
        tooltipElements.forEach(element => {
            element.addEventListener('mouseenter', (e) => {
                this.showTooltip(e.target, e.target.dataset.tooltip);
            });
            
            element.addEventListener('mouseleave', () => {
                this.hideTooltip();
            });
        });
    },
    
    // Show tooltip
    showTooltip: function(element, text) {
        const tooltip = document.createElement('div');
        tooltip.id = 'tooltip';
        tooltip.className = 'absolute bg-gray-900 text-white text-sm px-2 py-1 rounded shadow-lg z-50 pointer-events-none';
        tooltip.textContent = text;
        
        document.body.appendChild(tooltip);
        
        const rect = element.getBoundingClientRect();
        tooltip.style.left = `${rect.left + rect.width / 2 - tooltip.offsetWidth / 2}px`;
        tooltip.style.top = `${rect.top - tooltip.offsetHeight - 5}px`;
    },
    
    // Hide tooltip
    hideTooltip: function() {
        const tooltip = document.getElementById('tooltip');
        if (tooltip) {
            tooltip.remove();
        }
    },
    
    // Setup table enhancements
    setupTableEnhancements: function() {
        // Add row selection
        const tables = document.querySelectorAll('.table-selectable');
        tables.forEach(table => {
            this.addTableSelection(table);
        });
        
        // Add row actions
        const actionTables = document.querySelectorAll('.table-actions');
        actionTables.forEach(table => {
            this.addTableActions(table);
        });
    },
    
    // Add table selection
    addTableSelection: function(table) {
        const headerCheckbox = table.querySelector('th input[type="checkbox"]');
        const rowCheckboxes = table.querySelectorAll('td input[type="checkbox"]');
        
        if (headerCheckbox) {
            headerCheckbox.addEventListener('change', () => {
                rowCheckboxes.forEach(checkbox => {
                    checkbox.checked = headerCheckbox.checked;
                    this.updateRowSelection(checkbox);
                });
            });
        }
        
        rowCheckboxes.forEach(checkbox => {
            checkbox.addEventListener('change', () => {
                this.updateRowSelection(checkbox);
                
                // Update header checkbox
                if (headerCheckbox) {
                    const checkedCount = table.querySelectorAll('td input[type="checkbox"]:checked').length;
                    headerCheckbox.checked = checkedCount === rowCheckboxes.length;
                    headerCheckbox.indeterminate = checkedCount > 0 && checkedCount < rowCheckboxes.length;
                }
            });
        });
    },
    
    // Update row selection
    updateRowSelection: function(checkbox) {
        const row = checkbox.closest('tr');
        if (checkbox.checked) {
            row.classList.add('bg-blue-50', 'border-blue-200');
        } else {
            row.classList.remove('bg-blue-50', 'border-blue-200');
        }
    },
    
    // Add table actions
    addTableActions: function(table) {
        const actionButtons = table.querySelectorAll('[data-action]');
        actionButtons.forEach(button => {
            button.addEventListener('click', (e) => {
                e.preventDefault();
                const action = button.dataset.action;
                const id = button.dataset.id;
                
                this.handleTableAction(action, id, button);
            });
        });
    },
    
    // Handle table action
    handleTableAction: function(action, id, button) {
        switch (action) {
            case 'delete':
                this.confirmDelete(id, button);
                break;
            case 'edit':
                this.editRecord(id, button);
                break;
            case 'view':
                this.viewRecord(id, button);
                break;
            default:
                console.warn('Unknown action:', action);
        }
    },
    
    // Confirm delete
    confirmDelete: function(id, button) {
        const message = button.dataset.message || '¿Está seguro de que desea eliminar este elemento?';
        
        if (confirm(message)) {
            this.deleteRecord(id, button);
        }
    },
    
    // Delete record
    deleteRecord: function(id, button) {
        const url = button.href || button.dataset.url;
        
        // Show loading state
        const originalText = button.innerHTML;
        button.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
        button.disabled = true;
        
        fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ action: 'delete', id: id })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Remove row with animation
                const row = button.closest('tr');
                row.style.animation = 'fadeOut 0.3s ease-out forwards';
                setTimeout(() => {
                    row.remove();
                }, 300);
                
                this.showNotification('Elemento eliminado correctamente', 'success');
            } else {
                throw new Error(data.message || 'Error al eliminar');
            }
        })
        .catch(error => {
            console.error('Delete error:', error);
            this.showNotification('Error al eliminar el elemento', 'error');
            
            // Restore button
            button.innerHTML = originalText;
            button.disabled = false;
        });
    },
    
    // Handle form submit
    handleFormSubmit: function(e) {
        const form = e.target;
        
        // Skip if not a form or if already processing
        if (form.tagName !== 'FORM' || form.dataset.processing) {
            return;
        }
        
        // Skip if form has errors
        if (form.querySelector('.validation-message')) {
            return;
        }
        
        // Show loading state
        const submitButton = form.querySelector('button[type="submit"]');
        if (submitButton) {
            submitButton.classList.add('btn-loading');
            submitButton.disabled = true;
            form.dataset.processing = 'true';
        }
        
        // Remove loading state after 10 seconds (fallback)
        setTimeout(() => {
            if (submitButton) {
                submitButton.classList.remove('btn-loading');
                submitButton.disabled = false;
                delete form.dataset.processing;
            }
        }, 10000);
    },
    
    // Handle AJAX links
    handleAjaxLinks: function(e) {
        const link = e.target.closest('[data-ajax]');
        if (!link) return;
        
        e.preventDefault();
        
        const url = link.href;
        const method = link.dataset.method || 'GET';
        const target = link.dataset.target;
        
        this.loadContent(url, method, target);
    },
    
    // Load content via AJAX
    loadContent: function(url, method = 'GET', target = null) {
        const options = {
            method: method,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        };
        
        fetch(url, options)
            .then(response => response.text())
            .then(html => {
                if (target) {
                    const targetElement = document.querySelector(target);
                    if (targetElement) {
                        targetElement.innerHTML = html;
                        this.initializeComponents();
                    }
                } else {
                    // Replace main content
                    const main = document.querySelector('main');
                    if (main) {
                        main.innerHTML = html;
                        this.initializeComponents();
                    }
                }
            })
            .catch(error => {
                console.error('AJAX load error:', error);
                this.showNotification('Error al cargar el contenido', 'error');
            });
    },
    
    // Handle keyboard shortcuts
    handleKeyboardShortcuts: function(e) {
        // Ctrl/Cmd + K for search
        if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
            e.preventDefault();
            const searchInput = document.querySelector('input[type="search"], input[placeholder*="buscar"], input[placeholder*="Buscar"]');
            if (searchInput) {
                searchInput.focus();
            }
        }
        
        // Escape to close modals
        if (e.key === 'Escape') {
            const modal = document.querySelector('.modal:not(.hidden)');
            if (modal) {
                modal.classList.add('hidden');
            }
        }
    },
    
    // Handle window resize
    handleResize: function() {
        // Update mobile menu state
        const mobileMenu = document.getElementById('mobile-menu');
        if (mobileMenu && window.innerWidth >= 768) {
            mobileMenu.classList.add('hidden');
        }
        
        // Update chart sizes
        if (window.Chart) {
            Chart.helpers.each(Chart.instances, function(instance) {
                instance.resize();
            });
        }
    },
    
    // Handle connection change
    handleConnectionChange: function(e) {
        const isOnline = e.type === 'online';
        const message = isOnline ? 'Conexión restaurada' : 'Sin conexión a internet';
        const type = isOnline ? 'success' : 'warning';
        
        this.showNotification(message, type, 3000);
    },
    
    // Utility functions
    debounce: function(func, wait) {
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
    
    // Validation helpers
    isValidEmail: function(email) {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(email);
    },
    
    isValidPhone: function(phone) {
        const re = /^[\+]?[\d\s\-\(\)]{8,}$/;
        return re.test(phone);
    },
    
    // Format numbers
    formatNumber: function(num, decimals = 0) {
        return new Intl.NumberFormat('es-SV', {
            minimumFractionDigits: decimals,
            maximumFractionDigits: decimals
        }).format(num);
    },
    
    // Format currency
    formatCurrency: function(amount) {
        return new Intl.NumberFormat('es-SV', {
            style: 'currency',
            currency: 'USD'
        }).format(amount);
    },
    
    // Format date
    formatDate: function(date, options = {}) {
        const defaultOptions = {
            year: 'numeric',
            month: '2-digit',
            day: '2-digit'
        };
        
        return new Intl.DateTimeFormat('es-SV', { ...defaultOptions, ...options }).format(new Date(date));
    },
    
    // API helper
    api: {
        get: function(endpoint) {
            return fetch(`${SistemaGT.config.apiUrl}/${endpoint}`)
                .then(response => response.json());
        },
        
        post: function(endpoint, data) {
            return fetch(`${SistemaGT.config.apiUrl}/${endpoint}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(data)
            }).then(response => response.json());
        },
        
        put: function(endpoint, data) {
            return fetch(`${SistemaGT.config.apiUrl}/${endpoint}`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(data)
            }).then(response => response.json());
        },
        
        delete: function(endpoint) {
            return fetch(`${SistemaGT.config.apiUrl}/${endpoint}`, {
                method: 'DELETE'
            }).then(response => response.json());
        }
    }
};

// Initialize when DOM is ready
document.addEventListener('DOMContentLoaded', function() {
    SistemaGT.init();
});

// CSS animations
const style = document.createElement('style');
style.textContent = `
    @keyframes fadeOut {
        from { opacity: 1; transform: scale(1); }
        to { opacity: 0; transform: scale(0.95); }
    }
    
    @keyframes alertSlideOut {
        from { opacity: 1; transform: translateY(0); }
        to { opacity: 0; transform: translateY(-20px); }
    }
    
    .notification-item {
        animation: alertSlideIn 0.3s ease-out;
    }
`;
document.head.appendChild(style);
