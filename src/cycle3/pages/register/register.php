<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Register</title>
  <link rel="stylesheet" href="../../shared/css/variables.css"/>
  <link rel="stylesheet" href="../../shared/css/reset.css"/>
  <link rel="stylesheet" href="../../shared/css/typography.css"/>
  <link rel="stylesheet" href="../../shared/css/utilities.css"/>
  <link rel="stylesheet" href="./register.css"/>
</head>
<body class="login-body">
  <main class="register-container" role="main" aria-labelledby="register-title">
    <div class="register-left">
      <div class="image-container">
        <img src="../../shared/assets/logo.webp" alt="Indigenous Art Atlas Logo" class="responsive-image">
      </div>
      <h1 id="register-title">Create Account</h1>
    </div>

    <div class="register-right">
      <h2 class="sr-only">Register form</h2>
      <p class="text-small">Fill in the details to register.</p>

      <form id="register-form" novalidate>
        <!-- Name Fields -->
        <div class="name-input">
          <div class="form-group">
            <label for="reg-firstname">First Name</label>
            <input type="text" id="reg-firstname" placeholder="Enter first name" required />
            <small id="err-reg-firstname" class="error-msg" aria-live="polite"></small>
          </div>

          <div class="form-group">
            <label for="reg-lastname">Last Name</label>
            <input type="text" id="reg-lastname" placeholder="Enter last name" required />
            <small id="err-reg-lastname" class="error-msg" aria-live="polite"></small>
          </div>
        </div>

        <!-- Biography -->
        <div id="bio-group" class="form-group bio-group">
            <label for="bio">Biography</label>
            <textarea id="bio" name="bio" maxlength="2000" placeholder="Tell us about yourself"></textarea>
            <small id="err-bio" class="error-msg" aria-live="polite"></small>
        </div>

        <!-- Email -->
        <div class="form-group">
          <label for="reg-email">Email</label>
          <input type="email" id="reg-email" placeholder="Enter your email" required />
          <small id="err-reg-email" class="error-msg" aria-live="polite"></small>
        </div>

        <!-- Password -->
        <div class="form-group password-wrapper">
        <label for="reg-password">Password</label>
        <div class="password-input">
            <input type="password" id="reg-password" placeholder="Choose a password" required />
            <button type="button" class="toggle-password" data-target="reg-password" aria-label="Toggle password visibility">
            <!-- Default eye icon (closed eye) -->
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon-eye">
                <path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                <circle cx="12" cy="12" r="3"/>
            </svg>
            </button>
        </div>
        <small id="err-reg-password" class="error-msg" aria-live="polite"></small>
        </div>

        <!-- Confirm Password -->
        <div class="form-group password-wrapper">
        <label for="reg-confirm">Confirm Password</label>
        <div class="password-input">
            <input type="password" id="reg-confirm" placeholder="Re-enter password" required />
            <button type="button" class="toggle-password" data-target="reg-confirm" aria-label="Toggle confirm password visibility">
            <!-- Default eye icon (closed eye) -->
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon-eye">
                <path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                <circle cx="12" cy="12" r="3"/>
            </svg>
            </button>
        </div>
        <small id="err-reg-confirm" class="error-msg" aria-live="polite"></small>
        </div>


        <!-- Artist Verification Request -->
        <div class="form-group artist-request">
          <label>
            <input type="checkbox" id="artist-request-checkbox" name="artist_request" value="1">
            I am applying to be an Artist
          </label>
        </div>

        <div id="artist-verification-section" style="display:none;">
          <div class="form-group">
            <label for="website">Website (Optional)</label>
            <input type="text" id="website" name="website" placeholder="http://example.com" />
          </div>
          <div class="form-group">
            <label for="instagram">Instagram (Optional)</label>
            <input type="text" id="instagram" name="instagram" placeholder="@username" />
          </div>
          <div class="form-group">
            <label for="twitter">Twitter (Optional)</label>
            <input type="text" id="twitter" name="twitter" placeholder="@username" />
          </div>
          <div class="form-group">
            <label for="country">Country</label>
            <input type="text" id="country" name="country" placeholder="Your country" />
          </div>
        </div>

        <!-- Terms -->
        <div class="form-group terms-group">
          <div>
            <input type="checkbox" id="reg-terms" required />
            <label for="reg-terms" class="terms-label">
              I agree to the <a href="../term-and-condition/term-and-condition.php" target="_blank">Terms and Conditions</a>
            </label>
          </div>
          <small class="error-msg">You must agree to the terms and conditions.</small>
        </div>

        <button type="submit" class="btn btn-primary register-btn">Register</button>
      </form>

      <div id="register-error" class="error-msg" aria-live="polite"></div>
      <div id="register-success" class="success-msg" aria-live="polite"></div>

      <p class="text-small" style="margin-top:16px;">
        Already have an account?
        <a href="../login/login.php">Login here</a>
      </p>
    </div>
  </main>

  <script type="module" src="./register.js"></script>
</body>
</html>

<!-- #-# START COMMENT BLOCK #-#
AI Tool used
dima0050's Link 3
Gave structure to build upon and translation of ideas into code
#-# END COMMENT BLOCK #-# -->