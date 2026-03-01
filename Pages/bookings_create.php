<?php
include __DIR__ . '/../db.php';

$clients = mysqli_query($conn, "SELECT * FROM clients ORDER BY full_name ASC");
$services = mysqli_query($conn, "SELECT * FROM services WHERE is_active=1 ORDER BY service_name ASC");

if (isset($_POST['create'])) {
  $client_id = $_POST['client_id'];
  $service_id = $_POST['service_id'];
  $booking_date = $_POST['booking_date'];
  $hours = $_POST['hours'];

  $s = mysqli_fetch_assoc(mysqli_query($conn, "SELECT hourly_rate FROM services WHERE service_id=$service_id"));
  $rate = $s['hourly_rate'];

  $total = $rate * $hours;

  mysqli_query($conn, "INSERT INTO bookings (client_id, service_id, booking_date, hours, hourly_rate_snapshot, total_cost, status)
    VALUES ($client_id, $service_id, '$booking_date', $hours, $rate, $total, 'PENDING')");

  header("Location: bookings_list.php");
  exit;
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Create Booking</title>

  <link rel="stylesheet" href="/assessment_enola/style.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<?php include "../nav.php"; ?>

<div class="container py-5">

  <h2 class="text-white fw-bold mb-4 text-center">Create Booking</h2>

  <div class="card glass-card shadow-lg mx-auto" style="max-width: 700px;">
    <div class="card-body p-4">

      <form method="post">

        <div class="mb-3">
          <label class="form-label text-black">Client</label>
          <select name="client_id" class="form-select" required>
            <?php while($c = mysqli_fetch_assoc($clients)) { ?>
              <option value="<?php echo $c['client_id']; ?>">
                <?php echo $c['full_name']; ?>
              </option>
            <?php } ?>
          </select>
        </div>

        <div class="mb-3">
          <label class="form-label text-black">Service</label>
          <select name="service_id" class="form-select" required>
            <?php while($s = mysqli_fetch_assoc($services)) { ?>
              <option value="<?php echo $s['service_id']; ?>">
                <?php echo $s['service_name']; ?>
                (₱<?php echo number_format($s['hourly_rate'],2); ?>/hr)
              </option>
            <?php } ?>
          </select>
        </div>

        <div class="mb-3">
          <label class="form-label text-black">Date</label>
          <input type="date" name="booking_date" class="form-control" required>
        </div>

        <div class="mb-4">
          <label class="form-label text-black">Hours</label>
          <input type="number" name="hours" class="form-control" min="1" value="1" required>
        </div>

        <div class="d-flex justify-content-between">
          <a href="bookings_list.php" class="btn btn-outline-light">
            ← Back
          </a>
          <button type="submit" name="create" class="btn btn-success">
            Create Booking
          </button>
        </div>

      </form>

    </div>
  </div>

</div>

</body>
</html>