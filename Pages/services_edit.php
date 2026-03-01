<?php
include __DIR__ . '/../db.php';
$id = $_GET['id'];

$get = mysqli_query($conn, "SELECT * FROM services WHERE service_id = $id");
$service = mysqli_fetch_assoc($get);

if (isset($_POST['update'])) {
  $name = $_POST['service_name'];
  $desc = $_POST['description'];
  $rate = $_POST['hourly_rate'];
  $active = $_POST['is_active'];

  mysqli_query($conn, "UPDATE services
    SET service_name='$name',
        description='$desc',
        hourly_rate='$rate',
        is_active='$active'
    WHERE service_id=$id");

  header("Location: services_list.php");
  exit;
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Edit Service</title>

  <link rel="stylesheet" href="/assessment_enola/style.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<?php include "../nav.php"; ?>

<div class="container py-5">

  <h2 class="text-white fw-bold mb-4 text-center">Edit Service</h2>

  <div class="card glass-card shadow-lg mx-auto" style="max-width: 700px;">
    <div class="card-body p-4">

      <form method="post">

        <div class="mb-3">
          <label class="form-label">Service Name</label>
          <input type="text" name="service_name"
                 class="form-control"
                 value="<?php echo $service['service_name']; ?>"
                 required>
        </div>

        <div class="mb-3">
          <label class="form-label">Description</label>
          <textarea name="description"
                    class="form-control"
                    rows="4"><?php echo $service['description']; ?></textarea>
        </div>

        <div class="mb-3">
          <label class="form-label">Hourly Rate</label>
          <input type="number" step="0.01" name="hourly_rate"
                 class="form-control"
                 value="<?php echo $service['hourly_rate']; ?>"
                 required>
        </div>

        <div class="mb-4">
          <label class="form-label">Active</label>
          <select name="is_active" class="form-select">
            <option value="1" <?php if($service['is_active']==1) echo "selected"; ?>>Yes</option>
            <option value="0" <?php if($service['is_active']==0) echo "selected"; ?>>No</option>
          </select>
        </div>

        <div class="d-flex justify-content-between">
          <a href="services_list.php" class="btn btn-secondary">
            ← Back
          </a>

          <button type="submit" name="update" class="btn btn-primary">
            Update Service
          </button>
        </div>

      </form>

    </div>
  </div>

</div>

</body>
</html>