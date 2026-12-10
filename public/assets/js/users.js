const users_table = document.getElementById("users_table");
const users_graph = document.getElementById("users_graph");
const category_stats_canvas = document.getElementById("category_stats");

const categoryColors = ["#FF7F00", "#836FFF", "#00FF7F"];

let chart = new Chart(category_stats_canvas, {
    type: "doughnut",
    data: {
        labels: Object.keys(roles),
        datasets: [{
            label: "Users by role",
            data: Object.values(roles),
            backgroundColor: categoryColors,
            borderColor: "#151F30",
            borderWidth: 3
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: "65%",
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

function toggleUsers(param) {
    if (param == "users_graph") {
        users_table.classList.add("hidden");
        users_graph.classList.remove("hidden");
    } else {
        users_table.classList.remove("hidden");
        users_graph.classList.add("hidden");
    }
}

document.getElementById("visualisation_type").addEventListener("change", function () {
    toggleUsers(this.value);
});