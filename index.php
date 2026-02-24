<?php
include "db.php";
 
$clients = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM clients"))['c'];
$services = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM services"))['c'];
$bookings = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM bookings"))['c'];
 
$revRow = mysqli_fetch_assoc(mysqli_query($conn, "SELECT IFNULL(SUM(amount_paid),0) AS s FROM payments"));
$revenue = $revRow['s'];
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <link rel="stylesheet" href="/assessment_enola/style.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  <title>Dashboard</title>
  
</head>
<body class="bg-dark">

<?php include "nav.php"; ?>

<div class="container py-4">

  <h2 class="text-white fw-bold mb-4">Dashboard</h2>

  <!-- OUTER WRAPPER CARD -->
  <div class="card border-0 shadow-lg mx-auto"
       style="max-width: 1100px; background: rgba(70,70,70,0.6); backdrop-filter: blur(6px); border-radius: 18px;">

    <div class="card-body p-4">

      <div class="row g-4 justify-content-center align-items-stretch">

        <!-- LEFT COLUMN (2 stacked cards) -->
        <div class="col-12 col-lg-4">
          <div class="d-flex flex-column gap-4">

            <!-- Total Clients -->
            <div class="card stat-card bg-white">
              <div class="card-body d-flex flex-column justify-content-between">
                <h1 class="text-end fw-bold display-5">
                  <?php echo $clients; ?>
                </h1>
                <h6 class="text-muted">Total Clients</h6>
              </div>
            </div>

            <!-- Total Bookings -->
            <div class="card stat-card bg-white">
              <div class="card-body d-flex flex-column justify-content-between">
                <h1 class="text-end fw-bold display-5">
                  <?php echo $bookings; ?>
                </h1>
                <h6 class="text-muted">Total Bookings</h6>
              </div>
            </div>

          </div>
        </div>

        <!-- MIDDLE (Revenue Tall Card) -->
        <div class="col-12 col-lg-4">
          <div class="card stat-card bg-white h-100">
            <div class="card-body d-flex flex-column justify-content-between">
              <h1 class="text-end fw-bold display-4">
                ₱<?php echo number_format($revenue,2); ?>
              </h1>
              <h6 class="text-muted">Total Revenue</h6>
            </div>
          </div>
        </div>

        <!-- RIGHT (Services Tall Card) -->
        <div class="col-12 col-lg-4">
          <div class="card stat-card bg-white h-100">
            <div class="card-body d-flex flex-column justify-content-between">
              <h1 class="text-end fw-bold display-4">
                <?php echo $services; ?>
              </h1>
              <h6 class="text-muted">Total Services</h6>
            </div>
          </div>
        </div>

      </div>

    </div>
  </div>

  <!-- Quick Links -->
  <div class="text-center mt-4">
    <a href="/assessment_beginner/pages/clients_add.php" class="btn btn-primary me-2">
      Add Client
    </a>
    <a href="/assessment_beginner/pages/bookings_create.php" class="btn btn-success">
      Create Booking
    </a>
  </div>

</div>




</body>
</html>