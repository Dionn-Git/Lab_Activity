<?php // nav.php ?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="#">System</a>

    <div class="ms-auto">
      <ul class="navbar-nav flex-row gap-3">
        <li class="nav-item"><a class="nav-link" href="/Assessment_enola/index.php">Dashboard</a></li>
        <li class="nav-item"><a class="nav-link" href="/Assessment_enola/pages/clients_list.php">Clients</a></li>
        <li class="nav-item"><a class="nav-link" href="/Assessment_enola/pages/services_list.php">Services</a></li>
        <li class="nav-item"><a class="nav-link" href="/Assessment_enola/pages/bookings_list.php">Bookings</a></li>
        <li class="nav-item"><a class="nav-link" href="/Assessment_enola/pages/tools_list_assign.php">Tools</a></li>
        <li class="nav-item"><a class="nav-link" href="/Assessment_enola/pages/payments_list.php">Payments</a></li>
      </ul>
    </div>
    <div class="ms-auto d-flex align-items-center gap-2">
  <a href="/assessment_enola/logout.php" class="btn btn-danger btn-sm">
    Logout
  </a>

</div>
  </div>
</nav>