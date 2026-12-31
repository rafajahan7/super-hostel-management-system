var form = document.getElementById("complaintForm");
var message = document.getElementById("complaintMessage");
var historyBody = document.getElementById("complaintHistory");

function showMessage(text, type) {
    message.textContent = text;
    message.className = "message " + type;
    message.hidden = false;
}

form.onsubmit = function () {
    var title = document.getElementById("complaint_title");
    var description = document.getElementById("complaint_description");

    if (title.value.trim() === "" || description.value.trim() === "") {
        showMessage("Please fill in all fields.", "error");
        return false;
    }

    var xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function () {
        if (this.readyState !== 4) return;
        try {
            var result = JSON.parse(this.responseText);
            if (!result.success) {
                showMessage(result.message, "error");
                return;
            }
            showMessage(result.message, "success");
            historyBody.textContent = "";
            result.data.forEach(function (c) {
                var row = historyBody.insertRow();
                [c.complaint_title, c.complaint_description, c.complaint_date, c.complaint_status].forEach(function (value) {
                    row.insertCell().textContent = value || "";
                });
            });
            title.value = "";
            description.value = "";
        } catch (error) {
            showMessage("Request failed. Please try again.", "error");
        }
    };
    xhttp.open("POST", "index.php?page=user-complaints&ajax=1", true);
    xhttp.send(new FormData(form));
    return false;
};