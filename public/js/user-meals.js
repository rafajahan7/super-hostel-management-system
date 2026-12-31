var body = document.getElementById("mealMenuBody");
var message = document.getElementById("mealMessage");

var xhttp = new XMLHttpRequest();
xhttp.onreadystatechange = function () {
    if (this.readyState !== 4) return;
    try {
        var menus = JSON.parse(this.responseText).data;
        body.textContent = "";
        menus.forEach(function (menu) {
            var row = body.insertRow();
            ["day", "breakfast", "lunch", "dinner"].forEach(function (field) {
                row.insertCell().textContent = menu[field] || "";
            });
        });
    } catch (error) {
        message.textContent = "Could not load meal menus. Please reload the page.";
    }
};
xhttp.open("GET", "index.php?page=meals&ajax=1", true);
xhttp.send();