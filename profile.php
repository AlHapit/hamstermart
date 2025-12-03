<?php
// profile.php
session_start();

// optional DB connection
$hasDb = false;
if (file_exists(__DIR__ . '/koneksi.php')) {
    require_once __DIR__ . '/koneksi.php';
    if (isset($mysqli) && $mysqli instanceof mysqli) $hasDb = true;
}

function esc($s){ return htmlspecialchars($s ?? '', ENT_QUOTES); }

$messages = [];
$errors = [];
$logged = !empty($_SESSION['user_id']);
$user = null;

// fetch user data if logged and DB available
if ($logged && $hasDb) {
    $uid = intval($_SESSION['user_id']);
    $stmt = $mysqli->prepare("SELECT name, email, phone, role FROM users WHERE id = ?");
    if ($stmt) {
        $stmt->bind_param('i', $uid);
        $stmt->execute();
        $stmt->bind_result($name, $email, $phone, $role);
        if ($stmt->fetch()) {
            $user = ['id'=>$uid,'name'=>$name,'email'=>$email,'phone'=>$phone,'role'=>$role];
            $_SESSION['user_name'] = $name;
            $_SESSION['user_email'] = $email;
            $_SESSION['user_role'] = $role;
        }
        $stmt->close();
    }
}
if ($logged && !$hasDb) {
    $user = [
        'id' => $_SESSION['user_id'],
        'name' => $_SESSION['user_name'] ?? '',
        'email' => $_SESSION['user_email'] ?? '',
        'phone' => $_SESSION['user_phone'] ?? '',
        'role' => $_SESSION['user_role'] ?? 'user'
    ];
}

$avatarWeb = 'images/contact-avatar.jpg'; 

function normalize_phone_display($raw) {
    $s = trim((string)$raw);
    if ($s === '') return '';
    // remove invisible chars
    $s = preg_replace('/[\p{Cc}\p{Cf}]/u','',$s);
    // keep leading plus if exists
    $hasPlus = (strpos($s, '+') === 0);
    // remove everything except digits and plus
    $clean = preg_replace('/[^\d+]/', '', $s);
    // if multiple plus signs, remove extras
    if (substr_count($clean, '+') > 1) $clean = str_replace('+', '', $clean);
    if ($hasPlus) {
        $num = ltrim($clean, '+');
        if ($num === '') return '';
        return '+' . $num;
    }
    // if starts with 0 -> convert to +62
    if (preg_match('/^0(.*)$/', $clean, $m)) {
        return '+62' . $m[1];
    }
    // if starts with 62 already
    if (preg_match('/^62\d+$/', $clean)) return '+' . $clean;
    // otherwise just add +
    if (preg_match('/^\d+$/', $clean)) return '+' . $clean;
    return esc($raw);
}

// handle POST actions (no avatar upload/remove handlers)
if ($logged && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // UPDATE PHONE
    if ($action === 'update_phone') {
        $newPhone = trim($_POST['phone'] ?? '');
        if ($newPhone === '') {
            $errors[] = 'Nomor telepon tidak boleh kosong.';
        } elseif (!preg_match('/^[0-9 +\-\(\)]{6,25}$/', $newPhone)) {
            $errors[] = 'Nomor telepon tidak valid.';
        } else {
            if ($hasDb) {
                $stmt = $mysqli->prepare("UPDATE users SET phone = ? WHERE id = ?");
                if ($stmt) {
                    $uid = intval($user['id']);
                    $stmt->bind_param('si', $newPhone, $uid);
                    if ($stmt->execute()) {
                        $messages[] = 'Nomor telepon diperbarui.';
                        $user['phone'] = $newPhone;
                    } else {
                        $errors[] = 'Gagal menyimpan nomor ke database.';
                    }
                    $stmt->close();
                } else {
                    $errors[] = 'Gagal mempersiapkan query.';
                }
            } else {
                $_SESSION['user_phone'] = $newPhone;
                $user['phone'] = $newPhone;
                $messages[] = 'Nomor disimpan di session.';
            }
        }
    }

    // CHANGE PASSWORD
    if ($action === 'change_password') {
        $old = $_POST['old_password'] ?? '';
        $new = $_POST['new_password'] ?? '';
        $new2 = $_POST['new_password2'] ?? '';

        if (strlen($new) < 6) {
            $errors[] = 'Password baru minimal 6 karakter.';
        } elseif ($new !== $new2) {
            $errors[] = 'Konfirmasi password tidak cocok.';
        } else {
            if ($hasDb) {
                $stmt = $mysqli->prepare("SELECT password FROM users WHERE id = ?");
                if ($stmt) {
                    $uid = intval($user['id']);
                    $stmt->bind_param('i', $uid);
                    $stmt->execute();
                    $stmt->bind_result($hash);
                    if ($stmt->fetch()) {
                        if (!password_verify($old, $hash)) {
                            $errors[] = 'Password lama salah.';
                        } else {
                            $stmt->close();
                            $nh = password_hash($new, PASSWORD_DEFAULT);
                            $upd = $mysqli->prepare("UPDATE users SET password = ? WHERE id = ?");
                            if ($upd) {
                                $upd->bind_param('si', $nh, $uid);
                                if ($upd->execute()) $messages[] = 'Password berhasil diubah.';
                                else $errors[] = 'Gagal menyimpan password baru.';
                                $upd->close();
                            } else {
                                $errors[] = 'Gagal mempersiapkan update password.';
                            }
                        }
                    } else {
                        $errors[] = 'User tidak ditemukan.';
                    }
                    if ($stmt) $stmt->close();
                } else {
                    $errors[] = 'Gagal mempersiapkan query.';
                }
            } else {
                $errors[] = 'Ganti password tidak tersedia (mode tanpa DB).';
            }
        }
    }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <title>Profil — HamsterMart</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
  <style>
    :root{--accent:#ff7b38;--bg:#fafafa;--card:#fff;--muted:#f3f3f3;--text:#111}
    *{box-sizing:border-box}
    body{font-family:'Poppins',sans-serif;background:var(--bg);margin:0;padding:28px;display:flex;justify-content:center;color:var(--text)}
    .wrap{width:100%;max-width:980px}
    .card{background:var(--card);padding:20px;border-radius:12px;box-shadow:0 10px 30px rgba(0,0,0,0.06)}
    .grid{display:grid;grid-template-columns:340px 1fr;gap:18px;align-items:start}
    .left{display:flex;flex-direction:column;align-items:center;gap:12px;padding:12px}
    .avatar{width:220px;height:220px;border-radius:50%;object-fit:cover;border:8px solid #fff;box-shadow:0 12px 30px rgba(0,0,0,0.08)}
    .btn{padding:10px 14px;border-radius:10px;border:0;cursor:pointer;font-weight:600}
    .btn.primary{background:var(--accent);color:#fff}
    .btn.ghost{background:#fff;border:1px solid #eee}
    .field{display:flex;gap:10px;align-items:center;margin-top:8px}
    label{min-width:110px;color:#666}
    .value{font-weight:600}
    input[type=text], input[type=password]{padding:8px;border-radius:8px;border:1px solid #e6e6e6;width:100%}
    .messages{margin:8px 0}
    .msg{padding:10px;border-radius:8px;margin-bottom:8px}
    .msg.ok{background:#e8f9ef;border:1px solid #bfead4;color:#08683a}
    .msg.err{background:#fff0f0;border:1px solid #f0b6b6;color:#900}
    .small{font-size:13px;color:#666}
    .role-badge{display:inline-block;padding:6px 8px;border-radius:8px;background:#f2f2f2;font-weight:600}
    @media(max-width:880px){.grid{grid-template-columns:1fr;align-items:center}.left{order:2}}
    .footer-nav{position:fixed;left:0;right:0;bottom:0;height:68px;background:var(--card);display:flex;align-items:center;justify-content:space-around;border-top:1px solid #eee;z-index:50}
    .footer-nav a{display:flex;flex-direction:column;align-items:center;text-decoration:none;color:var(--text);font-size:13px}
  </style>
</head>
<body>
  <div class="wrap">
    <div class="card">
      <?php if (!$logged): ?>
        <div style="text-align:center;padding:28px">
          <h1>Masuk atau Daftar</h1>
          <p class="small">Untuk melihat dan mengedit profil, silakan masuk atau daftar terlebih dahulu.</p>
          <div style="display:flex;gap:12px;justify-content:center;margin-top:14px">
            <a href="login.php" class="btn ghost">Login</a>
            <a href="register.php" class="btn primary">Daftar</a>
          </div>
          <p class="small" style="margin-top:12px">Atau lanjut melihat produk — tapi untuk membeli harus login.</p>
        </div>
      <?php else: ?>
        <div class="grid">
          <div class="left">
            <!-- avatar default only -->
            <img src="<?php echo esc($avatarWeb); ?>" class="avatar" alt="avatar">
          </div>

          <div>
            <div style="display:flex;justify-content:space-between;align-items:center">
              <div>
                <h2 style="margin:0"><?php echo esc($user['name'] ?? 'Pengguna'); ?></h2>
                <div class="small"><?php echo esc($user['email'] ?? ''); ?></div>
              </div>
              <div>
                <span class="role-badge"><?php echo esc($user['role'] ?? 'user'); ?></span>
                <?php if (!empty($user['role']) && $user['role'] === 'admin'): ?>
                  <a class="btn ghost" href="admin.php" style="margin-left:12px">Admin Panel</a>
                <?php endif; ?>
                <a href="logout.php" class="btn primary" style="margin-left:12px">Logout</a>
              </div>
            </div>

            <?php if (!empty($messages)): ?><div class="messages"><?php foreach($messages as $m) echo '<div class="msg ok">'.esc($m).'</div>'; ?></div><?php endif; ?>
            <?php if (!empty($errors)): ?><div class="messages"><?php foreach($errors as $e) echo '<div class="msg err">'.esc($e).'</div>'; ?></div><?php endif; ?>

            <div style="margin-top:12px" class="small">Informasi akun</div>
            <div class="field"><label>Email</label><div class="value"><?php echo esc($user['email'] ?? '-'); ?></div></div>

            <!-- TELEPON: single, rapi, LTR and normalized -->
            <?php
                $rawPhone = isset($user['phone']) ? trim($user['phone']) : '';
                $phoneDisplay = $rawPhone !== '' ? normalize_phone_display($rawPhone) : '';
            ?>
            <?php if ($phoneDisplay === ''): ?>
              <div style="margin-top:8px" class="small">No Telp</div>
              <form method="post" style="display:flex;gap:8px;align-items:center;margin-top:6px">
                <input name="phone" type="text" placeholder="+62..." required>
                <button class="btn primary" name="action" value="update_phone">Simpan</button>
              </form>
            <?php else: ?>
              <div class="field" style="margin-top:8px;align-items:flex-start;">
                <label>No Telp :</label>
                <div class="value" style="direction:ltr; unicode-bidi:isolate;">
                  <?php echo esc($phoneDisplay); ?>
                </div>
              </div>
            <?php endif; ?>
            <!-- END TELEPON -->

            <hr style="margin:18px 0;border:none;border-top:1px solid #f0f0f0">

            <h3 style="margin:0 0 8px">Ganti Password</h3>
            <form method="post" style="display:grid;gap:8px;max-width:420px">
              <input type="password" name="old_password" placeholder="Password lama" required>
              <input type="password" name="new_password" placeholder="Password baru (min 6)" required>
              <input type="password" name="new_password2" placeholder="Konfirmasi password baru" required>
              <button class="btn primary" name="action" value="change_password">Ubah Password</button>
            </form>

          </div>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <!-- footer same as index (unchanged) -->
  <div class="footer-nav">
    <a href="index.php">🏠<span>Beranda</span></a>
    <a href="profile.php">👤<span>Akun</span></a>
  </div>

</body>
</html>
