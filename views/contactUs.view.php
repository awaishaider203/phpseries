<?php require('partials/header.php')?>;
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <?php require('partials/nav.php') ?>

  </nav>

  <!-- Page Content -->
  <div class="container my-5">
    <h1 class="mb-4">Contact Us</h1>
    <p>Contact us now!</p>

    <!-- Example Contact Form -->
    <div class="card shadow-sm">
      <div class="card-body">
        <form>
          <div class="mb-3">
            <label class="form-label">Your Name</label>
            <input type="text" class="form-control" placeholder="Enter your name">
          </div>
          <div class="mb-3">
            <label class="form-label">Email address</label>
            <input type="email" class="form-control" placeholder="Enter your email">
          </div>
          <div class="mb-3">
            <label class="form-label">Message</label>
            <textarea class="form-control" rows="4" placeholder="Write your message"></textarea>
          </div>
          <button type="submit" class="btn btn-primary">Send</button>
        </form>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<?php require('partials/foot.php');