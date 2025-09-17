<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My First Laravel Frontend</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      margin: 0;
      padding: 0;
      font-family: Arial, sans-serif;
    }

    /* Header */
    .navbar-custom {
      background-color: #2c3e50;
      height: 60px; /* thinner */
    }

    /* Welcome text */
    .welcome-text {
      margin-top: 250px; /* push below navbar */
      display: flex;
      justify-content: center;
      align-items: center;
      font-size: 3rem;
      font-weight: bold;
      text-align: center;
    }

     .welcome-caption {
       display: flex;
      justify-content: center;
      align-items: center;
      font-size: 1.5rem;
      color: #555;
      margin-top: 20px;
      text-align: center;
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar navbar-custom d-flex justify-content-end align-items-center px-3">
    <button class="btn btn-primary me-2">Log In</button>
    <button class="btn btn-success">Sign Up</button>
  </nav>

 <!-- Welcome Text -->
  <div class="welcome-text">
    Welcome Haziq My First User
  </div>

  <!-- Welcome caption -->
  <div class="welcome-caption">
    This is my first time to learn and create using laravel
  </div>

</body>
</html>

