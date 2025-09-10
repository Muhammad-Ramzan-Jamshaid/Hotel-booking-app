


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>RJ Login Form</title>
  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <!-- Custom CSS -->
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="d-flex justify-content-center align-items-center min-vh-100">
    <div class="login-card p-5 shadow-lg rounded">
      <h1 class="text-center mb-4">Hi... Welcome to RJ Hotel's</h1>
      <form action="{{route('login')}}" method="post">
        @csrf
        <div class="mb-3">
          <label for="Email" class="form-label">Email</label>
          <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
        </div>
        <div class="mb-3">
          <label for="Password" class="form-label">Password</label>
          <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
        </div>
        <div class="d-flex justify-content-between align-items-center mt-4">
          <a href="{{route('register')}}" class="text-decoration-none">Create new account</a>
          <input type="submit" value="Login" class="btn btn-primary px-4">
        </div>
      </form>
    </div>
  </div>
</body>
</html>