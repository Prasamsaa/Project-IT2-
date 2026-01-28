function validateRegisterForm() {
    const password = document.getElementById("password").value;
    const confirmPassword = document.getElementById("confirm_password").value;
    const errorText = document.getElementById("passError");

    if (password !== confirmPassword) {
        errorText.style.display = "block";
        errorText.innerText = "Passwords do not match!";
        return false; 
    } else {
        errorText.style.display = "none";
        return true; 
    }
}