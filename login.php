<?php
require_once __DIR__ . '/config/database.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $errors[] = 'Please enter email and password.';
    }

    if (empty($errors)) {
        $email_safe = mysqli_real_escape_string($conn, $email);
        $q = "SELECT id, full_name, password FROM customer WHERE email = '" . $email_safe . "' LIMIT 1";
        $res = mysqli_query($conn, $q);
        if ($res && mysqli_num_rows($res) === 1) {
            $row = mysqli_fetch_assoc($res);
            if (password_verify($password, $row['password'])) {
                $_SESSION['customer_id'] = $row['id'];
                $_SESSION['customer_name'] = $row['full_name'];
                $_SESSION['message'] = 'Login successful.';
                header('Location: index.php');
                exit;
            } else {
                $errors[] = 'Invalid credentials.';
            }
        } else {
            $errors[] = 'Invalid credentials.';
        }
    }
}

require_once __DIR__ . '/partials/header.php';
?>
<div class="row justify-content-center">
  <div class="col-md-6">
    <h2>Login</h2>
    <?php if (!empty($errors)): ?>
      <div class="alert alert-danger">
        <ul class="mb-0">
          <?php foreach ($errors as $e) echo '<li>' . htmlspecialchars($e) . '</li>'; ?>
        </ul>
      </div>
    <?php endif; ?>
    <form method="post" action="">
      <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" class="form-control" name="email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
      </div>
      <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" class="form-control" name="password">
      </div>
      <button class="btn btn-primary">Login</button>
    </form>
  </div>
</div>

<?php require_once __DIR__ . '/partials/footer.php'; ?>
