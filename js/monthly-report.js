function showReport() {
    var key = chosenKey();

    if (key == "") {
        document.getElementById("reportTitle").innerHTML = "Please enter a year between 2000 and 2100.";
        return;
    }

    var collected = 0;
    var fees = getFees(key);

    for (var i = 0; i < fees.length; i++) {
        collected = collected + fees[i];
    }

    var outstanding = monthlyFee * students.length - collected;

    var meals = 0;
    var other = 0;
    var services = getService(key);

    for (var j = 0; j < services.length; j++) {
        meals = meals + countMeals(services[j].meals) * mealRate;
        other = other + services[j].laundry * laundryRate + services[j].cleaning * cleaningRate + services[j].other;
    }

    var service = meals + other;
    var totalIncome = collected + service;

    document.getElementById("reportTitle").innerHTML = "Summary for " + key;

    document.getElementById("collected").innerHTML = "Tk " + collected;
    document.getElementById("outstanding").innerHTML = "Tk " + outstanding;
    document.getElementById("service").innerHTML = "Tk " + service;

    document.getElementById("rowFee").innerHTML = collected;
    document.getElementById("rowMeals").innerHTML = meals;
    document.getElementById("rowOther").innerHTML = other;
    document.getElementById("rowDue").innerHTML = outstanding;
    document.getElementById("rowTotal").innerHTML = totalIncome;
}

document.getElementById("generateBtn").onclick = showReport;

fillMonths();
showReport();
