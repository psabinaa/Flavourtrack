// Tab switching
document.querySelectorAll('.tab').forEach(tab => {
  tab.addEventListener('click', () => {
    document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
    document.querySelectorAll('.form').forEach(f => f.classList.remove('active'));

    tab.classList.add('active');
    document.getElementById(tab.dataset.tab + 'Form').classList.add('active');
  });
});

// Form validation
document.getElementById('loginForm').addEventListener('submit', function (e) {
  e.preventDefault();
  const email = document.getElementById('loginEmail').value;
  const password = document.getElementById('loginPassword').value;

  if (!email || !password) {
    alert('Please fill in all fields.');
    return;
  }

  alert('Login successful!');
});

document.getElementById('signupForm').addEventListener('submit', function (e) {
  e.preventDefault();
  const name = document.getElementById('signupName').value;
  const email = document.getElementById('signupEmail').value;
  const password = document.getElementById('signupPassword').value;

  if (!name || !email || !password) {
    alert('Please fill in all fields.');
    return;
  }

  alert('Signup successful!');
});

  // Forgot Password Flow
document.addEventListener("DOMContentLoaded", () => {
  const forgotForm = document.getElementById("forgotForm");
  const verificationSection = document.getElementById("verificationSection");
  const resetSection = document.getElementById("resetSection");

  if (forgotForm) {
    forgotForm.addEventListener("submit", (e) => {
      e.preventDefault();
      const email = document.getElementById("forgotEmail").value;
      if (!email) {
        alert("Please enter your email.");
        return;
      }

      // Mock sending verification code
      alert("Verification code sent to " + email);
      verificationSection.style.display = "block";
    });

    document.getElementById("verifyBtn").addEventListener("click", () => {
      const code = document.getElementById("verificationCode").value;
      if (code === "123456") { // mock code
        alert("Email verified successfully!");
        resetSection.style.display = "block";
      } else {
        alert("Invalid verification code.");
      }
    });

    document.getElementById("resetBtn").addEventListener("click", () => {
      const newPass = document.getElementById("newPassword").value;
      if (!newPass) {
        alert("Please enter a new password.");
        return;
      }
      alert("Password reset successful!");
      window.location.href = "loginresister.html";
    });
  }
});