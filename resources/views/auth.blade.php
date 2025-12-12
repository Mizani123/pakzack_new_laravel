<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Auth Page</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome (ikon sosial) -->
  <script src="https://kit.fontawesome.com/yourcode.js" crossorigin="anonymous"></script>

  <style>
  body {
    background: linear-gradient(120deg, #81c784, #e8f5e9);
    min-height: 100vh;
  }
</style>

</head>
<body class="bg-light">

  <div class="container-sm py-5">
    <div class="row justify-content-center">
      <div class="col-md-6">
        
        <div class="card shadow-lg">
          <div class="card-body p-4">

            <!-- Tabs -->
            <ul class="nav nav-tabs nav-justified mb-4" id="authTabs" role="tablist">
              <li class="nav-item" role="presentation">
                <button class="nav-link active" id="login-tab" data-bs-toggle="tab" data-bs-target="#login" type="button" role="tab">Login</button>
              </li>
              <li class="nav-item" role="presentation">
                <button class="nav-link" id="signup-tab" data-bs-toggle="tab" data-bs-target="#signup" type="button" role="tab">Sign Up</button>
              </li>
            </ul>

            <div class="tab-content" id="authTabsContent">
              <!-- Login Form -->
            <div class="tab-pane fade show active" id="login" role="tabpanel" aria-labelledby="login-tab">
              <h4 class="mb-3">Welcome Back!</h4>

               <!-- Error message -->
              @if ($errors->any())
                <div class="alert alert-danger">
                  <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                      <li>{{ $error }}</li>
                    @endforeach
                  </ul>
                </div>
              @endif

              <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-3">
                  <label for="loginEmail" class="form-label">Email address</label>
                  <input type="email" name="email" class="form-control" id="loginEmail" placeholder="Enter your email" required>
                </div>
                <div class="mb-3">
                  <label for="loginPassword" class="form-label">Password</label>
                  <input type="password" name="password" class="form-control" id="loginPassword" placeholder="Enter your password" required>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-3">
                  <div>
                    <input type="checkbox" id="rememberMe" name="remember">
                    <label for="rememberMe">Remember me</label>
                  </div>
                  <a href="{{ route('password.request') }}" class="text-decoration-none">Forgot password?</a>
                </div>
                <button type="submit" class="btn btn-primary w-100">Login</button>
              </form>
            </div>

              <!-- Sign Up Form -->
            <div class="tab-pane fade" id="signup" role="tabpanel" aria-labelledby="signup-tab">
              <h4 class="mb-3">Create Account</h4>
              <form method="POST" action="{{ route('register') }}">
  @csrf
  <div class="mb-3">
    <label for="signupName" class="form-label">Full Name</label>
    <input type="text" name="name" class="form-control" id="signupName" placeholder="Enter your name" required>
    @error('name')
      <div class="alert alert-danger mt-2">{{ $message }}</div>
    @enderror
  </div>

  <div class="mb-3">
    <label for="signupEmail" class="form-label">Email address</label>
    <input type="email" name="email" class="form-control" id="signupEmail" placeholder="Enter your email" required>
    @error('email')
      <div class="alert alert-danger mt-2">{{ $message }}</div>
    @enderror
  </div>

  <div class="mb-3">
    <label for="signupPhone" class="form-label">Phone Number</label>
    <input type="text" name="phone" class="form-control" id="signupPhone" placeholder="e.g. 011-23456789" required>
    @error('phone')
      <div class="alert alert-danger mt-2">{{ $message }}</div>
    @enderror
  </div>

  <div class="mb-3">
    <label for="signupAddress" class="form-label">Address</label>
    <textarea name="address" class="form-control" id="signupAddress" rows="2" placeholder="Enter your address" required></textarea>
    @error('address')
      <div class="alert alert-danger mt-2">{{ $message }}</div>
    @enderror
  </div>

  <div class="mb-3">
    <label for="signupPassword" class="form-label">Password</label>
    <input type="password" name="password" class="form-control" id="signupPassword" placeholder="Enter password" required />
    <div id="passwordHelp" class="form-text text-muted">
      Password mesti ada:
      <ul class="mb-0 small">
        <li id="ruleLength">❌ Minimum 8 aksara</li>
        <li id="ruleUpper">❌ 1 huruf besar</li>
        <li id="ruleNumber">❌ 1 nombor</li>
        <li id="ruleSpecial">❌ 1 simbol khas (!@#$%^&*)</li>
      </ul>
    </div>
    @error('password')
      <div class="alert alert-danger mt-2">{{ $message }}</div>
    @enderror
  </div>

  <div class="mb-3">
    <label for="signupConfirmPassword" class="form-label">Confirm Password</label>
    <input type="password" 
           class="form-control" 
           id="signupConfirmPassword" 
           name="password_confirmation"  
           placeholder="Re-enter password" 
           required />
  </div>

  <button type="submit" class="btn btn-success w-100">Register</button>
</form>

</div>

            </div>

          </div>
        </div>

      </div>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Password Validation Script -->
  <script>
  const password = document.getElementById("signupPassword");
  const confirmPassword = document.getElementById("signupConfirmPassword");

  const ruleLength = document.getElementById("ruleLength");
  const ruleUpper = document.getElementById("ruleUpper");
  const ruleNumber = document.getElementById("ruleNumber");
  const ruleSpecial = document.getElementById("ruleSpecial");

  password.addEventListener("input", function () {
    const val = password.value;

    // Check rules
    if (val.length >= 8) {
      ruleLength.textContent = "✅ Minimum 8 aksara";
      ruleLength.classList.add("text-success");
    } else {
      ruleLength.textContent = "❌ Minimum 8 aksara";
      ruleLength.classList.remove("text-success");
    }

    if (/[A-Z]/.test(val)) {
      ruleUpper.textContent = "✅ 1 huruf besar";
      ruleUpper.classList.add("text-success");
    } else {
      ruleUpper.textContent = "❌ 1 huruf besar";
      ruleUpper.classList.remove("text-success");
    }

    if (/\d/.test(val)) {
      ruleNumber.textContent = "✅ 1 nombor";
      ruleNumber.classList.add("text-success");
    } else {
      ruleNumber.textContent = "❌ 1 nombor";
      ruleNumber.classList.remove("text-success");
    }

    if (/[@$!%*?&]/.test(val)) {
      ruleSpecial.textContent = "✅ 1 simbol khas (!@#$%^&*)";
      ruleSpecial.classList.add("text-success");
    } else {
      ruleSpecial.textContent = "❌ 1 simbol khas (!@#$%^&*)";
      ruleSpecial.classList.remove("text-success");
    }
  });

  // Confirm password check
  confirmPassword.addEventListener("input", function () {
    if (confirmPassword.value !== password.value) {
      confirmPassword.setCustomValidity("Password tidak sama!");
    } else {
      confirmPassword.setCustomValidity("");
    }
  });
</script>
</body>
</html>
