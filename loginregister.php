

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login & Signup</title>
  <link rel="stylesheet" href="style1.css"/>
</head>
<body>
  <style>
  *{
  box-sizing: border-box;
}

body {
  margin: 0;
  font-family: 'Segoe UI', sans-serif;
  background: linear-gradient(to right, #6a7f88ff, #733b3bff);
  display: flex;
  justify-content: center;
  align-items: center;
  height: 100vh;
}
h1{
  text-align: center;
}

.auth-wrapper {
  width: 200%;
  max-width: 400px;
  background: white;
  border-radius: 20px;
  box-shadow: 10 10px 30px rgba(0, 0, 0, 0.1);
  overflow: hidden;
}

.auth-box {
  padding: 30px;
}

.tabs {
  display: flex;
  justify-content: space-around;
  margin-bottom: 20px;
}
.tabs button {
  flex: 1;
  padding: 10px;
  border: none;
  background: #ddd;
  cursor: pointer;
}

.tabs button.active {
  background: #000;
  color: rgb(236, 226, 226);
}
.tab {
  flex: 1;
  padding: 10px;
  background: none;
  border: none;
  font-size: 16px;
  cursor: pointer;
  border-bottom: 2px solid transparent;
  transition: all 0.3s ease;
}

.tab.active {
  border-bottom: 2px solid #4facfe;
  font-weight: bold;
}

.form {
  display: none;
  flex-direction: column;
}

.form.active {
  display: flex;
}
.form.active button {
  padding: 10px;
  background: #4facfe;
  color: white;
  border: none;
  border-radius: 4px;
  cursor: pointer;
}

form h2 {
  margin-bottom: 10px;
  font-size: 20px;
  color: #333;
}

form input {
  margin-bottom: 20px;
  padding: 10px;
  border: 1px solid #ddd;
  border-radius: 5px;
}

form label {
  font-size: 14px;
  margin-bottom: 10px;
}

form button {
  padding: 10px;
  background: #4facfe;
  color: white;
  border: none;
  border-radius: 4px;
  cursor: pointer;
}

form a {
  font-size: 14px;
  color: #457299;
  text-align: right;
  margin-top: 10px;
  text-decoration: none;
}

.divider {
  text-align: center;
  margin: 15px 0;
  color: #aaa;
}

.btns{
    font-size:1.1rem;
    padding:8px 0;
    border-radius:5px;
    outline:none;
    border:none;
    width:100%;
    background:rgba(92, 92, 106, 1);
    color:white;
    cursor:pointer;
    transition:0.9s;
}
.btn:hover{
    background:#07001f;
}
/* Responsive */
@media (max-width: 480px) {
  .auth-box {
    padding: 20px;
  }

  form h2 {
    font-size: 18px;
  }

  .tab {
    font-size: 14px;
  }
}
</style>

  <div class="auth-wrapper">
    <div class="auth-box">
      <div class="tabs">
        <button class="tab active" data-tab="login">Login</button>
        <button class="tab" data-tab="signup">Signup</button>
      </div>

      <div class="form-container">
        <h2>FlavourTrack</h2>
<!-- Login Form -->
<form id="loginForm" class="form active">
  <input type="text" name="username" id="loginUsername" placeholder="Username" required />
  <input type="password" name="password" id="loginPassword" placeholder="Password" required />
  <label><input type="checkbox" name="remember" /> Remember me</label>
  <input type="submit" class="btns" value="Sign Up" name="signUp">
  <a href="forget.html">Forgot Password?</a>
</form>

<!-- Register Form -->
<form id="signupForm" class="form" >
  <h2>Create a new account</h2>
  <input type="text" name="username" id="signupName" placeholder="Enter a Username" required>
  <span id="err_username"></span>
  <input type="text" name="username" id="signupName" placeholder="Enter a Username" required>
  <input type="email" name="email" placeholder="Enter Email" required>
  <input type="password" name="password" id="signupPassword" placeholder="Enter a Password" required>
   <input type="password" name="password" id="ConfirmPassword" placeholder="Confirm YourmPassword" required />
<input type="submit" class="btns" value="Sign In" name="signIn">
      </form>
      </div>
    </div>
  </div>

  <script>
  // Wait until the DOM is fully loaded
document.addEventListener("DOMContentLoaded", function() {
  // Select all tab buttons
  document.querySelectorAll(".tab").forEach(tab => {
    tab.addEventListener("click", function() {
      
      // Hide all forms
      document.querySelectorAll(".form").forEach(form => {
        form.classList.remove("active");
      });

      // Show the form that matches the clicked tab
      const targetForm = document.querySelector(`#${this.dataset.tab}Form`);
      if (targetForm) {
        targetForm.classList.add("active");
      }

      // Remove 'active' class from all tabs
      document.querySelectorAll(".tab").forEach(t => {
        t.classList.remove("active");
      });

      // Add 'active' class to the clicked tab
      this.classList.add("active");
    });
  });
});
  </script>

  <script src="script1.js"></script>
</body>
</html>