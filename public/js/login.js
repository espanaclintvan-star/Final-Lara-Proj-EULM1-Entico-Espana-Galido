
document.addEventListener("DOMContentLoaded", function () {

    // Get the form elements
    const loginForm = document.getElementById("loginForm");
    const email = document.getElementById("email");
    const password = document.getElementById("password");

    const emailError = document.getElementById("emailError");
    const passwordError = document.getElementById("passwordError");

    const loginMessage = document.getElementById("loginMessage");
    const togglePassword = document.getElementById("togglePassword");

    // Show and Hide Password
    togglePassword.addEventListener("click", function () {

        if (password.type === "password") {
            password.type = "text";
            togglePassword.textContent = "Hide";
        } else {
            password.type = "password";
            togglePassword.textContent = "Show";
        }

    });

    // Login Form Validation
    loginForm.addEventListener("submit", function (event) {

        event.preventDefault();

        // Clear previous messages
        emailError.textContent = "";
        passwordError.textContent = "";
        loginMessage.textContent = "";

        let isValid = true;

        const emailValue = email.value.trim();
        const passwordValue = password.value.trim();

        // Check email
        if (emailValue === "") {
            emailError.textContent = "Please enter your email address.";
            isValid = false;
        } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailValue)) {
            emailError.textContent = "Please enter a valid email address.";
            isValid = false;
        }

        // Check password
        if (passwordValue === "") {
            passwordError.textContent = "Please enter your password.";
            isValid = false;
        } else if (passwordValue.length < 6) {
            passwordError.textContent = "Password must be at least 6 characters.";
            isValid = false;
        }

        // Display result
        if (isValid) {
            loginMessage.textContent =
                "Your form is valid! This is a design demo only. No actual login was performed.";
        }

    });

});
