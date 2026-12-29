var monthlyFee = 12000;
var mealRate = 40;
var laundryRate = 40;
var cleaningRate = 50;

var daysInMonth = 30;
var mealsPerDay = 3;
var totalMeals = 90;

var monthNames = ["January", "February", "March", "April", "May", "June",
    "July", "August", "September", "October", "November", "December"];

var students = [
    { id: 1, name: "Rafa Jahan", room: "201" },
    { id: 2, name: "Oindrila Chakrabarty", room: "202" },
    { id: 3, name: "Nusrat Jahan", room: "205" },
    { id: 4, name: "Sanjida Akter", room: "209" }
];

var sampleFees = {
    "October 2026": [12000, 8000, 5000, 0],
    "September 2026": [12000, 12000, 12000, 0],
    "August 2026": [12000, 10000, 8000, 0]
};

var sampleService = {
    "October 2026": [
        { meals: 40, laundry: 4, cleaning: 2, other: 0 },
        { meals: 35, laundry: 3, cleaning: 2, other: 100 },
        { meals: 30, laundry: 5, cleaning: 1, other: 0 },
        { meals: 30, laundry: 5, cleaning: 1, other: 0 }
    ],
    "September 2026": [
        { meals: 40, laundry: 5, cleaning: 2, other: 0 },
        { meals: 40, laundry: 4, cleaning: 2, other: 40 },
        { meals: 35, laundry: 5, cleaning: 2, other: 0 },
        { meals: 35, laundry: 5, cleaning: 2, other: 0 }
    ],
    "August 2026": [
        { meals: 30, laundry: 5, cleaning: 1, other: 0 },
        { meals: 30, laundry: 5, cleaning: 1, other: 0 },
        { meals: 30, laundry: 5, cleaning: 1, other: 0 },
        { meals: 30, laundry: 5, cleaning: 1, other: 0 }
    ]
};

var accountantData = { fees: {}, service: {}, payments: [] };

function makeMeals(n) {
    var list = [];
    for (var i = 0; i < totalMeals; i++) {
        if (Math.floor((i + 1) * n / totalMeals) > Math.floor(i * n / totalMeals)) {
            list.push(true);
        }
        else {
            list.push(false);
        }
    }
    return list;
}

function countMeals(list) {
    var count = 0;
    for (var i = 0; i < list.length; i++) {
        if (list[i] == true) {
            count = count + 1;
        }
    }
    return count;
}

function fillMonths() {
    var select = document.getElementById("month");
    for (var i = 0; i < monthNames.length; i++) {
        var option = document.createElement("option");
        option.value = monthNames[i];
        option.innerHTML = monthNames[i];
        select.appendChild(option);
    }
    select.value = "October";
}

function fillStudents() {
    var select = document.getElementById("student");
    for (var i = 0; i < students.length; i++) {
        var option = document.createElement("option");
        option.value = students[i].id;
        option.innerHTML = students[i].name + " (Room " + students[i].room + ")";
        select.appendChild(option);
    }
}

function showMessage(box, text, type) {
    var base = "message";
    if (box.id == "result") {
        base = "result-box";
    }

    box.innerHTML = text;

    if (type == "error" || type == "success") {
        box.className = base + " " + type;
    }
    else {
        box.className = base;
    }
}

function chosenKey() {
    var month = document.getElementById("month").value;
    var year = Number(document.getElementById("year").value);

    if (year < 2000 || year > 2100 || year != Math.floor(year)) {
        return "";
    }

    return month + " " + year;
}

function getFees(key) {
    if (!accountantData.fees[key]) {
        if (sampleFees[key]) {
            accountantData.fees[key] = sampleFees[key].slice();
        }
        else {
            accountantData.fees[key] = [0, 0, 0, 0];
        }
    }
    return accountantData.fees[key];
}

function getService(key) {
    if (!accountantData.service[key]) {
        var list = [];
        for (var i = 0; i < students.length; i++) {
            var row = { meals: 0, laundry: 0, cleaning: 0, other: 0 };
            if (sampleService[key]) {
                row = sampleService[key][i];
            }
            list.push({
                meals: makeMeals(row.meals),
                laundry: row.laundry,
                cleaning: row.cleaning,
                other: row.other
            });
        }
        accountantData.service[key] = list;
    }
    return accountantData.service[key];
}
