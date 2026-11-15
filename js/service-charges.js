// service-charges.js - Service Charge Calculation (Accountant)

// Rates (these values never change, so we use const)
const mealRate = 40;
const laundryRate = 40;
const cleaningRate = 50;

// Return the user name for a user number
function getName(id) {
    if (id === "1") {
        return "Rafa Jahan";
    } else if (id === "2") {
        return "Oindrila Chakrabarty";
    } else if (id === "3") {
        return "Nusrat Jahan";
    } else {
        return "Sanjida Akter";
    }
}

// Runs when the Calculate button is clicked
function calculate() {
    // 1. Read the values typed by the user
    let id = document.getElementById("student").value;
    let meals = Number(document.getElementById("meals").value);
    let kg = Number(document.getElementById("laundry").value);
    let cleaning = Number(document.getElementById("cleaning").value);
    let other = Number(document.getElementById("other").value);
    let result = document.getElementById("result");

    // 2. Check the input
    if (meals < 0 || kg < 0 || cleaning < 0 || other < 0) {
        result.innerHTML = "<p class='error'>Please do not enter negative numbers.</p>";
        return;
    }
    if (meals > 90) {
        result.innerHTML = "<p class='error'>A student cannot have more than 90 meals in a month.</p>";
        return;
    }

    // 3. Calculate each charge
    let mealCharge = meals * mealRate;
    let laundryCharge = kg * laundryRate;
    let cleaningCharge = cleaning * cleaningRate;
    let total = mealCharge + laundryCharge + cleaningCharge + other;
    console.log("Total service charge:", total);

    // 4. Show the result
    result.innerHTML = `
        <h3>Service charge for ${getName(id)}</h3>
        <div class="table-container">
            <table>
                <tr><th>Service</th><th>Details</th><th>Amount (Tk)</th></tr>
                <tr><td>Food and Meals</td><td>${meals} x ${mealRate}</td><td>${mealCharge}</td></tr>
                <tr><td>Laundry Service</td><td>${kg} kg x ${laundryRate}</td><td>${laundryCharge}</td></tr>
                <tr><td>Room Cleaning</td><td>${cleaning} x ${cleaningRate}</td><td>${cleaningCharge}</td></tr>
                <tr><td>Other</td><td>-</td><td>${other}</td></tr>
                <tr><td colspan="2"><b>Total service charge</b></td><td><b>${total}</b></td></tr>
            </table>
        </div>`;
}

document.getElementById("calcBtn").addEventListener("click", calculate);
