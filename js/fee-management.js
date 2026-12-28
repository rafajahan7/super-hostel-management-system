function updateMonthTable() {
    var year = Number(document.getElementById("year").value);
    var html = "";

    for (var m = 0; m < monthNames.length; m++) {
        var list = getFees(monthNames[m] + " " + year);
        var paid = 0;

        for (var i = 0; i < list.length; i++) {
            paid = paid + list[i];
        }

        var total = monthlyFee * students.length;
        html += "<tr><td>" + monthNames[m] + " " + year + "</td><td>" + total +
            "</td><td>" + paid + "</td><td>" + (total - paid) + "</td></tr>";
    }

    document.getElementById("monthTitle").innerHTML = "Month-wise Fee Summary - " + year;
    document.getElementById("monthBody").innerHTML = html;
}

function showHistory() {
    var list = accountantData.payments;
    var html = "";

    for (var i = 0; i < list.length; i++) {
        html += "<tr><td>" + list[i].date + "</td><td>" + list[i].month + "</td><td>" + list[i].name +
            "</td><td>" + list[i].amount + "</td><td>" + list[i].method + "</td></tr>";
    }

    document.getElementById("historyBody").innerHTML = html;

    if (list.length == 0) {
        document.getElementById("emptyNote").innerHTML = "No payments recorded yet.";
    }
    else {
        document.getElementById("emptyNote").innerHTML = "";
    }
}

function showMonth() {
    var key = chosenKey();
    var message = document.getElementById("message");

    if (key == "") {
        showMessage(message, "Please enter a year between 2000 and 2100.", "error");
        return;
    }

    var list = getFees(key);
    var html = "";
    var sumTotal = 0;
    var sumPaid = 0;
    var sumDue = 0;

    for (var i = 0; i < students.length; i++) {
        var paid = list[i];
        var due = monthlyFee - paid;

        sumTotal = sumTotal + monthlyFee;
        sumPaid = sumPaid + paid;
        sumDue = sumDue + due;

        html += "<tr><td>" + students[i].id + "</td><td>" + students[i].name + "</td><td>" + students[i].room +
            "</td><td>" + monthlyFee + "</td><td>" + paid + "</td><td>" + due + "</td></tr>";
    }

    document.getElementById("balanceBody").innerHTML = html;
    document.getElementById("sumTotal").innerHTML = sumTotal;
    document.getElementById("sumPaid").innerHTML = sumPaid;
    document.getElementById("sumDue").innerHTML = sumDue;
    document.getElementById("balanceTitle").innerHTML = "Student Balances - " + key;

    showMessage(message, "", "");
    updateMonthTable();
    showHistory();
}

function savePayment() {
    var key = chosenKey();
    var index = Number(document.getElementById("student").value) - 1;
    var amount = Number(document.getElementById("amount").value);
    var payDate = document.getElementById("paydate").value;
    var method = document.getElementById("method").value;
    var message = document.getElementById("message");

    if (key == "") {
        showMessage(message, "Please enter a year between 2000 and 2100.", "error");
        return;
    }

    if (amount <= 0) {
        showMessage(message, "Please enter an amount greater than 0.", "error");
        return;
    }

    if (payDate == "") {
        showMessage(message, "Please choose the payment date.", "error");
        return;
    }

    var list = getFees(key);
    var name = students[index].name;
    var paid = list[index];
    var due = monthlyFee - paid;

    if (due == 0) {
        showMessage(message, name + " has already paid the full fee for " + key + ".", "error");
        return;
    }

    if (amount > due) {
        showMessage(message, "Amount is more than the outstanding balance of Tk " + due + " for " + name + " in " + key + ".", "error");
        return;
    }

    paid = paid + amount;
    due = monthlyFee - paid;
    list[index] = paid;

    accountantData.payments.push({
        date: payDate,
        month: key,
        name: name,
        amount: amount,
        method: method
    });

    showMonth();
    showMessage(message, "Payment of Tk " + amount + " saved for " + name + " (" + key + "). Outstanding balance: Tk " + due + ".", "success");
    document.getElementById("amount").value = "";
}

document.getElementById("saveBtn").onclick = savePayment;
document.getElementById("month").onchange = showMonth;
document.getElementById("year").onchange = showMonth;
document.getElementById("year").oninput = function () {
    if (chosenKey() != "") {
        showMonth();
    }
};

fillMonths();
fillStudents();
showMonth();
