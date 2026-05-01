// Charts and Data Visualization

// Chart.js Configuration
Chart.defaults.font.family = "'Segoe UI', Tahoma, Geneva, Verdana, sans-serif";
Chart.defaults.font.size = 12;
Chart.defaults.color = '#666';

// Initialize all charts
document.addEventListener('DOMContentLoaded', function() {
    initializeAllCharts();
});

function initializeAllCharts() {
    // Population Trends Chart
    const populationCtx = document.getElementById('populationChart')?.getContext('2d');
    if (populationCtx) createPopulationChart(populationCtx);
    
    // Species Distribution Chart
    const distributionCtx = document.getElementById('distributionChart')?.getContext('2d');
    if (distributionCtx) createDistributionChart(distributionCtx);
    
    // Monthly Sightings Chart
    const sightingsCtx = document.getElementById('sightingsChart')?.getContext('2d');
    if (sightingsCtx) createSightingsChart(sightingsCtx);
    
    // Impact Metrics Chart
    const impactCtx = document.getElementById('impactChart')?.getContext('2d');
    if (impactCtx) createImpactChart(impactCtx);
    
    // User Growth Chart
    const growthCtx = document.getElementById('growthChart')?.getContext('2d');
    if (growthCtx) createUserGrowthChart(growthCtx);
    
    // Species Comparison Chart
    const comparisonCtx = document.getElementById('comparisonChart')?.getContext('2d');
    if (comparisonCtx) createComparisonChart(comparisonCtx);
    
    // Regional Chart
    const regionalCtx = document.getElementById('regionalChart')?.getContext('2d');
    if (regionalCtx) createRegionalChart(regionalCtx);
}

// Population Trends Chart (Line)
function createPopulationChart(ctx, customData = null) {
    const data = customData || {
        labels: ['2019', '2020', '2021', '2022', '2023', '2024'],
        datasets: [
            {
                label: 'Fox Population',
                data: [120, 135, 150, 170, 195, 220],
                borderColor: '#2c5f2d',
                backgroundColor: 'rgba(44, 95, 45, 0.1)',
                borderWidth: 3,
                tension: 0.4,
                fill: true,
                pointBackgroundColor: '#2c5f2d',
                pointBorderColor: '#fff',
                pointRadius: 5,
                pointHoverRadius: 7
            },
            {
                label: 'Bird Species',
                data: [45, 52, 58, 65, 72, 78],
                borderColor: '#ff9800',
                backgroundColor: 'rgba(255, 152, 0, 0.1)',
                borderWidth: 3,
                tension: 0.4,
                fill: true,
                pointBackgroundColor: '#ff9800',
                pointBorderColor: '#fff',
                pointRadius: 5,
                pointHoverRadius: 7
            },
            {
                label: 'Squirrel Population',
                data: [200, 215, 230, 250, 280, 310],
                borderColor: '#8b5a2b',
                backgroundColor: 'rgba(139, 90, 43, 0.1)',
                borderWidth: 3,
                tension: 0.4,
                fill: true,
                pointBackgroundColor: '#8b5a2b',
                pointBorderColor: '#fff',
                pointRadius: 5,
                pointHoverRadius: 7
            }
        ]
    };
    
    return new Chart(ctx, {
        type: 'line',
        data: data,
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: {
                mode: 'index',
                intersect: false
            },
            plugins: {
                legend: {
                    position: 'top',
                    labels: {
                        usePointStyle: true,
                        boxWidth: 10
                    }
                },
                tooltip: {
                    mode: 'index',
                    intersect: false,
                    backgroundColor: 'rgba(0,0,0,0.8)',
                    titleColor: '#fff',
                    bodyColor: '#ddd',
                    borderColor: '#2c5f2d',
                    borderWidth: 1
                },
                title: {
                    display: true,
                    text: 'Urban Wildlife Population Trends',
                    font: {
                        size: 16,
                        weight: 'bold'
                    },
                    padding: { bottom: 20 }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Population Count',
                        font: { weight: 'bold' }
                    },
                    grid: {
                        color: 'rgba(0,0,0,0.05)'
                    }
                },
                x: {
                    title: {
                        display: true,
                        text: 'Year',
                        font: { weight: 'bold' }
                    },
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
}

// Species Distribution Chart (Doughnut)
function createDistributionChart(ctx, customData = null) {
    const data = customData || {
        labels: ['Mammals', 'Birds', 'Reptiles', 'Amphibians', 'Insects', 'Others'],
        datasets: [{
            data: [35, 40, 10, 8, 5, 2],
            backgroundColor: [
                '#2c5f2d',
                '#ff9800',
                '#8b5a2b',
                '#4a8b4b',
                '#e68900',
                '#aaa'
            ],
            borderWidth: 2,
            borderColor: '#fff',
            hoverOffset: 10
        }]
    };
    
    return new Chart(ctx, {
        type: 'doughnut',
        data: data,
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '60%',
            plugins: {
                legend: {
                    position: 'right',
                    labels: {
                        usePointStyle: true,
                        padding: 15
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const label = context.label || '';
                            const value = context.parsed || 0;
                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                            const percentage = ((value / total) * 100).toFixed(1);
                            return `${label}: ${value} (${percentage}%)`;
                        }
                    }
                },
                title: {
                    display: true,
                    text: 'Species Distribution in Urban Areas',
                    font: {
                        size: 16,
                        weight: 'bold'
                    },
                    padding: { bottom: 20 }
                }
            }
        }
    });
}

// Monthly Sightings Chart (Bar)
function createSightingsChart(ctx, customData = null) {
    const data = customData || {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
        datasets: [
            {
                label: '2024 Sightings',
                data: [45, 52, 60, 75, 85, 95, 110, 105, 90, 78, 65, 55],
                backgroundColor: 'rgba(44, 95, 45, 0.8)',
                borderRadius: 8,
                borderSkipped: false
            },
            {
                label: '2023 Sightings',
                data: [38, 44, 52, 65, 72, 82, 95, 90, 78, 68, 58, 48],
                backgroundColor: 'rgba(255, 152, 0, 0.8)',
                borderRadius: 8,
                borderSkipped: false
            }
        ]
    };
    
    return new Chart(ctx, {
        type: 'bar',
        data: data,
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                    labels: {
                        usePointStyle: true,
                        boxWidth: 10
                    }
                },
                tooltip: {
                    mode: 'index',
                    intersect: false
                },
                title: {
                    display: true,
                    text: 'Monthly Wildlife Sightings Report',
                    font: {
                        size: 16,
                        weight: 'bold'
                    },
                    padding: { bottom: 20 }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Number of Sightings',
                        font: { weight: 'bold' }
                    },
                    grid: {
                        color: 'rgba(0,0,0,0.05)'
                    }
                },
                x: {
                    title: {
                        display: true,
                        text: 'Month',
                        font: { weight: 'bold' }
                    },
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
}

// Impact Metrics Chart (Radar)
function createImpactChart(ctx, customData = null) {
    const data = customData || {
        labels: ['Biodiversity', 'Habitat Conservation', 'Public Awareness', 'Policy Impact', 'Research Contribution', 'Community Engagement'],
        datasets: [
            {
                label: 'Current Year',
                data: [85, 70, 75, 65, 80, 88],
                backgroundColor: 'rgba(44, 95, 45, 0.2)',
                borderColor: '#2c5f2d',
                borderWidth: 2,
                pointBackgroundColor: '#2c5f2d',
                pointBorderColor: '#fff',
                pointRadius: 5,
                pointHoverRadius: 7
            },
            {
                label: 'Previous Year',
                data: [75, 60, 65, 55, 70, 75],
                backgroundColor: 'rgba(255, 152, 0, 0.2)',
                borderColor: '#ff9800',
                borderWidth: 2,
                pointBackgroundColor: '#ff9800',
                pointBorderColor: '#fff',
                pointRadius: 5,
                pointHoverRadius: 7
            }
        ]
    };
    
    return new Chart(ctx, {
        type: 'radar',
        data: data,
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                    labels: {
                        usePointStyle: true
                    }
                },
                tooltip: {
                    mode: 'index'
                },
                title: {
                    display: true,
                    text: 'Project Impact Assessment',
                    font: {
                        size: 16,
                        weight: 'bold'
                    },
                    padding: { bottom: 20 }
                }
            },
            scales: {
                r: {
                    beginAtZero: true,
                    max: 100,
                    ticks: {
                        stepSize: 20,
                        backdropColor: 'transparent'
                    },
                    grid: {
                        color: 'rgba(0,0,0,0.1)'
                    }
                }
            }
        }
    });
}

// User Growth Chart (Line)
function createUserGrowthChart(ctx, customData = null) {
    const data = customData || {
        labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4', 'Week 5', 'Week 6', 'Week 7', 'Week 8', 'Week 9', 'Week 10', 'Week 11', 'Week 12'],
        datasets: [
            {
                label: 'New Users',
                data: [50, 75, 110, 145, 180, 210, 245, 280, 310, 345, 370, 400],
                borderColor: '#2c5f2d',
                backgroundColor: 'rgba(44, 95, 45, 0.1)',
                fill: true,
                tension: 0.4,
                borderWidth: 3,
                pointRadius: 4,
                pointHoverRadius: 6
            },
            {
                label: 'Active Users',
                data: [30, 55, 85, 120, 155, 185, 215, 250, 280, 310, 335, 365],
                borderColor: '#ff9800',
                backgroundColor: 'rgba(255, 152, 0, 0.1)',
                fill: true,
                tension: 0.4,
                borderWidth: 3,
                pointRadius: 4,
                pointHoverRadius: 6
            }
        ]
    };
    
    return new Chart(ctx, {
        type: 'line',
        data: data,
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top'
                },
                tooltip: {
                    mode: 'index',
                    intersect: false
                },
                title: {
                    display: true,
                    text: 'User Growth Analytics',
                    font: {
                        size: 16,
                        weight: 'bold'
                    },
                    padding: { bottom: 20 }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Number of Users',
                        font: { weight: 'bold' }
                    }
                },
                x: {
                    title: {
                        display: true,
                        text: 'Time Period',
                        font: { weight: 'bold' }
                    }
                }
            }
        }
    });
}

// Species Comparison Chart (Horizontal Bar)
function createComparisonChart(ctx, customData = null) {
    const data = customData || {
        labels: ['New York', 'Los Angeles', 'Chicago', 'Houston', 'Phoenix', 'Philadelphia'],
        datasets: [
            {
                label: 'Diversity Score',
                data: [85, 72, 78, 65, 58, 70],
                backgroundColor: 'rgba(44, 95, 45, 0.8)',
                borderRadius: 8
            }
        ]
    };
    
    return new Chart(ctx, {
        type: 'bar',
        data: data,
        options: {
            indexAxis: 'y',
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return `Diversity Score: ${context.parsed.x}`;
                        }
                    }
                },
                title: {
                    display: true,
                    text: 'Urban Wildlife Diversity by City',
                    font: {
                        size: 16,
                        weight: 'bold'
                    },
                    padding: { bottom: 20 }
                }
            },
            scales: {
                x: {
                    beginAtZero: true,
                    max: 100,
                    title: {
                        display: true,
                        text: 'Diversity Score (0-100)',
                        font: { weight: 'bold' }
                    }
                },
                y: {
                    title: {
                        display: true,
                        text: 'City',
                        font: { weight: 'bold' }
                    }
                }
            }
        }
    });
}

// Regional Distribution Chart (Pie)
function createRegionalChart(ctx, customData = null) {
    const data = customData || {
        labels: ['North America', 'Europe', 'Asia', 'Australia', 'South America', 'Africa'],
        datasets: [{
            data: [45, 25, 15, 8, 5, 2],
            backgroundColor: [
                '#2c5f2d',
                '#ff9800',
                '#8b5a2b',
                '#4a8b4b',
                '#e68900',
                '#2196f3'
            ],
            borderWidth: 2,
            borderColor: '#fff'
        }]
    };
    
    return new Chart(ctx, {
        type: 'pie',
        data: data,
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'right'
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const label = context.label || '';
                            const value = context.parsed || 0;
                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                            const percentage = ((value / total) * 100).toFixed(1);
                            return `${label}: ${value}% (${percentage}%)`;
                        }
                    }
                },
                title: {
                    display: true,
                    text: 'Project Coverage by Region',
                    font: {
                        size: 16,
                        weight: 'bold'
                    },
                    padding: { bottom: 20 }
                }
            }
        }
    });
}

// Update Chart with New Data
async function updateChartData(chart, dataUrl) {
    try {
        const response = await fetch(dataUrl);
        const newData = await response.json();
        
        if (chart && newData) {
            chart.data = newData;
            chart.update();
            return true;
        }
    } catch (error) {
        console.error('Error updating chart:', error);
        return false;
    }
}

// Export Chart as Image
function exportChartAsImage(chart, filename = 'chart.png') {
    const link = document.createElement('a');
    link.download = filename;
    link.href = chart.canvas.toDataURL();
    link.click();
}

// Chart Animation Helper
function animateChart(chart, duration = 1000) {
    const originalData = JSON.parse(JSON.stringify(chart.data));
    const startTime = performance.now();
    
    function animate(currentTime) {
        const elapsed = currentTime - startTime;
        const progress = Math.min(elapsed / duration, 1);
        
        // Update chart data based on progress
        chart.data.datasets.forEach((dataset, index) => {
            dataset.data = originalData.datasets[index].data.map(value => value * progress);
        });
        
        chart.update();
        
        if (progress < 1) {
            requestAnimationFrame(animate);
        }
    }
    
    requestAnimationFrame(animate);
}

// Export functions for global use
window.createPopulationChart = createPopulationChart;
window.createDistributionChart = createDistributionChart;
window.createSightingsChart = createSightingsChart;
window.createImpactChart = createImpactChart;
window.createUserGrowthChart = createUserGrowthChart;
window.createComparisonChart = createComparisonChart;
window.createRegionalChart = createRegionalChart;
window.updateChartData = updateChartData;
window.exportChartAsImage = exportChartAsImage;
window.animateChart = animateChart;
window.initializeAllCharts = initializeAllCharts;