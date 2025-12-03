<?php
// login.php
session_start();
require_once 'koneksi.php'; // pastikan file koneksi ada dan $mysqli terdefinisi

// jika udah login, langsung ke profile
if (!empty($_SESSION['user_id'])) {
    header('Location: profile.php');
    exit;
}

$errors = [];
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '') $errors[] = 'Email wajib diisi.';
    if ($password === '') $errors[] = 'Password wajib diisi.';

    if (empty($errors)) {
        // ambil user berdasarkan email
        $stmt = $mysqli->prepare("SELECT id, name, password, phone, role FROM users WHERE email = ?");
        if (!$stmt) {
            $errors[] = 'Database error (prepare).';
        } else {
            $stmt->bind_param('s', $email);
            $stmt->execute();
            $stmt->bind_result($id, $name, $hash, $phone, $role);
            if ($stmt->fetch()) {
                // verifikasi password
                if (password_verify($password, $hash)) {
                    // login sukses: set session
                    $_SESSION['user_id']    = $id;
                    $_SESSION['user_name']  = $name;
                    $_SESSION['user_email'] = $email;
                    $_SESSION['user_phone'] = $phone;
                    $_SESSION['user_role']  = $role;

                    // redirect ke profil
                    header('Location: profile.php');
                    exit;
                } else {
                    $errors[] = 'Email atau password salah.';
                }
            } else {
                $errors[] = 'Email atau password salah.';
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
  <title>Masuk — HamsterMart</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
  <style>
    /* match register.php style */
    body{font-family:'Poppins',sans-serif;background:#fafafa;padding:28px;margin:0}
    .box{max-width:480px;margin:40px auto;background:#fff;padding:22px;border-radius:10px;box-shadow:0 6px 18px rgba(0,0,0,0.06)}
    h2{margin:0 0 12px}
    label{display:block;margin-top:10px;font-weight:600}
    input{width:100%;padding:10px;margin-top:6px;border-radius:6px;border:1px solid #eee}
    .err{color:#b00020;margin:10px 0}
    button{margin-top:14px;padding:10px 14px;background:#ff7b38;color:#fff;border:none;border-radius:8px;cursor:pointer;font-weight:600;width:100%}
    a{color:#ff7b38;text-decoration:none}
    .hint{font-size:13px;color:#666;margin-top:10px;text-align:center}
    .small{font-size:13px;color:#666}
  </style>
</head>
<body>

  <div class="box">
    <h2>Masuk ke HamsterMart</h2>

    <?php if (!empty($errors)): ?>
      <div class="err"><?php echo implode('<br>', array_map('htmlspecialchars', $errors)); ?></div>
    <?php endif; ?>

    <form method="post" action="">
      <label>Email</label>
      <input type="email" name="email" required value="<?php echo htmlspecialchars($email); ?>">

      <label>Password</label>
      <input type="password" name="password" required>

      <button type="submit">Masuk</button>
    </form>

    <p class="hint">Belum punya akun? <a href="register.php">Daftar</a></p>
    <p class="small" style="margin-top:8px">Jika lupa password, gunakan fitur reset (belum tersedia) — untuk sekarang hubungi admin.</p>
  </div>

</body>
</html>
