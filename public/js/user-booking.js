var form = document.getElementById("bookingForm");
var message = document.getElementById("bookingMessage");

function showError(text) {
    message.className = "field-error";
    message.textContent = text;
}

form.onsubmit = function () {
    var fields = ["room_number", "service_type", "service_date", "service_time"];
    for (var i = 0; i < fields.length; i++) {
        if (document.getElementById(fields[i]).value.trim() === "") {
            showError("Please fill in all required fields.");
            return false;
        }
    }

    var xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function () {
        if (this.readyState === 4) {
            try {
                var result = JSON.parse(this.responseText);
                if (result.success) {
                    window.location.reload();
                } else {
                    showError(result.message);
                }
            } catch (error) {
                showError("Something went wrong. Please try again.");
            }
        }
    };
    xhttp.open("POST", "index.php?page=booking&ajax=1", true);
    xhttp.send(new FormData(form));
    return false;
};