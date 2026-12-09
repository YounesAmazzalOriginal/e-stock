const category_stats_canvas = document.getElementById("category_stats");
const graph_type = document.getElementById("graph_type");

const categoryColors = [
    "#64748B", "#A78BFA", "#C08470", "#5F9EA0",
    "#D4A373", "#818CF8", "#A3A380", "#D17B88",
    "#6B8E9B", "#B39DDB", "#C9A66B", "#7D9B76",
    "#B07D62", "#7293A8", "#A68A9D", "#9C8C6D",
    "#568F87", "#D18F70", "#7C83A8", "#A4B494",
    "#C17C8A", "#8D78A8", "#B5A089", "#668C99"
];

let chart;

function createChart(type) {

    if (chart) {
        chart.destroy();
    }

    chart = new Chart(category_stats_canvas, {
        type: type,

        data: {
            labels: Object.keys(category_stats),

            datasets: [{
                label: "Categories and quantities",
                data: Object.values(category_stats),

                backgroundColor: Object.keys(category_stats).map(
                    (_, index) => categoryColors[index % categoryColors.length]
                ),

                borderColor: "#151F30",
                borderWidth: 3
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            ...(type === "doughnut" ? { cutout: "65%" } : {}),

            plugins: {
                legend: {
                    position: "bottom",
                    labels: {
                        color: "#94A3B8",
                        padding: 15
                    }
                }
            }
        }
    });
}

createChart(graph_type.value || "bar");

graph_type.addEventListener("change", function () {
    createChart(this.value);
});