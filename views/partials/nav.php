  <div class="container-fluid">
      <!-- Logo -->
      <a class="navbar-brand" href="#">Demo</a>

      <!-- Toggle for mobile -->
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
        aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <!-- Links -->
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
          <li class="nav-item">
            <a class="nav-link px-3 py-2 rounded fw-medium  <?= urlIs('/home.php') ? 'bg-success text-white' : 'bg-danger text-white' ?>" 
             href="home.php">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link px-3 py-2 rounded fw-medium <?= urlIs('about.php') ? 'bg-success text-white' : 'bg-danger text-white' ?>" 
            href="about.php"> About</a>
          </li>
         <li class="nav-item">
            <a class="nav-link px-3 py-2 rounded fw-medium <?= urlIs('contactUs.php') ? 'bg-success text-white' : 'bg-danger text-white' ?>" 
   href="contactUs.php"> Contact</a>
          </li>
        </ul>

        <!-- Right Profile Dropdown -->
        <ul class="navbar-nav ms-auto">
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="navbarDropdown" role="button"
              data-bs-toggle="dropdown" aria-expanded="false">
              <img src="https://via.placeholder.com/30" class="rounded-circle me-2" alt="Profile">
              <span>User</span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
              <li><a class="dropdown-item" href="#">Your Profile</a></li>
              <li><a class="dropdown-item" href="#">Settings</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item" href="#">Sign out</a></li>
            </ul>
          </li>
        </ul>
      </div>
    </div>
