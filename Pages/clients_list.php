<?php
include __DIR__ . '/../db.php';
$result = mysqli_query($conn, "SELECT * FROM clients ORDER BY client_id DESC");
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Clients</title>

  <link rel="stylesheet" href="/assessment_enola/style.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<?php include __DIR__ . '/../nav.php'; ?>

<div class="container py-4">

  <div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="text-white fw-bold mb-0">Clients</h2>
    <a href="/assessment_enola/pages/clients_add.php" class="btn btn-primary">
      + Add Client
    </a>
  </div>

  <!-- GLASS CONTAINER -->
  <div class="card glass-card shadow-lg mx-auto" style="max-width: 1100px;">
    <div class="card-body p-4">

      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">

          <thead>
            <tr>
              <th>ID</th>
              <th>Name</th>
              <th>Email</th>
              <th>Phone</th>
              <th class="text-center">Action</th>
            </tr>
          </thead>

          <tbody>
            <?php while($row = mysqli_fetch_assoc($result)) { ?>
              <tr>
                <td><?php echo $row['client_id']; ?></td>
                <td><?php echo $row['full_name']; ?></td>
                <td><?php echo $row['email']; ?></td>
                <td><?php echo $row['phone']; ?></td>
                <td class="text-center">
                  <a href="/assessment_enola/pages/clients_edit.php?id=<?php echo $row['client_id']; ?>"
                     class="btn btn-sm btn-warning">
                    Edit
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