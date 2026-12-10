document.addEventListener('DOMContentLoaded', function () {
    const canvas = document.getElementById('chartCategorias');
    if (!canvas) return;

    // Obtener los datos desde los atributos HTML data-*
    const labels = JSON.parse(canvas.dataset.labels || '[]');
    const dataValues = JSON.parse(canvas.dataset.values || '[]');

    const ctx = canvas.getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Inscritos',
                data: dataValues,
                backgroundColor: '#3b82f6',
                borderRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true } }
        }
    });
});