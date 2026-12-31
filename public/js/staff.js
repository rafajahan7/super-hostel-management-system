
function save(action, id, value) {
    var xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {
            var data = JSON.parse(this.responseText);
            document.getElementById("msg").textContent = data.message;
            if (data.success && action != "note") {
                location.reload();
            }
        }
    };
    xhttp.open("POST", "index.php?page=staff_update", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("action=" + action + "&id=" + id + "&value=" + encodeURIComponent(value));
}

function saveComplaint(action, id) {
    save(action, id, document.getElementById("note" + id).value);
}