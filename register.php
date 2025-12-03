<?php
// register.php
session_start();
require_once 'koneksi.php'; // koneksi mysql murni

$errors = [];
$name = '';
$email = '';
$phone = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name  = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password  = $_POST['password'] ?? '';
    $password2 = $_POST['password2'] ?? '';

    // --- VALIDASI DASAR ---
    if ($name === '') $errors[] = 'Nama wajib diisi.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email tidak valid.';
    if ($phone === '') $errors[] = 'Nomor telepon wajib diisi.';
    if (!preg_match('/^[0-9 +()-]{6,25}$/', $phone)) $errors[] = 'Nomor telepon tidak valid.';
    if (strlen($password) < 6) $errors[] = 'Password minimal 6 karakter.';
    if ($password !== $password2) $errors[] = 'Konfirmasi password tidak cocok.';

    if (empty($errors)) {
        // cek email duplikat
        $stmt = $mysqli->prepare("SELECT id FROM users WHERE email = ?");
        if (!$stmt) {
            $errors[] = 'Database error (prepare cek email).';
        } else {
            $stmt->bind_param('s', $email);
            $stmt->execute();
            $stmt->store_result();
            if ($stmt->num_rows > 0) $errors[] = 'Email sudah terdaftar.';
            $stmt->close();
        }
    }

    // lolos semua → insert
    if (empty($errors)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $role = 'user';

        $stmt = $mysqli->prepare("INSERT INTO users (name, email, phone, password, role) VALUES (?, ?, ?, ?, ?)");
        if (!$stmt) {
            $errors[] = 'Database error (prepare insert).';
        } else {
            $stmt->bind_param('sssss', $name, $email, $phone, $hash, $role);
            if ($stmt->execute()) {

                // auto login setelah daftar
                $_SESSION['user_id']    = $stmt->insert_id;
                $_SESSION['user_name']  = $name;
                $_SESSION['user_email'] = $email;
                $_SESSION['user_phone'] = $phone;
                $_SESSION['user_role']  = $role;

                header("Location: profile.php");
                exit;
            } else {
                $errors[] = 'Gagal mendaftar, coba lagi.';
            }
            $stmt->close();
        }
    }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Daftar — HamsterMart</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
  <style>
    body{font-family:'Poppins',sans-serif;background:#fafafa;padding:28px;margin:0}
    .box{max-width:480px;margin:40px auto;background:#fff;padding:22px;border-radius:10px;box-shadow:0 6px 18px rgba(0,0,0,0.06)}
    h2{margin:0 0 12px}
    label{display:block;margin-top:10px;font-weight:600}
    input{width:100%;padding:10px;margin-top:6px;border-radius:6px;border:1px solid #eee}
    .err{color:#b00020;margin:10px 0}
    button{margin-top:14px;padding:10px 14px;background:#ff7b38;color:#fff;border:none;border-radius:8px;cursor:pointer;font-weight:600;width:100%}
    a{color:#ff7b38;text-decoration:none}
    .hint{font-size:13px;color:#666;margin-top:10px;text-align:center}
  </style>
</head>
<body>

  <div class="box">
    <h2>Daftar Akun</h2>

    <?php if (!empty($errors)): ?>
      <div class="err"><?php echo implode('<br>', array_map('htmlspecialchars', $errors)); ?></div>
    <?php endif; ?>

    <form method="post" action="">
      <label>Nama</label>
      <input type="text" name="name" required value="<?php echo htmlspecialchars($name); ?>">

      <label>Email</label>
      <input type="email" name="email" required value="<?php echo htmlspecialchars($email); ?>">

      <label>Nomor Telepon</label>
      <input type="text" name="phone" placeholder="+62..." required value="<?php echo htmlspecialchars($phone); ?>">

      <label>Password</label>
      <input type="password" name="password" required>

      <label>Konfirmasi Password</label>
      <input type="password" name="password2" required>

      <button type="submit">Daftar & Masuk</button>
    </form>

    <p class="hint">Sudah punya akun? <a href="login.php">Masuk</a></p>
  </div>

</body>
</html>
