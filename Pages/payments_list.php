<?php
include __DIR__ . '/../db.php';

$sql = "
SELECT p.*, b.booking_date, c.full_name
FROM payments p
JOIN bookings b ON p.booking_id = b.booking_id
JOIN clients c ON b.client_id = c.client_id
ORDER BY p.payment_id DESC
";
$result = mysqli_query($conn, $sql);
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Payments</title>

  <link rel="stylesheet" href="/assessment_enola/style.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<?php include "../nav.php"; ?>

<div class="container py-4">
  <h2 class="text-white fw-bold mb-4">Payments</h2>
  <div class="card glass-card shadow-lg mx-auto" style="max-width: 1200px;">
    <div class="card-body p-4">

      <div class="table-responsive">
        <table class="table table-hover table-bordered align-middle bg-white rounded">
          <thead class="text-center">
            <tr>
              <th>ID</th>
              <th>Client</th>
              <th>Booking ID</th>
              <th>Amount</th>
              <th>Method</th>
              <th>Date</th>
            </tr>
          </thead>
          <tbody class="text-center">

            <?php while($p = mysqli_fetch_assoc($result)) { ?>
              <tr>
                <td><?php echo $p['payment_id']; ?></td>
                <td class="text-start"><?php echo $p['full_name']; ?></td>
                <td><?php echo $p['booking_id']; ?></td>
                <td class="fw-semibold text-success">
                  ₱<?php echo number_format($p['amount_paid'],2); ?>
                </td>
                <td><?php echo $p['method']; ?></td>
                <td><?php echo $p['payment_date']; ?></td>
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