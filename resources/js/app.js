
import 'bootstrap';
import './bootstrap';

import Chart from 'chart.js/auto';

document.addEventListener('DOMContentLoaded', () => {
    const examCanvas = document.getElementById('examResultsChart');

    if (examCanvas) {
        new Chart(examCanvas, {
            type: 'line',
            data: {
                labels: ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'],
                datasets: [
                    {
                        label: 'Teachers',
                        data: [65, 45, 75, 55, 80, 68],
                        borderColor: '#873CE0',
                        backgroundColor: 'rgba(135, 60, 224, 0.08)',
                        tension: 0.4,
                        fill: true,
                        pointRadius: 3
                    },
                    {
                        label: 'Students',
                        data: [45, 70, 52, 78, 58, 85],
                        borderColor: '#55B9DC',
                        backgroundColor: 'rgba(85, 185, 220, 0.08)',
                        tension: 0.4,
                        fill: true,
                        pointRadius: 3
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                        align: 'end'
                    },
                    tooltip: {
                        enabled: true
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: '#F0ECF5'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    }

    const distributionCanvas = document.getElementById('studentDistributionChart');

    if (distributionCanvas) {
        new Chart(distributionCanvas, {
            type: 'doughnut',
            data: {
                labels: ['Male', 'Female'],
                datasets: [{
                    data: [55, 45],
                    backgroundColor: ['#873CE0', '#F2AA42'],
                    borderWidth: 0,
                    hoverOffset: 7
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '72%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            usePointStyle: true,
                            padding: 20
                        }
                    }
                }
            }
        });
    }
});
