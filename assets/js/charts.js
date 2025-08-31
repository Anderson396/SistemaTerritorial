/**
 * Charts functionality for Sistema de Gestión Territorial Educativa
 * Handles Chart.js visualizations, dashboard charts, and report graphics
 */

window.SistemaGT = window.SistemaGT || {};

SistemaGT.Charts = {
    // Chart instances
    charts: {},
    
    // Chart configurations
    config: {
        defaultColors: [
            '#3b82f6', '#ef4444', '#22c55e', '#f59e0b',
            '#8b5cf6', '#ec4899', '#06b6d4', '#84cc16',
            '#f97316', '#6366f1', '#14b8a6', '#f43f5e'
        ],
        
        defaultOptions: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 20,
                        usePointStyle: true,
                        font: {
                            family: 'Inter, sans-serif',
                            size: 12
                        }
                    }
                },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    titleColor: 'white',
                    bodyColor: 'white',
                    borderColor: 'rgba(255, 255, 255, 0.1)',
                    borderWidth: 1,
                    cornerRadius: 8,
                    displayColors: true,
                    titleFont: {
                        family: 'Inter, sans-serif',
                        size: 14,
                        weight: 'bold'
                    },
                    bodyFont: {
                        family: 'Inter, sans-serif',
                        size: 13
                    }
                }
            },
            scales: {
                x: {
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)',
                        borderColor: 'rgba(0, 0, 0, 0.1)'
                    },
                    ticks: {
                        font: {
                            family: 'Inter, sans-serif',
                            size: 11
                        },
                        color: '#6b7280'
                    }
                },
                y: {
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)',
                        borderColor: 'rgba(0, 0, 0, 0.1)'
                    },
                    ticks: {
                        font: {
                            family: 'Inter, sans-serif',
                            size: 11
                        },
                        color: '#6b7280'
                    }
                }
            }
        }
    },
    
    // Initialize charts module
    init: function() {
        this.setupChartJS();
        this.initializeDashboardCharts();
        this.setupEventListeners();
    },
    
    // Setup Chart.js defaults
    setupChartJS: function() {
        if (typeof Chart === 'undefined') {
            console.warn('Chart.js not loaded');
            return;
        }
        
        // Set global defaults
        Chart.defaults.font.family = 'Inter, sans-serif';
        Chart.defaults.color = '#6b7280';
        Chart.defaults.borderColor = 'rgba(0, 0, 0, 0.1)';
        
        // Register plugins if needed
        if (Chart.registry) {
            // Any custom plugins would be registered here
        }
    },
    
    // Initialize dashboard charts
    initializeDashboardCharts: function() {
        // Only initialize for admin users
        if (!SistemaGT.user || !SistemaGT.user.es_admin) {
            return;
        }
        
        // Initialize visits chart
        this.initializeVisitsChart();
        
        // Initialize department distribution chart
        this.initializeDepartmentChart();
        
        // Initialize institutions by sector chart
        this.initializeInstitutionsSectorChart();
        
        // Initialize institutions by level chart
        this.initializeInstitutionsLevelChart();
    },
    
    // Setup event listeners
    setupEventListeners: function() {
        // Chart refresh buttons
        document.addEventListener('click', (e) => {
            if (e.target.matches('[data-refresh-chart]')) {
                const chartId = e.target.dataset.refreshChart;
                this.refreshChart(chartId);
            }
        });
        
        // Chart export buttons
        document.addEventListener('click', (e) => {
            if (e.target.matches('[data-export-chart]')) {
                const chartId = e.target.dataset.exportChart;
                const format = e.target.dataset.format || 'png';
                this.exportChart(chartId, format);
            }
        });
        
        // Chart type switchers
        document.addEventListener('change', (e) => {
            if (e.target.matches('[data-chart-type]')) {
                const chartId = e.target.dataset.chartId;
                const newType = e.target.value;
                this.switchChartType(chartId, newType);
            }
        });
    },
    
    // Initialize visits over time chart
    initializeVisitsChart: function() {
        const canvas = document.getElementById('visitsChart');
        if (!canvas) return;
        
        this.showChartLoading(canvas);
        
        SistemaGT.api.get('reports.php/chart-data?type=visits-by-month')
            .then(response => {
                this.hideChartLoading(canvas);
                
                if (response.success) {
                    this.createLineChart('visitsChart', response.chart_data, {
                        title: 'Visitas por Mes',
                        subtitle: 'Tendencia de visitas en los últimos 12 meses'
                    });
                }
            })
            .catch(error => {
                this.hideChartLoading(canvas);
                this.showChartError(canvas, 'Error al cargar datos de visitas');
                console.error('Error loading visits chart:', error);
            });
    },
    
    // Initialize department distribution chart
    initializeDepartmentChart: function() {
        const canvas = document.getElementById('departmentChart');
        if (!canvas) return;
        
        this.showChartLoading(canvas);
        
        SistemaGT.api.get('reports.php/chart-data?type=visits-by-department')
            .then(response => {
                this.hideChartLoading(canvas);
                
                if (response.success) {
                    this.createDoughnutChart('departmentChart', response.chart_data, {
                        title: 'Visitas por Departamento',
                        subtitle: 'Distribución geográfica de visitas'
                    });
                }
            })
            .catch(error => {
                this.hideChartLoading(canvas);
                this.showChartError(canvas, 'Error al cargar datos por departamento');
                console.error('Error loading department chart:', error);
            });
    },
    
    // Initialize institutions by sector chart
    initializeInstitutionsSectorChart: function() {
        const canvas = document.getElementById('sectorChart');
        if (!canvas) return;
        
        this.showChartLoading(canvas);
        
        SistemaGT.api.get('reports.php/chart-data?type=institutions-by-sector')
            .then(response => {
                this.hideChartLoading(canvas);
                
                if (response.success) {
                    this.createPieChart('sectorChart', response.chart_data, {
                        title: 'Instituciones por Sector',
                        subtitle: 'Distribución público/privado'
                    });
                }
            })
            .catch(error => {
                this.hideChartLoading(canvas);
                this.showChartError(canvas, 'Error al cargar datos por sector');
                console.error('Error loading sector chart:', error);
            });
    },
    
    // Initialize institutions by level chart
    initializeInstitutionsLevelChart: function() {
        const canvas = document.getElementById('levelChart');
        if (!canvas) return;
        
        this.showChartLoading(canvas);
        
        SistemaGT.api.get('reports.php/chart-data?type=institutions-by-level')
            .then(response => {
                this.hideChartLoading(canvas);
                
                if (response.success) {
                    this.createBarChart('levelChart', response.chart_data, {
                        title: 'Instituciones por Nivel Educativo',
                        subtitle: 'Distribución por nivel académico'
                    });
                }
            })
            .catch(error => {
                this.hideChartLoading(canvas);
                this.showChartError(canvas, 'Error al cargar datos por nivel');
                console.error('Error loading level chart:', error);
            });
    },
    
    // Create line chart
    createLineChart: function(canvasId, data, options = {}) {
        const ctx = document.getElementById(canvasId);
        if (!ctx) return null;
        
        const config = {
            type: 'line',
            data: {
                ...data,
                datasets: data.datasets.map(dataset => ({
                    ...dataset,
                    tension: 0.4,
                    fill: false,
                    pointBackgroundColor: dataset.borderColor,
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 5,
                    pointHoverRadius: 7
                }))
            },
            options: {
                ...this.config.defaultOptions,
                plugins: {
                    ...this.config.defaultOptions.plugins,
                    title: {
                        display: !!options.title,
                        text: options.title,
                        font: {
                            family: 'Inter, sans-serif',
                            size: 16,
                            weight: 'bold'
                        },
                        color: '#1f2937',
                        padding: 20
                    },
                    subtitle: {
                        display: !!options.subtitle,
                        text: options.subtitle,
                        font: {
                            family: 'Inter, sans-serif',
                            size: 12
                        },
                        color: '#6b7280'
                    }
                },
                interaction: {
                    intersect: false,
                    mode: 'index'
                },
                hover: {
                    intersect: false,
                    mode: 'index'
                }
            }
        };
        
        // Destroy existing chart if it exists
        if (this.charts[canvasId]) {
            this.charts[canvasId].destroy();
        }
        
        this.charts[canvasId] = new Chart(ctx, config);
        return this.charts[canvasId];
    },
    
    // Create bar chart
    createBarChart: function(canvasId, data, options = {}) {
        const ctx = document.getElementById(canvasId);
        if (!ctx) return null;
        
        const config = {
            type: 'bar',
            data: {
                ...data,
                datasets: data.datasets.map(dataset => ({
                    ...dataset,
                    borderRadius: 4,
                    borderSkipped: false,
                    borderWidth: 1,
                    borderColor: 'rgba(255, 255, 255, 0.8)'
                }))
            },
            options: {
                ...this.config.defaultOptions,
                plugins: {
                    ...this.config.defaultOptions.plugins,
                    title: {
                        display: !!options.title,
                        text: options.title,
                        font: {
                            family: 'Inter, sans-serif',
                            size: 16,
                            weight: 'bold'
                        },
                        color: '#1f2937',
                        padding: 20
                    }
                }
            }
        };
        
        // Destroy existing chart if it exists
        if (this.charts[canvasId]) {
            this.charts[canvasId].destroy();
        }
        
        this.charts[canvasId] = new Chart(ctx, config);
        return this.charts[canvasId];
    },
    
    // Create pie chart
    createPieChart: function(canvasId, data, options = {}) {
        const ctx = document.getElementById(canvasId);
        if (!ctx) return null;
        
        const config = {
            type: 'pie',
            data: {
                ...data,
                datasets: data.datasets.map(dataset => ({
                    ...dataset,
                    borderWidth: 2,
                    borderColor: '#fff',
                    hoverBorderWidth: 3
                }))
            },
            options: {
                ...this.config.defaultOptions,
                plugins: {
                    ...this.config.defaultOptions.plugins,
                    title: {
                        display: !!options.title,
                        text: options.title,
                        font: {
                            family: 'Inter, sans-serif',
                            size: 16,
                            weight: 'bold'
                        },
                        color: '#1f2937',
                        padding: 20
                    }
                }
            }
        };
        
        // Remove scales for pie charts
        delete config.options.scales;
        
        // Destroy existing chart if it exists
        if (this.charts[canvasId]) {
            this.charts[canvasId].destroy();
        }
        
        this.charts[canvasId] = new Chart(ctx, config);
        return this.charts[canvasId];
    },
    
    // Create doughnut chart
    createDoughnutChart: function(canvasId, data, options = {}) {
        const ctx = document.getElementById(canvasId);
        if (!ctx) return null;
        
        const config = {
            type: 'doughnut',
            data: {
                ...data,
                datasets: data.datasets.map(dataset => ({
                    ...dataset,
                    borderWidth: 2,
                    borderColor: '#fff',
                    hoverBorderWidth: 3,
                    cutout: '60%'
                }))
            },
            options: {
                ...this.config.defaultOptions,
                plugins: {
                    ...this.config.defaultOptions.plugins,
                    title: {
                        display: !!options.title,
                        text: options.title,
                        font: {
                            family: 'Inter, sans-serif',
                            size: 16,
                            weight: 'bold'
                        },
                        color: '#1f2937',
                        padding: 20
                    }
                }
            }
        };
        
        // Remove scales for doughnut charts
        delete config.options.scales;
        
        // Destroy existing chart if it exists
        if (this.charts[canvasId]) {
            this.charts[canvasId].destroy();
        }
        
        this.charts[canvasId] = new Chart(ctx, config);
        return this.charts[canvasId];
    },
    
    // Create custom chart with specific configuration
    createCustomChart: function(canvasId, type, data, customOptions = {}) {
        const ctx = document.getElementById(canvasId);
        if (!ctx) return null;
        
        const config = {
            type: type,
            data: data,
            options: {
                ...this.config.defaultOptions,
                ...customOptions
            }
        };
        
        // Remove scales for pie/doughnut charts
        if (['pie', 'doughnut'].includes(type)) {
            delete config.options.scales;
        }
        
        // Destroy existing chart if it exists
        if (this.charts[canvasId]) {
            this.charts[canvasId].destroy();
        }
        
        this.charts[canvasId] = new Chart(ctx, config);
        return this.charts[canvasId];
    },
    
    // Update chart data
    updateChart: function(chartId, newData) {
        const chart = this.charts[chartId];
        if (!chart) return;
        
        // Update data
        chart.data = newData;
        
        // Animate update
        chart.update('active');
    },
    
    // Refresh chart with new data from API
    refreshChart: function(chartId) {
        const chart = this.charts[chartId];
        if (!chart) return;
        
        const canvas = document.getElementById(chartId);
        this.showChartLoading(canvas);
        
        // Determine chart type and fetch appropriate data
        let endpoint = '';
        switch (chartId) {
            case 'visitsChart':
                endpoint = 'visits-by-month';
                break;
            case 'departmentChart':
                endpoint = 'visits-by-department';
                break;
            case 'sectorChart':
                endpoint = 'institutions-by-sector';
                break;
            case 'levelChart':
                endpoint = 'institutions-by-level';
                break;
            default:
                this.hideChartLoading(canvas);
                return;
        }
        
        SistemaGT.api.get(`reports.php/chart-data?type=${endpoint}`)
            .then(response => {
                this.hideChartLoading(canvas);
                
                if (response.success) {
                    this.updateChart(chartId, response.chart_data);
                    SistemaGT.showNotification('Gráfico actualizado correctamente', 'success');
                }
            })
            .catch(error => {
                this.hideChartLoading(canvas);
                SistemaGT.showNotification('Error al actualizar el gráfico', 'error');
                console.error('Error refreshing chart:', error);
            });
    },
    
    // Switch chart type
    switchChartType: function(chartId, newType) {
        const chart = this.charts[chartId];
        if (!chart) return;
        
        const currentData = chart.data;
        chart.destroy();
        
        // Recreate chart with new type
        this.createCustomChart(chartId, newType, currentData);
    },
    
    // Export chart as image
    exportChart: function(chartId, format = 'png') {
        const chart = this.charts[chartId];
        if (!chart) return;
        
        try {
            const url = chart.toBase64Image('image/' + format, 1.0);
            
            // Create download link
            const link = document.createElement('a');
            link.download = `${chartId}_${new Date().toISOString().split('T')[0]}.${format}`;
            link.href = url;
            
            // Trigger download
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            
            SistemaGT.showNotification('Gráfico exportado exitosamente', 'success');
        } catch (error) {
            console.error('Error exporting chart:', error);
            SistemaGT.showNotification('Error al exportar el gráfico', 'error');
        }
    },
    
    // Show loading state on chart
    showChartLoading: function(canvas) {
        const container = canvas.parentElement;
        
        // Create loading overlay
        const loading = document.createElement('div');
        loading.className = 'chart-loading absolute inset-0 flex items-center justify-center bg-white bg-opacity-75 z-10';
        loading.innerHTML = `
            <div class="flex items-center space-x-3">
                <div class="spinner"></div>
                <span class="text-gray-600">Cargando gráfico...</span>
            </div>
        `;
        
        container.style.position = 'relative';
        container.appendChild(loading);
    },
    
    // Hide loading state
    hideChartLoading: function(canvas) {
        const container = canvas.parentElement;
        const loading = container.querySelector('.chart-loading');
        if (loading) {
            loading.remove();
        }
    },
    
    // Show error state on chart
    showChartError: function(canvas, message) {
        const container = canvas.parentElement;
        
        // Create error overlay
        const error = document.createElement('div');
        error.className = 'chart-error absolute inset-0 flex items-center justify-center bg-red-50 z-10';
        error.innerHTML = `
            <div class="text-center">
                <i class="fas fa-exclamation-triangle text-red-500 text-3xl mb-3"></i>
                <p class="text-red-700 font-medium">${message}</p>
                <button onclick="SistemaGT.Charts.retryChart('${canvas.id}')" 
                        class="mt-3 bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded text-sm transition-colors">
                    Reintentar
                </button>
            </div>
        `;
        
        container.style.position = 'relative';
        container.appendChild(error);
    },
    
    // Retry loading chart
    retryChart: function(chartId) {
        const canvas = document.getElementById(chartId);
        const container = canvas.parentElement;
        const error = container.querySelector('.chart-error');
        
        if (error) {
            error.remove();
        }
        
        // Reinitialize the specific chart
        switch (chartId) {
            case 'visitsChart':
                this.initializeVisitsChart();
                break;
            case 'departmentChart':
                this.initializeDepartmentChart();
                break;
            case 'sectorChart':
                this.initializeInstitutionsSectorChart();
                break;
            case 'levelChart':
                this.initializeInstitutionsLevelChart();
                break;
        }
    },
    
    // Resize all charts (useful for responsive layouts)
    resizeCharts: function() {
        Object.values(this.charts).forEach(chart => {
            if (chart && typeof chart.resize === 'function') {
                chart.resize();
            }
        });
    },
    
    // Destroy all charts
    destroyCharts: function() {
        Object.values(this.charts).forEach(chart => {
            if (chart && typeof chart.destroy === 'function') {
                chart.destroy();
            }
        });
        this.charts = {};
    },
    
    // Get chart instance
    getChart: function(chartId) {
        return this.charts[chartId] || null;
    },
    
    // Utility function to generate color palette
    generateColors: function(count) {
        const colors = [];
        for (let i = 0; i < count; i++) {
            if (i < this.config.defaultColors.length) {
                colors.push(this.config.defaultColors[i]);
            } else {
                // Generate additional colors using HSL
                const hue = (i * 137.508) % 360; // Golden angle approximation
                colors.push(`hsl(${hue}, 70%, 50%)`);
            }
        }
        return colors;
    },
    
    // Create gradient for charts
    createGradient: function(ctx, color) {
        const gradient = ctx.createLinearGradient(0, 0, 0, 400);
        gradient.addColorStop(0, color + '80'); // 50% opacity
        gradient.addColorStop(1, color + '00'); // 0% opacity
        return gradient;
    }
};

// Global function for initializing charts (called from HTML)
window.initializeCharts = function() {
    if (typeof Chart !== 'undefined') {
        SistemaGT.Charts.init();
    } else {
        console.warn('Chart.js not available for initialization');
    }
};

// Initialize when DOM is ready and Chart.js is available
document.addEventListener('DOMContentLoaded', function() {
    if (typeof Chart !== 'undefined') {
        SistemaGT.Charts.init();
    }
});

// Handle window resize
window.addEventListener('resize', SistemaGT.debounce(function() {
    SistemaGT.Charts.resizeCharts();
}, 250));

// Cleanup when leaving page
window.addEventListener('beforeunload', function() {
    SistemaGT.Charts.destroyCharts();
});
