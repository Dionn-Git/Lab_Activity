<?php
include __DIR__ . '/../db.php';

$sql = "
SELECT b.*, c.full_name AS client_name, s.service_name
FROM bookings b
JOIN clients c ON b.client_id = c.client_id
JOIN services s ON b.service_id = s.service_id
ORDER BY b.booking_id DESC
";
$result = mysqli_query($conn, $sql);
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Bookings</title>

  <link rel="stylesheet" href="/assessment_enola/style.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<?php include "../nav.php"; ?>

<div class="container py-5">

  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="text-white fw-bold">Bookings</h2>
    <a href="bookings_create.php" class="btn btn-success">
      + Create Booking
    </a>
  </div>
  <div class="card glass-card shadow-lg">
    <div class="card-body">

      <div class="table-responsive">
        <table class="table align-middle mb-0">
          <thead>
            <tr>
              <th>ID</th>
              <th>Client</th>
              <th>Service</th>
              <th>Date</th>
              <th>Hours</th>
              <th>Total</th>
              <th>Status</th>
              <th class="text-end">Action</th>
            </tr>
          </thead>

          <tbody>
            <?php while($b = mysqli_fetch_assoc($result)) { ?>
              <tr>
                <td><?php echo $b['booking_id']; ?></td>
                <td class="fw-semibold"><?php echo $b['client_name']; ?></td>
                <td><?php echo $b['service_name']; ?></td>
                <td><?php echo $b['booking_date']; ?></td>
                <td><?php echo $b['hours']; ?></td>
                <td>₱<?php echo number_format($b['total_cost'],2); ?></td>

                <td>
                  <?php if($b['status'] == "Paid") { ?>
                    <span class="badge bg-success">Paid</span>
                  <?php } elseif($b['status'] == "Pending") { ?>
                    <span class="badge bg-warning text-dark">Pending</span>
                  <?php } else { ?>
                    <span class="badge bg-secondary"><?php echo $b['status']; ?></span>
                  <?php } ?>
                </td>

                <td class="text-end">
                  <a href="payment_process.php?booking_id=<?php echo $b['booking_id']; ?>"
                     class="btn btn-primary btn-sm">
                     Process Payment
                  </a>
                </td>
              </tr>
            <?php } ?>
          </tbody>

        </table>
      </div>

    </div>
  </div>

</div>

</body>
</html>