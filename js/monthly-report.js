// monthly-report.js - Monthly Financial Report (Accountant)
// The numbers below are sample data. A database will give the real numbers later.

let collected = 0;
let outstanding = 0;
let meals = 0;
let other = 0;

// Put the sample data of the chosen month into the variables
function loadData(month) {
    if (month === "October") {
        collected = 25000;
        outstanding = 23000;
        meals = 5400;
        other = 1080;
    } else if (month === "September") {
        collected = 36000;
        outstanding = 12000;
        meals = 6000;
        other = 1200;
    } else {
        collected = 30000;
        outstanding = 18000;
        meals = 4800;
        other = 1000;
    }
}

// Runs when the Generate Report button is clicked
function showReport() {
    let month = document.getElementById("month").value;
    loadData(month);

    let service = meals + other;
    let totalIncome = collected + service;
    console.log("Report for", month, "total income:", totalIncome);

    document.getElementById("reportTitle").innerHTML = "Summary for " + month + " 2026";

    document.getElementById("collected").innerHTML = "Tk " + collected;
    document.getElementById("outstanding").innerHTML = "Tk " + outstanding;
    document.getElementById("service").innerHTML = "Tk " + service;

    document.getElementById("rowFee").innerHTML = collected;
    document.getElementById("rowMeals").innerHTML = meals;
    document.getElementById("rowOther").innerHTML = other;
    document.getElementById("rowDue").innerHTML = outstanding;
    document.getElementById("rowTotal").innerHTML = totalIncome;
}

document.getElementById("generateBtn").addEventListener("click", showReport);

// Show the first month when the page opens
showReport();
