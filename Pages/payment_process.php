<?php
include __DIR__ . '/../db.php';

$message = "";
$booking_id = isset($_GET['booking_id']) ? intval($_GET['booking_id']) : 0;
if ($booking_id <= 0) {
  die("Invalid booking ID.");
}

$bookingQuery = mysqli_query($conn, "SELECT * FROM bookings WHERE booking_id=$booking_id");
$booking = mysqli_fetch_assoc($bookingQuery);

if (!$booking) {
  die("Booking not found.");
}

$paidRow = mysqli_fetch_assoc(
  mysqli_query($conn, "SELECT IFNULL(SUM(amount_paid),0) AS paid FROM payments WHERE booking_id=$booking_id")
);
$total_paid = $paidRow['paid'];
$balance = $booking['total_cost'] - $total_paid;


if (isset($_POST['pay'])) {
  $amount = floatval($_POST['amount_paid']);
  $method = $_POST['method'];

  if ($amount <= 0) {
    $message = "Invalid amount!";
  } elseif ($amount > $balance) {
    $message = "Amount exceeds balance!";
  } else {

    // 1) Insert payment
    mysqli_query($conn, "INSERT INTO payments (booking_id, amount_paid, method)
      VALUES ($booking_id, $amount, '$method')");

    // 2) Recompute total paid (after insert)
    $paidRow2 = mysqli_fetch_assoc(
      mysqli_query($conn, "SELECT IFNULL(SUM(amount_paid),0) AS paid FROM payments WHERE booking_id=$booking_id")
    );
    $total_paid2 = $paidRow2['paid'];

    // 3) Recompute new balance
    $new_balance = $booking['total_cost'] - $total_paid2;

    // 4) If fully paid, update booking status to PAID
    if ($new_balance <= 0.009) {
      mysqli_query($conn, "UPDATE bookings SET status='PAID' WHERE booking_id=$booking_id");
    }

    header("Location: bookings_list.php");
    exit;
  }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Process Payment</title>

  <link rel="stylesheet" href="/assessment_enola/style.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<?php include "../nav.php"; ?>

<div class="container py-4">

  <h2 class="text-white fw-bold mb-4">
    Process Payment (Booking #<?php echo $booking_id; ?>)
  </h2>

  <div class="card glass-card shadow-lg mx-auto" style="max-width: 700px;">
    <div class="card-body p-4">

      <div class="mb-4 text-black">
        <p class="mb-1">Total Cost: <b>₱<?php echo number_format($booking['total_cost'],2); ?></b></p>
        <p class="mb-1">Total Paid: <b>₱<?php echo number_format($total_paid,2); ?></b></p>
        <p class="fs-5">Balance: <b class="text-warning">₱<?php echo number_format($balance,2); ?></b></p>
      </div>

      <?php if ($message != "") { ?>
        <div class="alert alert-danger text-center">
          <?php echo $message; ?>
        </div>
      <?php } ?>

      <form method="post">

        <div class="mb-3">
          <label class="form-label text-black">Amount Paid</label>
          <input
            type="number"
            name="amount_paid"
            step="0.01"
            class="form-control"
            required
          >
        </div>

        <div class="mb-4">
          <label class="form-label text-black">Method</label>
          <select name="method" class="form-select">
            <option value="CASH">CASH</option>
            <option value="GCASH">GCASH</option>
            <option value="CARD">CARD</option>
          </select>
        </div>

        <div class="text-end">
          <button type="submit" name="pay" class="btn btn-success px-4">
            Save Payment
          </button>
        </div>

      </form>

    </div>
  </div>

</div>

</body>
</html>