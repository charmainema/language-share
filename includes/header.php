<?php
session_start();
?>

<?php if (isset($_SESSION['user_id'])): ?>
  <header class="p-3 text-bg-dark">
    <div class="container">
      <div class="d-flex flex-wrap align-items-center justify-content-center justify-content-lg-start">
        <a href="/" class="d-flex align-items-center mb-2 mb-lg-0 text-white text-decoration-none">
          <svg class="bi me-2" width="40" height="32" role="img" aria-label="Bootstrap">
            <use xlink:href="#bootstrap"></use>
          </svg>
        </a>

        <ul class="nav col-12 col-lg-auto me-lg-auto mb-2 justify-content-center mb-md-0">
          <li><a href="index.php" class="nav-link px-2 text-secondary">Home</a></li>
          <li><a href="search.php" class="nav-link px-2 text-white">Search</a></li>
          <li><a href="post.php" class="nav-link px-2 text-white">Post</a></li>
          <li><a href="request.php" class="nav-link px-2 text-white">Request</a></li>
          <li><a href="session.php" class="nav-link px-2 text-white">Session</a></li>
          <li><a href="quiz.php" class="nav-link px-2 text-white">Quiz</a></li>
          <li><a href="registration.php" class="nav-link px-2 text-white">Registration</a></li>
        </ul>

        <div class="flex-shrink-0 dropdown"> 
          <a href="#" class="d-block link-body-emphasis text-decoration-none dropdown-toggle show" data-bs-toggle="dropdown" aria-expanded="true"> 
            <img src="https://github.com/mdo.png" alt="mdo" width="32" height="32" class="rounded-circle"> 
          </a> 
          <ul class="dropdown-menu text-small shadow show" style="position: absolute; inset: 0px 0px auto auto; margin: 0px; transform: translate(0px, 34px);" data-popper-placement="bottom-end"> 
            <li><a class="dropdown-item" href="#">Profile</a></li> 
            <li><a class="dropdown-item" href="#">Settings</a></li> 
            <li><hr class="dropdown-divider"></li> 
            <li><a class="dropdown-item" href="logout.php">Sign out</a></li> 
          </ul> 
        </div>
      </div>
    </div>
  </header>

<?php else: ?>
  <header class="p-3 text-bg-dark">
    <div class="container">
      <div class="d-flex flex-wrap align-items-center justify-content-center justify-content-lg-start">
        <a href="/" class="d-flex align-items-center mb-2 mb-lg-0 text-white text-decoration-none">
          <svg class="bi me-2" width="40" height="32" role="img" aria-label="Bootstrap">
            <use xlink:href="#bootstrap"></use>
          </svg>
        </a>

        <ul class="nav col-12 col-lg-auto me-lg-auto mb-2 justify-content-center mb-md-0">
          <li><a href="index.php" class="nav-link px-2 text-secondary">Home</a></li>
          <li><a href="search.php" class="nav-link px-2 text-white">Search</a></li>
          <li><a href="post.php" class="nav-link px-2 text-white">Post</a></li>
          <li><a href="request.php" class="nav-link px-2 text-white">Request</a></li>
          <li><a href="session.php" class="nav-link px-2 text-white">Session</a></li>
          <li><a href="quiz.php" class="nav-link px-2 text-white">Quiz</a></li>
          <li><a href="registration.php" class="nav-link px-2 text-white">Registration</a></li>
        </ul>

        <form class="col-12 col-lg-auto mb-3 mb-lg-0 me-lg-3" role="search">
          <input type="search" class="form-control form-control-dark text-bg-dark" placeholder="Search..." aria-label="Search">
        </form>

        <div class="text-end">
          <a href="login-in.php" class="btn btn-outline-light me-2">Login</a>
          <a href="sign-up.php" class="btn btn-warning">Sign-up</a>
        </div>
      </div>
    </div>
  </header>
<?php endif; ?>




