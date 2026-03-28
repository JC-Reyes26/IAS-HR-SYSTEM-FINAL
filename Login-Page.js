document.addEventListener('DOMContentLoaded', () => {
    const passwordField = document.querySelector('#password');
    const togglePassword = document.querySelector('#togglePassword');
    const loginForm = document.querySelector('#loginForm');
    const submitBtn = document.querySelector('.btn-login');
    const alertSpan = document.querySelector('#errorAlert span');

    // 1. EYE TOGGLE LOGIC (FIXED)
    if (togglePassword && passwordField) {
        togglePassword.addEventListener('click', function() {
            // I-check ang current type
            const type = passwordField.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordField.setAttribute('type', type);
            
            // Palitan ang Icon Class (FontAwesome)
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });
    }

    // 2. SIMPLE FORM VALIDATION
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            const username = document.querySelector('#username').value.trim();
            if (username === "" || passwordField.value === "") {
                e.preventDefault();
                alert("Please fill in both fields.");
            }
        });
    }

    // 3. LOCKOUT COUNTDOWN LOGIC
    if (alertSpan && alertSpan.innerText.includes("seconds")) {
        let match = alertSpan.innerText.match(/\d+/);
        if (match) {
            let seconds = parseInt(match[0]);
            
            // I-disable ang button para hindi na makapag-click habang locked
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.style.opacity = "0.5";
                submitBtn.style.cursor = "not-allowed";
            }

            const timer = setInterval(() => {
                seconds--;
                if (seconds <= 0) {
                    clearInterval(timer);
                    window.location.href = "Login-Page.php"; 
                }
                alertSpan.innerText = `Too many attempts. Try again after ${seconds} seconds.`;
            }, 1000);
        }
    }
});

setTimeout(() => {
    const successAlert = document.querySelector('.alert-success');
    if (successAlert) {
        successAlert.style.transition = "0.5s ease";
        successAlert.style.opacity = "0";
        setTimeout(() => successAlert.remove(), 500);
    }
}, 5000);