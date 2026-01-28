function showForm(formId) {
     document.querySelectorAll('.form-box').forEach(form => form.classList.remove('active'));
     document.getElementById(formId).classList.add('active');
}

// Password Modal Logic
const showPasswordModalBtn = document.getElementById('show-password-modal');
const passwordModal = document.getElementById('password-modal');
const closePasswordModalBtn = document.getElementById('close-password-modal');
const passwordForm = document.getElementById('password-form');
const passwordError = document.getElementById('passwordError');

showPasswordModalBtn.onclick = function() {
    passwordModal.style.display = 'block';
}

closePasswordModalBtn.onclick = function() {
    passwordModal.style.display = 'none';
    passwordError.textContent = '';
    passwordForm.reset();
}

window.onclick = function(event) {
    if (event.target === passwordModal) {
        passwordModal.style.display = 'none';
        passwordError.textContent = '';
        passwordForm.reset();
    }
}

passwordForm.addEventListener('submit', function(e) {
    e.preventDefault();
    const password = document.getElementById('password').value;
    const confirmPassword = document.getElementById('confirmPassword').value;
    // Validate passwords match
    if (password !== confirmPassword) {
        passwordError.textContent = 'Passwords do not match!';
        passwordError.style.color = 'red';
        return;
    }
    // Validate password strength (optional)
    if (password.length < 8) {
        passwordError.textContent = 'Password must be at least 8 characters long!';
        passwordError.style.color = 'red';
        return;
    }
    // If all validations pass
    passwordError.textContent = 'Password set successfully!';
    passwordError.style.color = 'green';
    setTimeout(() => {
        passwordModal.style.display = 'none';
        passwordError.textContent = '';
        passwordForm.reset();
        // Optionally, submit the registration form here
        // document.getElementById('registration-form').querySelector('form').submit();
    }, 1200);
});

