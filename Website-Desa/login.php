<?php
require_once 'config/database.php';

// Aktifkan error reporting penuh untuk debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

if(session_status() === PHP_SESSION_NONE) session_start();

$err = '';
$debug = '';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $debug .= "Input username: " . htmlspecialchars($username) . "<br>";

    if ($username && $password) {
        $stmt = $conn->prepare("SELECT id, username, password_hash FROM admin WHERE username=? LIMIT 1");
        if(!$stmt){
            die("Query gagal: ".$conn->error);
        }

        $stmt->bind_param('s', $username);
        $stmt->execute();
        $result = $stmt->get_result();

        $res = $result->fetch_assoc();

        $debug .= "Query result: " . print_r($res, true) . "<br>";

        if($res){
            $password_verify = password_verify($password, $res['password_hash']);
            $debug .= "Password verify result: " . ($password_verify ? 'true' : 'false') . "<br>";

            if($password_verify){
                session_regenerate_id(true);
                $_SESSION['admin_id'] = $res['id'];
                $_SESSION['admin_user'] = $res['username'];
                header('Location: admin/admin_dashboard.php');
                exit;
            } else {
                $err = 'Username atau password salah!';
            }
        } else {
            $err = 'Username atau password salah!';
        }
    } else {
        $err = 'Username dan password wajib diisi!';
    }
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center" style="min-height:100vh">
<div class="container">
<div class="row justify-content-center">
<div class="col-md-6">
<div class="card shadow-sm">
<div class="card-body p-4">
<h1 class="h4 mb-3 text-center">Login Admin</h1>

<?php if($err): ?>
<div class="alert alert-danger"><?= htmlspecialchars($err) ?></div>
<?php endif; ?>

<?php if($debug): ?>
<div class="alert alert-info"><strong>Debug Info:</strong><br><?= $debug ?></div>
<?php endif; ?>

<form method="post">
<div class="mb-3">
    <label class="form-label">Username</label>
    <input name="username" class="form-control" required value="<?= htmlspecialchars($username ?? '') ?>">
</div>
<div class="mb-3">
    <label class="form-label">Password</label>
    <input type="password" name="password" class="form-control" required>
</div>
<button class="btn btn-primary w-100">Masuk</button>
</form>
</div>
</div>
</div>
</div>
</div>
</body>
</html>
