<?php
include __DIR__ . '/../db.php';
 
$id = $_GET['id'];
 
$get = mysqli_query($conn, "SELECT * FROM clients WHERE client_id = $id");
$client = mysqli_fetch_assoc($get);
 
$message = "";
 
if (isset($_POST['update'])) {
  $full_name = $_POST['full_name'];
  $email = $_POST['email'];
  $phone = $_POST['phone'];
  $address = $_POST['address'];
 
  if ($full_name == "" || $email == "") {
    $message = "Name and Email are required!";
  } else {
    $sql = "UPDATE clients
            SET full_name='$full_name', email='$email', phone='$phone', address='$address'
            WHERE client_id=$id";
    mysqli_query($conn, $sql);
    header("Location: /assessment_enola/Pages/clients_list.php");
    exit;
  }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Edit Client</title>

  <link rel="stylesheet" href="/assessment_enola/style.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<?php include __DIR__ . '/../nav.php'; ?>

<div class="container py-5">

  <h2 class="text-white fw-bold mb-4">Edit Client</h2>

  <div class="card glass-card shadow-lg mx-auto" style="max-width: 700px;">
    <div class="card-body p-4">

      <?php if ($message != ""): ?>
        <div class="alert alert-danger">
          <?php echo $message; ?>
        </div>
      <?php endif; ?>

      <form method="post">
        <div class="mb-3">
          <label class="form-label">Full Name *</label>
          <input type="text" name="full_name" class="form-control" value="<?php echo htmlspecialchars($client['full_name']); ?>" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Email *</label>
          <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($client['email']); ?>" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Phone</label>
          <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($client['phone']); ?>">
        </div>

        <div class="mb-4">
          <label class="form-label">Address</label>
          <input type="text" name="address" class="form-control" value="<?php echo htmlspecialchars($client['address']); ?>">
        </div>

        <div class="d-grid">
          <button type="submit" name="update" class="btn btn-warning btn-lg">
            Update Client
          </button>
        </div>

      </form>

    </div>
  </div>

</div>

</body>
</html>