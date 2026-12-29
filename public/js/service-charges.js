var activeKey = "";

function current() {
    var index = Number(document.getElementById("student").value) - 1;
    return getService(activeKey)[index];
}

function buildMealTable() {
    var html = "";

    for (var day = 1; day <= daysInMonth; day++) {
        html += "<tr><td>Day " + day + "</td>";
        for (var k = 0; k < mealsPerDay; k++) {
            html += "<td><input type='checkbox' class='mealBox'></td>";
        }
        html += "</tr>";
    }

    document.getElementById("mealBody").innerHTML = html;
}

function updateMealCount() {
    var count = countMeals(current().meals);

    document.getElementById("meals").value = count;
    document.getElementById("mealCount").innerHTML =
        "Meals taken: " + count + " of " + totalMeals + " | Meals off: " + (totalMeals - count);
}

function loadForm() {
    var d = current();
    var boxes = document.getElementsByClassName("mealBox");

    for (var i = 0; i < boxes.length; i++) {
        boxes[i].checked = d.meals[i];
    }

    document.getElementById("laundry").value = d.laundry;
    document.getElementById("cleaning").value = d.cleaning;
    document.getElementById("other").value = d.other;

    showMessage(document.getElementById("result"), "", "");
    updateMealCount();
}

function saveForm() {
    var d = current();
    var boxes = document.getElementsByClassName("mealBox");

    for (var i = 0; i < boxes.length; i++) {
        d.meals[i] = boxes[i].checked;
    }

    var laundry = Number(document.getElementById("laundry").value);
    var cleaning = Number(document.getElementById("cleaning").value);
    var other = Number(document.getElementById("other").value);

    if (laundry < 0) {
        laundry = 0;
    }
    if (cleaning < 0) {
        cleaning = 0;
    }
    if (other < 0) {
        other = 0;
    }

    d.laundry = laundry;
    d.cleaning = cleaning;
    d.other = other;

    updateMealCount();
    showAll();
}

function showAll() {
    var html = "";
    var sumMeals = 0;
    var sumLaundry = 0;
    var sumCleaning = 0;
    var sumOther = 0;
    var list = getService(activeKey);

    for (var s = 0; s < list.length; s++) {
        var d = list[s];
        var mealCharge = countMeals(d.meals) * mealRate;
        var laundryCharge = d.laundry * laundryRate;
        var cleaningCharge = d.cleaning * cleaningRate;
        var total = mealCharge + laundryCharge + cleaningCharge + d.other;

        sumMeals = sumMeals + mealCharge;
        sumLaundry = sumLaundry + laundryCharge;
        sumCleaning = sumCleaning + cleaningCharge;
        sumOther = sumOther + d.other;

        html += "<tr><td>" + students[s].name + "</td><td>" + students[s].room + "</td><td>" + mealCharge +
            "</td><td>" + laundryCharge + "</td><td>" + cleaningCharge + "</td><td>" + d.other +
            "</td><td><b>" + total + "</b></td></tr>";
    }

    document.getElementById("allTitle").innerHTML = "Service Charges of All Students - " + activeKey;
    document.getElementById("allBody").innerHTML = html;
    document.getElementById("sumMeals").innerHTML = sumMeals;
    document.getElementById("sumLaundry").innerHTML = sumLaundry;
    document.getElementById("sumCleaning").innerHTML = sumCleaning;
    document.getElementById("sumOther").innerHTML = sumOther;
    document.getElementById("sumTotal").innerHTML = sumMeals + sumLaundry + sumCleaning + sumOther;
}

function calculate() {
    var index = Number(document.getElementById("student").value) - 1;
    var meals = countMeals(current().meals);
    var kg = Number(document.getElementById("laundry").value);
    var cleaning = Number(document.getElementById("cleaning").value);
    var other = Number(document.getElementById("other").value);
    var result = document.getElementById("result");

    if (kg < 0 || cleaning < 0 || other < 0) {
        showMessage(result, "Please do not enter negative numbers.", "error");
        return;
    }

    var mealCharge = meals * mealRate;
    var laundryCharge = kg * laundryRate;
    var cleaningCharge = cleaning * cleaningRate;
    var total = mealCharge + laundryCharge + cleaningCharge + other;

    var html = "<h3>Service charge for " + students[index].name + " - " + activeKey + "</h3>";
    html += "<div class='table-container'>";
    html += "<table>";
    html += "<tr><th>Service</th><th>Details</th><th>Amount (Tk)</th></tr>";
    html += "<tr><td>Food and Meals</td><td>" + meals + " meals x " + mealRate + "</td><td>" + mealCharge + "</td></tr>";
    html += "<tr><td>Laundry Service</td><td>" + kg + " kg x " + laundryRate + "</td><td>" + laundryCharge + "</td></tr>";
    html += "<tr><td>Room Cleaning</td><td>" + cleaning + " x " + cleaningRate + "</td><td>" + cleaningCharge + "</td></tr>";
    html += "<tr><td>Other</td><td>-</td><td>" + other + "</td></tr>";
    html += "<tr><td colspan='2'><b>Total service charge</b></td><td><b>" + total + "</b></td></tr>";
    html += "</table>";
    html += "</div>";

    result.className = "result-box";
    result.innerHTML = html;
}

function setAllMeals(value) {
    var boxes = document.getElementsByClassName("mealBox");

    for (var i = 0; i < boxes.length; i++) {
        boxes[i].checked = value;
    }

    saveForm();
}

function clearStudent() {
    var d = current();

    d.meals = makeMeals(0);
    d.laundry = 0;
    d.cleaning = 0;
    d.other = 0;

    loadForm();
    showAll();
}

function changeMonth() {
    var key = chosenKey();

    if (key == "") {
        showMessage(document.getElementById("result"), "Please enter a year between 2000 and 2100.", "error");
        return;
    }

    activeKey = key;
    loadForm();
    showAll();
}

document.getElementById("calcBtn").onclick = calculate;
document.getElementById("resetBtn").onclick = clearStudent;
document.getElementById("allOnBtn").onclick = function () {
    setAllMeals(true);
};
document.getElementById("allOffBtn").onclick = function () {
    setAllMeals(false);
};
document.getElementById("mealBody").onchange = saveForm;
document.getElementById("laundry").oninput = saveForm;
document.getElementById("cleaning").oninput = saveForm;
document.getElementById("other").oninput = saveForm;
document.getElementById("month").onchange = changeMonth;
document.getElementById("year").onchange = changeMonth;
document.getElementById("year").oninput = function () {
    if (chosenKey() != "") {
        changeMonth();
    }
};
document.getElementById("student").onchange = loadForm;

fillMonths();
fillStudents();
buildMealTable();
changeMonth();
