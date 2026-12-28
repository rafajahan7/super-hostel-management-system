function validateForm() {
    // Get the values from the form
    var name = document.getElementById("fullname").value;
    var email = document.getElementById("email").value;
    var phone = document.getElementById("phone").value;
    var password = document.getElementById("password").value;
    var confirmPassword = document.getElementById("confirmPassword").value;
    var terms = document.getElementById("terms").checked;

    // Get the place where we show the error message
    var errorBox = document.getElementById("error");
    errorBox.innerHTML = "";

    // Check each field one by one
    if (name == "") {
        errorBox.innerHTML = "Please enter your full name.";
        return false;
    }

    if (email == "") {
        errorBox.innerHTML = "Please enter your email.";
        return false;
    }

    if (email.indexOf("@") == -1 || email.indexOf(".") == -1) {
        errorBox.innerHTML = "Email is not valid (it needs @ and .).";
        return false;
    }

    if (phone == "") {
        errorBox.innerHTML = "Please enter your phone number.";
        return false;
    }

    if (isNaN(phone) || phone.length != 11) {
        errorBox.innerHTML = "Phone number must be 11 digits.";
        return false;
    }

    var male = document.getElementById("male").checked;
    var female = document.getElementById("female").checked;
    var other = document.getElementById("other").checked;
 
    if (male == false && female == false && other == false) {
        errorBox.innerHTML = "Please select your gender.";
        return false;
    }
 
    // Password rules: length, capital, small, number, special character
    if (password.length < 6) {
        errorBox.innerHTML = "Password must be at least 6 characters.";
        return false;
    }
 
    if (/[A-Z]/.test(password) == false) {
        errorBox.innerHTML = "Password must have at least one capital letter (A-Z).";
        return false;
    }
 
    if (/[a-z]/.test(password) == false) {
        errorBox.innerHTML = "Password must have at least one small letter (a-z).";
        return false;
    }
 
    if (/[0-9]/.test(password) == false) {
        errorBox.innerHTML = "Password must have at least one number (0-9).";
        return false;
    }
 
    if (/[^A-Za-z0-9]/.test(password) == false) {
        errorBox.innerHTML = "Password must have at least one special character (@, #, $, ! etc).";
        return false;
    }
 
    if (password != confirmPassword) {
        errorBox.innerHTML = "Password and Confirm Password do not match.";
        return false;
    }
 
    if (terms == false) {
        errorBox.innerHTML = "You must agree to the Terms and Conditions.";
        return false;
    }
 
   
    alert("Registration successful!");
    return true;
}