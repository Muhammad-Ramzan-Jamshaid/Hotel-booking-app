


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>RJ membership Form</title>
  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <!-- Custom CSS -->
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="d-flex justify-content-center align-items-center min-vh-100">
    <div class="login-card p-5 shadow-lg rounded">
      <h1 class="text-center mb-4">Get RJ Hotel's membership</h1>
      @if ($errors->any())
        <div class="alert alert-danger">
          <ul class="mb-0">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif
      <form action="{{route('passengers.store')}}" method="post">
        @csrf
        <div class="mb-3">
          <label for="Name" class="form-label">Name</label>
          <input type="name" name="name" class="form-control" placeholder="Your Full Name" required>
        </div>
        <div class="mb-3">
          <label for="Email" class="form-label">Email</label>
          <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
        </div>
        <div class="mb-3">
          <label for="Password" class="form-label">Password</label>
          <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
        </div>
        <div class="mb-3">
          <label for="Phone Number" class="form-label">Phone Number</label>
          <input type="text" name="PhoneNumber" class="form-control" placeholder="Phone Number" required>
        </div>
        <div class="mb-3">
          <label for="Address" class="form-label">Address</label>
          <input type="text" name="Address" class="form-control" placeholder="Address" required>
        </div>

                                    <div class="mt-3">
                                        <a href="{{ route('passengers.index') }}"> <input type="submit" value="Register" class="btn btn-primary"></a>
                                    </div>

      </form>
    </div>
  </div>
</body>
</html>