window.addEventListener('DOMContentLoaded', () => {
    if (!window.cashflowData || !window.categoryData) return;

    const { labels, income, expenses } = window.cashflowData;

    const ctx1 = document.getElementById('cashflowChart').getContext('2d');
    new Chart(ctx1, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Einnahmen',
                    data: income,
                    backgroundColor: 'rgba(0, 200, 100, 0.7)',
                    stack: 'cashflow'
                },
                {
                    label: 'Ausgaben',
                    data: expenses.map(x => -Math.abs(x)),
                    backgroundColor: 'rgba(200, 0, 50, 0.7)',
                    stack: 'cashflow'
                }
            ]
        },
        options: {
            responsive: true,
            plugins: {
                title: {
                    display: true,
                    text: 'Cashflow pro Monat'
                },
                tooltip: {
                    callbacks: {
                        label: context =>
                            context.dataset.label + ': ' +
                            context.parsed.y.toLocaleString('de-DE', { minimumFractionDigits: 2 }) + ' €'
                    }
                }
            },
            scales: {
                y: {
                    stacked: true,
                    ticks: {
                        callback: val => val + ' €'
                    }
                },
                x: {
                    stacked: true
                }
            }
        }
    });

    const ctx2 = document.getElementById('categoryChart').getContext('2d');
    new Chart(ctx2, {
        type: 'bar',
        data: {
            labels: window.categoryData.labels,
            datasets: [{
                label: 'Ausgaben (€)',
                data: window.categoryData.values,
                backgroundColor: 'rgba(54, 162, 235, 0.6)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1
            }]
        },
        options: {
            indexAxis: 'y',
            plugins: {
                legend: { display: false },
                title: {
                    display: true,
                    text: 'Ausgaben nach Kategorie'
                }
            },
            scales: {
                x: {
                    beginAtZero: true,
                    ticks: {
                        callback: val => val + ' €'
                    }
                }
            }
        }
    });
});