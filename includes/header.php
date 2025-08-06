
<?php
if (session_status() === PHP_SESSION_NONE)
    session_start();
$isLoggedIn = isset($_SESSION['logged_in_user_id']);
$isAdmin = $isLoggedIn && ($_SESSION['logged_in_user_id'] === 'admin');
?>
<?php if ($isLoggedIn): ?>
  <!--
    This HTML structure is adapted from the Bootstrap 5.3 Album example:
    https://getbootstrap.com/docs/5.3/examples/headers/
  -->
  <header class="p-3 text-bg-dark">
    <div class="container">
      <div class="d-flex flex-wrap align-items-center justify-content-center justify-content-lg-start">
        <a href="index.php" class="d-flex align-items-center mb-2 mb-lg-0 text-white text-decoration-none me-3">
          <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" class="bi bi-chat-dots-fill" viewBox="0 0 16 16">
            <path d="M16 8c0 3.866-3.582 7-8 7a9 9 0 0 1-2.347-.306c-.584.296-1.925.864-4.181 1.234-.2.032-.352-.176-.273-.362.354-.836.674-1.95.77-2.966C.744 11.37 0 9.76 0 8c0-3.866 3.582-7 8-7s8 3.134 8 7M5 8a1 1 0 1 0-2 0 1 1 0 0 0 2 0m4 0a1 1 0 1 0-2 0 1 1 0 0 0 2 0m3 1a1 1 0 1 0 0-2 1 1 0 0 0 0 2"/>
          </svg>
        </a>

        <ul class="nav col-12 col-lg-auto me-lg-auto mb-2 justify-content-center mb-md-0">
          <li><a href="search.php" class="nav-link px-2 text-white">Search</a></li>
          <li><a href="post.php" class="nav-link px-2 text-white">Post</a></li>
          <li><a href="request.php" class="nav-link px-2 text-white">Request</a></li>
          <li><a href="session.php" class="nav-link px-2 text-white">Session</a></li>
          <li><a href="quiz.php" class="nav-link px-2 text-white">Quiz</a></li>
          <li><a href="review.php" class="nav-link px-2 text-white">Review</a></li>
          <li><a href="registration.php" class="nav-link px-2 text-white">Registration</a></li>
          <li><a href="manage-partners.php" class="nav-link px-2 text-white">Manage Partners</a></li>
          <li><a href="view-data.php" class="nav-link px-2 text-warning">View Data</a></li>
          <? /*php if ($isAdmin): */?>
            <li><a href="admin-dashboard.php" class="nav-link px-2 text-warning">Dashboard</a></li>
            <li><a href="admin-management.php" class="nav-link px-2 text-warning">Management</a></li>
          <? /* php endif; */?>
        </ul>

        <div class="flex-shrink-0 dropdown"> 
          <a href="#" class="d-block link-body-emphasis text-decoration-none dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"> 
            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="white" class="bi bi-person-circle" viewBox="0 0 16 16">
              <path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0"/>
              <path fill-rule="evenodd" d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8m8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1"/>
            </svg>
          </a> 
          <ul class="dropdown-menu text-small shadow" data-popper-placement="bottom-end"> 
            <li><a class="dropdown-item" href="profile.php">Profile</a></li> 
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
        <a href="index.php" class="d-flex align-items-center mb-2 mb-lg-0 text-white text-decoration-none me-3">
          <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" class="bi bi-chat-dots-fill" viewBox="0 0 16 16">
            <path d="M16 8c0 3.866-3.582 7-8 7a9 9 0 0 1-2.347-.306c-.584.296-1.925.864-4.181 1.234-.2.032-.352-.176-.273-.362.354-.836.674-1.95.77-2.966C.744 11.37 0 9.76 0 8c0-3.866 3.582-7 8-7s8 3.134 8 7M5 8a1 1 0 1 0-2 0 1 1 0 0 0 2 0m4 0a1 1 0 1 0-2 0 1 1 0 0 0 2 0m3 1a1 1 0 1 0 0-2 1 1 0 0 0 0 2"/>
          </svg>
        </a>

        <ul class="nav col-12 col-lg-auto me-lg-auto mb-2 justify-content-center mb-md-0">
          <li><a href="search.php" class="nav-link px-2 text-white">Search</a></li>
          <li><a href="post.php" class="nav-link px-2 text-white">Post</a></li>
          <li><a href="request.php" class="nav-link px-2 text-white">Request</a></li>
          <li><a href="session.php" class="nav-link px-2 text-white">Session</a></li>
          <li><a href="quiz.php" class="nav-link px-2 text-white">Quiz</a></li>
          <li><a href="review.php" class="nav-link px-2 text-white">Review</a></li>
          <li><a href="registration.php" class="nav-link px-2 text-white">Registration</a></li>
          <li><a href="manage-partners.php" class="nav-link px-2 text-white">Manage Partners</a></li>
          <li><a href="view-data.php" class="nav-link px-2 text-warning">View Data</a></li>
        </ul>

        <div class="text-end">
          <a href="login.php" class="btn btn-outline-light me-2">Login</a>
          <a href="sign-up.php" class="btn btn-warning">Sign-up</a>
        </div>
      </div>
    </div>
  </header>
<?php endif; ?>







