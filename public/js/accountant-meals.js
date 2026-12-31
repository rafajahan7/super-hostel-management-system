var buttons = document.querySelectorAll("[data-meals]");

for (var i = 0; i < buttons.length; i++) {
    buttons[i].onclick = function () {
        var boxes = document.getElementsByClassName("mealBox");
        for (var j = 0; j < boxes.length; j++) {
            boxes[j].checked = this.getAttribute("data-meals") == "1";
        }
    };
}
