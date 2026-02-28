import "./bootstrap";
import Prism from "prismjs";
import "prismjs/themes/prism.css";
import "prismjs/components/prism-json";

import { Chart, registerables } from "chart.js";
Chart.register(...registerables);

import getColor from "github-lang-colors";

window.copyElementValue = function (input_id, button_id) {
    let element = document.getElementById(input_id);
    let val = "";
    if (element.tagName === "INPUT") {
        val = element.value;
    } else {
        val = element.textContent;
    }
    navigator.clipboard.writeText(val);
    document.getElementById(button_id).textContent = "check";
};

const ctx = document.getElementById("languages-chart");
const langChart = new Chart(ctx, {
    type: "pie",
    data: {
        labels: [],
        datasets: [
            {
                data: [],
                backgroundColor: [],
            },
        ],
    },
    options: {
        plugins: {
            legend: {
                position: "left",
                labels: { color: "#c3d0d1", font: 16 },
            },
        },
    },
});

window.updatePieChart = function (labels, values) {
    let colors = [];
    labels.forEach((lang) => {
        colors.push(getColor(lang));
    });
    langChart.data.labels = labels;
    langChart.data.datasets[0].data = values;
    langChart.data.datasets[0].backgroundColor = colors;
    langChart.update();
};

window.getDateRelative = function (isoString) {
    const date = new Date(isoString);
    const now = new Date();
    const diff = now - date; // in ms

    if (isNaN(diff)) {
        return "N/A";
    }

    const seconds = Math.floor(diff / 1000);
    const minutes = Math.floor(seconds / 60);
    const hours = Math.floor(minutes / 60);
    const days = Math.floor(hours / 24);

    let relative;
    if (days > 0) relative = `${days} day(s) ago`;
    else if (hours > 0) relative = `${hours} hour(s) ago`;
    else if (minutes > 0) relative = `${minutes} minute(s) ago`;
    else relative = `${seconds} second(s) ago`;
    return relative;
};
