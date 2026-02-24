<?php
include __DIR__ . '/../db.php';
 
$message = "";
 
if (isset($_POST['save'])) {
  $full_name = $_POST['full_name'];
  $email = $_POST['email'];
  $phone = $_POST['phone'];
  $address = $_POST['address'];
 
  if ($full_name == "" || $email == "") {
    $message = "Name and Email are required!";
  } else {
    $sql = "INSERT INTO clients (full_name, email, phone, address)
            VALUES ('$full_name', '$email', '$phone', '$address')";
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
  <title>Add Client</title>

  
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="/assessment_enola/style.css">
  
</head>
<body>

<?php include __DIR__ . '/../nav.php'; ?>

<div class="container py-5">

  <h2 class="text-center mb-4 page-title text-white">Add Client</h2>

  <div class="stat-card glass-card shadow-lg mx-auto" style="max-width: 720px;">
    <div class="card-body bg-white p-4 p-md-5 border-radius:">

      <?php if ($message != ""): ?>
        <div class="alert alert-danger">
          <?php echo $message; ?>
        </div>
      <?php endif; ?>

      <form method="post">

        <div class="mb-3">
          <label class="form-label">Full Name *</label>
          <input type="text" name="full_name" class="form-control" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Email *</label>
          <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Phone</label>
          <input type="text" name="phone" class="form-control">
        </div>

        <div class="mb-4">
          <label class="form-label">Address</label>
          <input type="text" name="address" class="form-control">
        </div>

        <div class="d-grid">
          <button type="submit" name="save" class="btn btn-primary btn-lg">
            Save Client
          </button>
        </div>

      </form>

    </div>
  </div>

</div>

</body>
</html>