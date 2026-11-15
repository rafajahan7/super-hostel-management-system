
function validateForm() {


    var name = document.getElementById("fullname").value.trim();
    var email = document.getElementById("email").value.trim();
    var phone = document.getElementById("phone").value.trim();
    var dob = document.getElementById("dob").value;
    var address = document.getElementById("address").value.trim();

    var errorBox = document.getElementById("error");

    errorBox.innerHTML = "";



    if (name == "") {
        errorBox.innerHTML = "Please enter your full name.";
        return false;
    }



    if (email == "") {
        errorBox.innerHTML = "Please enter your email.";
        return false;
    }

    if (email.indexOf("@") == -1 || email.indexOf(".") == -1) {
        errorBox.innerHTML = "Email is not valid.";
        return false;
    }


    var male = document.getElementById("male").checked;
    var female = document.getElementById("female").checked;
    var other = document.getElementById("other").checked;

    if (male == false && female == false && other == false) {
        errorBox.innerHTML = "Please select your gender.";
        return false;
    }

    if (dob == "") {
        errorBox.innerHTML = "Please enter your date of birth.";
        return false;
    }

    if (new Date(dob) >= new Date()) {
        errorBox.innerHTML = "Date of birth must be in the past.";
        return false;
    }


    if (phone == "") {
        errorBox.innerHTML = "Please enter your phone number.";
        return false;
    }



    if (address == "") {
        errorBox.innerHTML = "Please enter your address.";
        return false;
    }


    var gender = "";

    if (male == true) {
        gender = "Male";
    }
    else if (female == true) {
        gender = "Female";
    }
    else {
        gender = "Other";
    }


    document.getElementById("displayName").value = name;
    document.getElementById("displayEmail").value = email;
    document.getElementById("displayPhone").value = phone;
    document.getElementById("displayGender").value = gender;
    document.getElementById("displayDob").value = dob;
    document.getElementById("displayAddress").value = address;


    document.getElementById("userName").innerHTML = name;
    document.getElementById("userAvatar").innerHTML = name.charAt(0).toUpperCase();


    alert("Profile updated successfully!");

    return false;
}
