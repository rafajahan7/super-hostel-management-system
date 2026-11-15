// fee-management.js - Hostel Fee Management (Accountant)

// Add up all students and show the totals in the footer row
function updateSummary() {
    let sumTotal = 0;
    let sumPaid = 0;
    let sumDue = 0;

    for (let i = 1; i <= 4; i++) {
        sumTotal = sumTotal + Number(document.getElementById("total" + i).innerHTML);
        sumPaid = sumPaid + Number(document.getElementById("paid" + i).innerHTML);
        sumDue = sumDue + Number(document.getElementById("due" + i).innerHTML);
    }

    document.getElementById("sumTotal").innerHTML = sumTotal;
    document.getElementById("sumPaid").innerHTML = sumPaid;
    document.getElementById("sumDue").innerHTML = sumDue;
}

// Runs when the Save Payment button is clicked
function savePayment() {
    // 1. Read the values typed by the user
    let id = document.getElementById("student").value;
    let amount = Number(document.getElementById("amount").value);
    let payDate = document.getElementById("paydate").value;
    let method = document.getElementById("method").value;
    let message = document.getElementById("message");

    // 2. Check the input
    if (amount <= 0) {
        message.innerHTML = "<span class='error'>Please enter an amount greater than 0.</span>";
        return;
    }
    if (payDate === "") {
        message.innerHTML = "<span class='error'>Please choose the payment date.</span>";
        return;
    }

    // 3. Read this student's row from the table
    let name = document.getElementById("name" + id).innerHTML;
    let total = Number(document.getElementById("total" + id).innerHTML);
    let paid = Number(document.getElementById("paid" + id).innerHTML);
    let due = total - paid;

    if (due === 0) {
        message.innerHTML = "<span class='error'>" + name + " has already paid the full fee.</span>";
        return;
    }
    if (amount > due) {
        message.innerHTML = "<span class='error'>Amount is more than the outstanding balance of Tk " + due + " for " + name + ".</span>";
        return;
    }

    // 4. Update the balance
    paid = paid + amount;
    due = total - paid;
    document.getElementById("paid" + id).innerHTML = paid;
    document.getElementById("due" + id).innerHTML = due;

    // 5. Add one row to the payment history
    let historyBody = document.getElementById("historyBody");
    historyBody.innerHTML = historyBody.innerHTML +
        "<tr><td>" + payDate + "</td><td>" + name + "</td><td>" + amount + "</td><td>" + method + "</td></tr>";
    document.getElementById("emptyNote").innerHTML = "";

    // 6. Update the totals and show a message
    updateSummary();
    console.log("Payment saved:", name, amount);
    message.innerHTML = `<span class='success'>Payment of Tk ${amount} saved for ${name}. Outstanding balance: Tk ${due}.</span>`;
    document.getElementById("amount").value = "";
}

document.getElementById("saveBtn").addEventListener("click", savePayment);
