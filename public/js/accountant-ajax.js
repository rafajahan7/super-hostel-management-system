function showMessage(text, type) {
    var box = document.getElementById("formMessage");
    box.textContent = text;
    box.className = "message " + type;
}

function showErrors(form, errors) {
    var spans = form.querySelectorAll("[id^=err-]");

    for (var i = 0; i < spans.length; i++) {
        spans[i].textContent = errors[spans[i].id.substring(4)] || "";
    }
}

function fillTable(id, data, keys) {
    var table = document.getElementById(id);

    while (table.rows.length > 1) {
        table.deleteRow(1);
    }

    for (var i = 0; i < data.length; i++) {
        var row = table.insertRow();
        for (var j = 0; j < keys.length; j++) {
            row.insertCell().textContent = keys[j] == "fee" ? 12000 : data[i][keys[j]];
        }
    }
}

function sendForm(form, action, done) {
    var data = new FormData(form);
    data.append(action, "1");
    data.append("ajax", "1");

    var button = form.querySelector("[type=submit]");
    button.disabled = true;

    var xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function () {
        if (this.readyState != 4) {
            return;
        }
        button.disabled = false;

        if (this.status == 0) {
            showMessage("Could not reach the server.", "error");
            return;
        }

        try {
            var reply = JSON.parse(this.responseText);
        } catch (e) {
            showMessage("Something went wrong. Please try again.", "error");
            return;
        }

        var saved = this.status == 200 && reply.success;
        showErrors(form, reply.errors || {});
        showMessage(reply.message, saved ? "success" : "error");
        if (saved) {
            done(reply);
        }
    };
    xhttp.open("POST", form.getAttribute("action"), true);
    xhttp.send(data);
}

var paymentForm = document.getElementById("paymentForm");
if (paymentForm) {
    paymentForm.onsubmit = function () {
        var amount = Number(paymentForm.amount.value);

        if (!Number.isInteger(amount) || amount < 1 || amount > 12000) {
            showErrors(paymentForm, { amount: "Enter a whole amount from 1 to 12000." });
        } else if (paymentForm.pay_date.value == "") {
            showErrors(paymentForm, { pay_date: "Please enter a valid payment date." });
        } else {
            sendForm(paymentForm, "add_payment", function (reply) {
                fillTable("balanceTable", reply.rows, ["name", "fee", "paid", "due"]);
                fillTable("historyTable", reply.payments, ["pay_date", "full_name", "amount", "method"]);
                paymentForm.amount.value = "";
            });
        }
        return false;
    };
}

var chargeForm = document.getElementById("chargeForm");
if (chargeForm) {
    chargeForm.onsubmit = function () {
        var fields = ["laundry", "cleaning", "other"];

        for (var i = 0; i < fields.length; i++) {
            var value = chargeForm[fields[i]].value;
            if (value == "" || !Number.isInteger(Number(value)) || Number(value) < 0) {
                var errors = {};
                errors[fields[i]] = "Enter a whole number, 0 or more.";
                showErrors(chargeForm, errors);
                return false;
            }
        }

        sendForm(chargeForm, "save_charge", function (reply) {
            fillTable("chargeTable", reply.rows, ["name", "meals", "laundry", "cleaning", "other", "service"]);
        });
        return false;
    };
}
