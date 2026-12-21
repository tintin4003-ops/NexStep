
function checkPassword(password)
{
    if (password.length < 8) {
        return "Password must be at least 8 characters.";
    }

    if (/[A-Z]/.test(password) == false) {
        return "Password must have at least one capital letter (A-Z).";
    }

    if (/[a-z]/.test(password) == false) {
        return "Password must have at least one small letter (a-z).";
    }

    if (/[0-9]/.test(password) == false) {
        return "Password must have at least one number (0-9).";
    }

    if (/[^A-Za-z0-9]/.test(password) == false) {
        return "Password must have at least one special character (@, #, $, ! etc).";
    }

    return "";
}




function validateResetPassword()
{
    var newPassword = document.getElementById("new").value;
    var confirmPassword = document.getElementById("new2").value;

    var errorBox = document.getElementById("error");
    errorBox.innerHTML = "";

    if (newPassword == "") {
        errorBox.innerHTML = "Please enter a new password.";
        return false;
    }

  
    var message = checkPassword(newPassword);
    if (message != "") {
        errorBox.innerHTML = message;
        return false;
    }

    if (newPassword != confirmPassword) {
        errorBox.innerHTML = "New Password and Confirm Password do not match.";
        return false;
    }

    
    return true;
}
