<?php
include "../db.php";

$message = "";

// ASSIGN TOOL
if (isset($_POST['assign'])) {
  $booking_id = $_POST['booking_id'];
  $tool_id = $_POST['tool_id'];
  $qty = $_POST['qty_used'];

  $toolRow = mysqli_fetch_assoc(mysqli_query($conn, "SELECT quantity_available FROM tools WHERE tool_id=$tool_id"));

  if ($qty > $toolRow['quantity_available']) {
    $message = "Not enough available tools!";
  } else {
    mysqli_query($conn, "INSERT INTO booking_tools (booking_id, tool_id, qty_used)
      VALUES ($booking_id, $tool_id, $qty)");

    mysqli_query($conn, "UPDATE tools SET quantity_available = quantity_available - $qty WHERE tool_id=$tool_id");

    $message = "Tool assigned successfully!";
  }
}

$tools = mysqli_query($conn, "SELECT * FROM tools ORDER BY tool_name ASC");
$bookings = mysqli_query($conn, "SELECT booking_id FROM bookings ORDER BY booking_id DESC");
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Tools / Inventory</title>

  <link rel="stylesheet" href="/assessment_enola/style.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<?php include "../nav.php"; ?>

<div class="container py-4">

  <h2 class="text-white fw-bold mb-4">Tools / Inventory</h2>
  <?php if ($message != "") { ?>
    <div class="alert <?php echo (str_contains($message,'success') ? 'alert-success' : 'alert-danger'); ?> text-center">
      <?php echo $message; ?>
    </div>
  <?php } ?>
  <div class="card glass-card shadow-lg mx-auto mb-4" style="max-width: 1200px;">
    <div class="card-body p-4">

      <h4 class="text-black mb-3">Available Tools</h4>

      <div class="table-responsive">
        <table class="table table-hover table-bordered align-middle bg-white">
          <thead class="text-center">
            <tr>
              <th>Name</th>
              <th>Total</th>
              <th>Available</th>
            </tr>
          </thead>
          <tbody class="text-center">
            <?php while($t = mysqli_fetch_assoc($tools)) { ?>
              <tr>
                <td class="text-start"><?php echo $t['tool_name']; ?></td>
                <td><?php echo $t['quantity_total']; ?></td>
                <td class="fw-semibold <?php echo ($t['quantity_available'] <= 3 ? 'text-danger' : 'text-success'); ?>">
                  <?php echo $t['quantity_available']; ?>
                </td>
              </tr>
            <?php } ?>

          </tbody>
        </table>
      </div>

    </div>
  </div>
  <div class="card glass-card shadow-lg mx-auto" style="max-width: 700px;">
    <div class="card-body p-4">

      <h4 class=" mb-3">Assign Tool to Booking</h4>

      <form method="post">

        <div class="mb-3">
          <label class="form-label text-black">Booking ID</label>
          <select name="booking_id" class="form-select" required>
            <?php while($b = mysqli_fetch_assoc($bookings)) { ?>
              <option value="<?php echo $b['booking_id']; ?>">
                #<?php echo $b['booking_id']; ?>
              </option>
            <?php } ?>
          </select>
        </div>

        <div class="mb-3">
          <label class="form-label text-black">Tool</label>
          <select name="tool_id" class="form-select" required>
            <?php
              $tools2 = mysqli_query($conn, "SELECT * FROM tools ORDER BY tool_name ASC");
              while($t2 = mysqli_fetch_assoc($tools2)) {
            ?>
              <option value="<?php echo $t2['tool_id']; ?>">
                <?php echo $t2['tool_name']; ?> (Avail: <?php echo $t2['quantity_available']; ?>)
              </option>
            <?php } ?>
          </select>
        </div>

        <div class="mb-4">
          <label class="form-label text-black">Qty Used</label>
          <input type="number" name="qty_used" min="1" value="1" class="form-control" required>
        </div>

        <div class="text-end">
          <button type="submit" name="assign" class="btn btn-primary px-4">
            Assign Tool
          </button>
        </div>

      </form>

    </div>
  </div>

</div>

</body>
</html>