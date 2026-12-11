<?php
session_start();
include dirname(__DIR__, 2) . '/backend/config/database.php';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Digital Library System</title>
    <link rel="stylesheet" href="assets/css/style.css">

    <script>
        function togglepassword(id, eyeIcon){
            const passwordInput = document.getElementById(id);
            const isVisible = passwordInput.type === "password";
            passwordInput.type = isVisible ? "text" : "password";
            eyeIcon.setAttribute("aria-pressed", String(isVisible));
            eyeIcon.setAttribute("aria-label", isVisible ? "Hide password" : "Show password");
            eyeIcon.innerHTML = isVisible
                ? `<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M3 3l18 18M10.6 10.7a2 2 0 002.7 2.7"/><path d="M9.9 5.2A10.8 10.8 0 0112 5c5.2 0 8.7 4.5 9.5 6-.4.8-1.5 2.3-3.2 3.7M6.2 6.2C3.9 7.7 2.7 9.7 2.5 11c.8 1.5 4.3 6 9.5 6 1 0 1.9-.2 2.7-.5"/></svg>`
                : `<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M2.5 12S6 5.5 12 5.5 21.5 12 21.5 12 18 18.5 12 18.5 2.5 12 2.5 12Z"/><circle cx="12" cy="12" r="2.5"/></svg>`;
        }

        function showForm(formType){
            document.getElementById("login-form").style.display = (formType === "login") ? "block" : "none";
            document.getElementById("signup-form").style.display = (formType === "signup") ? "block" : "none";
        }
    </script>
</head>

<body>
<div class="container">
    <div class="form-container">

        <!-- Consistent product branding for both login and sign-up views. -->
        <div class="brand-lockup" aria-label="Digital Library System">
            <span class="brand-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 7.2C9.7 5.5 6.4 5.2 3 6.4v12c3.5-1.2 6.8-.9 9 1 2.2-1.9 5.5-2.2 9-1v-12c-3.4-1.2-6.7-.9-9 0Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
                    <path d="M12 7.2v12.1M6.2 9.2c1.5-.3 2.8-.1 4 .5M17.8 9.2c-1.5-.3-2.8-.1-4 .5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                </svg>
            </span>
            <span>Digital Library System</span>
        </div>

        <!-- BLOBS -->
        <div class="form-blob">
            <img src="assets/images/blob.svg" class="blob-image blob-image--1" alt="">
            <img src="assets/images/blob.svg" class="blob-image blob-image--2" alt="">
            <img src="assets/images/blob.svg" class="blob-image blob-image--3" alt="">
        </div>

        <!-- LOGIN FORM -->
<div id="login-form">
    <div class="form-header">
        <p>Please enter your details</p>
        <h1>Welcome Back</h1>
    </div>
    <!-- error box -->
    <?php if(isset($_SESSION['error'])): ?>
        <div class="error-box">
            <?php 
            echo $_SESSION['error'];
            unset($_SESSION['error']);
            ?>
        </div>
        <?php endif; ?>

      <form id="loginForm" class="form-box" action="register.php" method="POST" autocomplete="off">
        <input type="hidden" name="signIn" value="1">
             <div class="input-group">
            <input type="email" id="email" name="email" class="input-field" placeholder=" " required autocomplete="off">
            <label class="floating-label">Email Address</label>
        </div>

        <div class="input-group">
            <input type="password" id="password" name="password" class="input-field" placeholder=" " required autocomplete="new-password">
            <label class="floating-label">Password</label>

            <button type="button" class="eye-icon" aria-label="Show password" aria-pressed="false" aria-controls="password" onclick="togglepassword('password', this)"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M2.5 12S6 5.5 12 5.5 21.5 12 21.5 12 18 18.5 12 18.5 2.5 12 2.5 12Z"/><circle cx="12" cy="12" r="2.5"/></svg></button>
        </div>

        <div class="input-group checkbox-group">
            <div class="remember-me">
                <input type="checkbox" id="remember">
                <label for="remember">Remember me</label>
            </div>
            <a href="#" class="form-link">Forgot password?</a>
        </div>

        <button type="submit" class="form-btn form-btn--submit" name="signIn">
            Sign In
        </button>

        <div class="form-divider"><span>or continue with</span></div>
        <div class="form-socials" aria-label="Other sign-in options">
            <button type="button" class="social-btn" aria-label="Google sign in">
                <img src="assets/images/google.svg" alt="">
                <span>Google</span>
            </button>
            <button type="button" class="social-btn" aria-label="Facebook sign in">
                <img src="assets/images/facebook.svg" alt="">
                <span>Facebook</span>
            </button>
        </div>

        <div class="form-bottom">
            <p>
                No account?
                <a href="#" class="form-link" onclick="showForm('signup')">Sign Up</a>
            </p>
        </div>
    </form>
</div>

        <!-- SIGNUP FORM -->
        <div id="signup-form" style="display:none;">
            <div class="form-header">

                <p>Create your account to get started</p>
                <h1>Create Account</h1>

                  <?php if(isset($_SESSION['signup_error'])): ?>
                    <div class="error-box">
                        <?php
                        echo $_SESSION['signup_error'];
                        unset($_SESSION['signup_error']);
                        ?>
                    </div>
                    <?php endif; ?>

                <?php if(isset($_SESSION['signup_success'])): ?>
                    <div class="success-box">
                        <?php
                        echo $_SESSION['signup_success'];
                        unset($_SESSION['signup_success']);
                        ?>
                    </div>
                <?php endif; ?>
            </div>

           <form id="signupForm" class="form-box signup-form" action="register.php" method="POST" autocomplete="off">
                <input type="hidden" name="role" value="student">

                <div class="input-group">
                    <input type="text" name="fname" class="input-field" placeholder=" " required>
                    <label class="floating-label">First Name</label>
                </div>

                <div class="input-group">
                    <input type="text" name="mname" class="input-field" placeholder=" ">
                    <label class="floating-label">Middle Name <span>(Optional)</span></label>
                </div>

                <div class="input-group">
                    <input type="text" name="lname" class="input-field" placeholder=" " required>
                    <label class="floating-label">Last Name</label>
                </div>

                <div class="input-group">
                    <input type="email" name="email" class="input-field" placeholder=" " required autocomplete="off">
                    <label class="floating-label">Email Address</label>
                </div>
                <div class="input-group">
                    <input type="password" id="signup-password" name="password" class="input-field" placeholder=" " required minlength="8" pattern="(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9\W]).{8,}" autocomplete="new-password" aria-describedby="password-requirements">
                    <label class="floating-label">Password</label>

                    <button type="button" class="eye-icon" aria-label="Show password" aria-pressed="false" aria-controls="signup-password" onclick="togglepassword('signup-password', this)"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M2.5 12S6 5.5 12 5.5 21.5 12 21.5 12 18 18.5 12 18.5 2.5 12 2.5 12Z"/><circle cx="12" cy="12" r="2.5"/></svg></button>
                </div>

                <ul class="password-requirements" id="password-requirements" aria-label="Password requirements">
                    <li data-requirement="length"><span aria-hidden="true">○</span> At least 8 characters</li>
                    <li data-requirement="upper"><span aria-hidden="true">○</span> One uppercase letter</li>
                    <li data-requirement="lower"><span aria-hidden="true">○</span> One lowercase letter</li>
                    <li data-requirement="number-special"><span aria-hidden="true">○</span> One number or special character</li>
                </ul>

                <div class="input-group">
                    <input type="password" id="confirm-password" class="input-field" placeholder=" " required autocomplete="new-password" aria-describedby="password-match">
                    <label class="floating-label">Confirm Password</label>
                    <button type="button" class="eye-icon" aria-label="Show confirm password" aria-pressed="false" aria-controls="confirm-password" onclick="togglepassword('confirm-password', this)"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M2.5 12S6 5.5 12 5.5 21.5 12 21.5 12 18 18.5 12 18.5 2.5 12 2.5 12Z"/><circle cx="12" cy="12" r="2.5"/></svg></button>
                </div>
                <p id="password-match" class="password-match" aria-live="polite"></p>

                <button type="submit" class="form-btn form-btn--submit" name="signUp">
                    Create Account
                </button>

                <div class="form-divider"><span>Already have an account?</span></div>

                <div class="form-bottom">
                    <a href="#" class="form-link" onclick="showForm('login'); return false;">Sign In</a>
                </div>

            </form>
        </div>

    </div>
</div>
</body>
<!--sign up form errorbox logic-->
<?php if(isset($_SESSION['form']) && $_SESSION['form'] === 'signup'): ?>
    <script>
        window.onload = function(){
            showForm('signup');
        }
    </script>
    <?php unset($_SESSION['form']); ?>
<?php endif; ?>

<!-- Success box-->
 <?php if(isset($_SESSION['signup_success'])): ?>
    <script>
        window.onload = function(){
            showForm('signup');
        }
    </script>
    <?php endif; ?>

    <script>
        (() => {
            const password = document.getElementById('signup-password');
            const confirmPassword = document.getElementById('confirm-password');
            const matchMessage = document.getElementById('password-match');
            const requirementChecks = {
                length: value => value.length >= 8,
                upper: value => /[A-Z]/.test(value),
                lower: value => /[a-z]/.test(value),
                'number-special': value => /[0-9]|[^A-Za-z0-9]/.test(value)
            };

            function updatePasswordFeedback() {
                const value = password.value;
                Object.entries(requirementChecks).forEach(([name, check]) => {
                    const item = document.querySelector(`[data-requirement="${name}"]`);
                    const passed = check(value);
                    item.classList.toggle('is-met', passed);
                    item.querySelector('span').textContent = passed ? '✓' : '○';
                });

                if (!confirmPassword.value) {
                    matchMessage.textContent = '';
                    matchMessage.className = 'password-match';
                    confirmPassword.setCustomValidity('');
                } else if (password.value === confirmPassword.value) {
                    matchMessage.textContent = 'Passwords match';
                    matchMessage.className = 'password-match is-match';
                    confirmPassword.setCustomValidity('');
                } else {
                    matchMessage.textContent = 'Passwords do not match';
                    matchMessage.className = 'password-match is-mismatch';
                    confirmPassword.setCustomValidity('Passwords do not match');
                }
            }

            password.addEventListener('input', updatePasswordFeedback);
            confirmPassword.addEventListener('input', updatePasswordFeedback);
        })();
    </script>
</html>
