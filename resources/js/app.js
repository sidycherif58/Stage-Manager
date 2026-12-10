import './bootstrap';

import Alpine from 'alpinejs';
import Chart from 'chart.js/auto';

window.Alpine = Alpine;

Alpine.start();

const enrollmentChart = document.querySelector('#enrollment-chart');
if (enrollmentChart) {
    new Chart(enrollmentChart, {
        type: 'doughnut',
        data: {
            labels: ['En cours', 'Terminées', 'Abandonnées'],
            datasets: [{
                data: [
                    Number(enrollmentChart.dataset.enCours),
                    Number(enrollmentChart.dataset.terminee),
                    Number(enrollmentChart.dataset.abandonnee),
                ],
                backgroundColor: ['#4f46e5', '#16a34a', '#dc2626'],
            }],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
        },
    });
}
