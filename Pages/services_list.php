<?php
include __DIR__ . '/../db.php';


if (isset($_GET['delete_id'])) {
  $delete_id = intval($_GET['delete_id']);

  mysqli_query($conn, "UPDATE services SET is_active=0 WHERE service_id=$delete_id");

  header("Location: services_list.php");
  exit;
}

$result = mysqli_query($conn, "SELECT * FROM services ORDER BY service_id DESC");
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Services</title>

  <link rel="stylesheet" href="/assessment_enola/style.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<?php include "../nav.php"; ?>

<div class="container py-5">

  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="text-white fw-bold">Services</h2>
    <a href="services_add.php" class="btn btn-primary">
      + Add Service
    </a>
  </div>

  <div class="card glass-card shadow-lg">
    <div class="card-body">

      <div class="table-responsive">
        <table class="table align-middle mb-0">
          <thead>
            <tr>
              <th>ID</th>
              <th>Name</th>
              <th>Rate</th>
              <th>Active</th>
              <th class="text-end">Action</th>
            </tr>
          </thead>

          <tbody>
            <?php while($row = mysqli_fetch_assoc($result)) { ?>
              <tr>
                <td><?php echo $row['service_id']; ?></td>
                <td class="fw-semibold"><?php echo $row['service_name']; ?></td>
                <td>₱<?php echo number_format($row['hourly_rate'],2); ?></td>

                <td>
                  <?php if ($row['is_active']) { ?>
                    <span class="badge bg-success">Active</span>
                  <?php } else { ?>
                    <span class="badge bg-secondary">Inactive</span>
                  <?php } ?>
                </td>

                <td class="text-end">
                  <a href="services_edit.php?id=<?php echo $row['service_id']; ?>"
                     class="btn btn-warning btn-sm">
                     Edit
                  </a>

          
                  <?php if ($row['is_active']) { ?>
                    <a href="services_list.php?delete_id=<?php echo $row['service_id']; ?>"
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('Deactivate this service?')">
                       Deactivate
                    </a>
                  <?php } ?>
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