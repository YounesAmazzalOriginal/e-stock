const category_stats_canvas = document.getElementById("category_stats");
const graph_type = document.getElementById("graph_type");

const categoryColors = [
    "#EC4899", "#F43F5E", "#EF4444", "#F97316",
    "#F59E0B", "#EAB308", "#84CC16", "#22C55E",
    "#10B981", "#14B8A6", "#06B6D4", "#0EA5E9",
    "#6366F1", "#8B5CF6", "#A855F7", "#D946EF",
    "#3B82F6", "#4F46E5", "#7C3AED", "#C026D3",
    "#DB2777", "#EA580C", "#65A30D", "#0D9488"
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