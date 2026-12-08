
const total_products_canvas = document.getElementById("total_products");
const total_stock_canvas = document.getElementById("total_stock");
const total_users_canvas = document.getElementById("total_users");

// 1. Total Products - Doughnut Chart
new Chart(total_products_canvas, {
    type: "doughnut",
    data: {
        labels: ["Products"],
        datasets: [{
            data: [total_products],
            backgroundColor: ["#e58a32"],
            borderWidth: 0
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            }
        },
        cutout: "70%"
    }
});

// 2. Total Stock - Bar Chart
new Chart(total_stock_canvas, {
    type: "bar",
    data: {
        labels: ["Stock"],
        datasets: [{
            label: "Total Stock",
            data: [total_stock],
            backgroundColor: "#22c55e",
            borderRadius: 6,
            barThickness: 40
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    precision: 0
                }
            }
        }
    }
});

// 3. Total Users - Line Chart
new Chart(total_users_canvas, {
    type: "line",
    data: {
        labels: ["Users"],
        datasets: [{
            label: "Total Users",
            data: [total_users],
            borderColor: "#3b82f6",
            backgroundColor: "rgba(59, 130, 246, 0.15)",
            fill: true,
            tension: 0.4,
            pointRadius: 5
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    precision: 0
                }
            }
        }
    }
});
