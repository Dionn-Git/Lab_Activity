<?php
include __DIR__ . '/../db.php';

$message = "";

if (isset($_POST['save'])) {
  $service_name = $_POST['service_name'];
  $description  = $_POST['description'];
  $hourly_rate  = $_POST['hourly_rate'];
  $is_active    = $_POST['is_active'];

  if ($service_name == "" || $hourly_rate == "") {
    $message = "Service name and hourly rate are required!";
  } else if (!is_numeric($hourly_rate) || $hourly_rate <= 0) {
    $message = "Hourly rate must be a number greater than 0.";
  } else {
    $sql = "INSERT INTO services (service_name, description, hourly_rate, is_active)
            VALUES ('$service_name', '$description', '$hourly_rate', '$is_active')";
    mysqli_query($conn, $sql);

    header("Location: services_list.php");
    exit;
  }
}
?>

<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Add Service</title>

  <link rel="stylesheet" href="/assessment_enola/style.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<?php include "../nav.php"; ?>

<div class="container py-4">

  <div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="text-white fw-bold">Add Service</h2>
  </div>

  <div class="card shadow-lg border-0">
    <div class="card-body p-4">

      <?php if ($message != ""): ?>
        <div class="alert alert-danger"><?php echo $message; ?></div>
      <?php endif; ?>

      <form method="post">

        <div class="mb-3">
          <label class="form-label fw-semibold">Service Name *</label>
          <input type="text" name="service_name" class="form-control">
        </div>

        <div class="mb-3">
          <label class="form-label fw-semibold">Description</label>
          <textarea name="description" class="form-control" rows="4"></textarea>
        </div>

        <div class="mb-3">
          <label class="form-label fw-semibold">Hourly Rate (₱) *</label>
          <input type="number" step="0.01" name="hourly_rate" class="form-control">
        </div>

        <div class="mb-4">
          <label class="form-label fw-semibold">Active?</label>
          <select name="is_active" class="form-select">
            <option value="1">Yes</option>
            <option value="0">No</option>
          </select>
        </div>

        <div class="d-flex gap-2">
          <button type="submit" name="save" class="btn btn-primary px-4">
            Save Service
          </button>

          <a href="services_list.php" class="btn btn-secondary">
            Cancel
          </a>
        </div>

      </form>
    </div>
  </div>

</div>

</body>
</html>