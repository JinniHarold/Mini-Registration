<?php
session_start();

$user_id = $_GET['user'] ?? null;

if (!isset($_SESSION['user_id']) || $_SESSION['user_id'] != $user_id) {
    header("Location: index.php");
    exit();
}

$users = $_SESSION['users'] ?? [];

if (!isset($users[$user_id])) {
    echo "User not found.";
    exit();
}

$user = $users[$user_id];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Welcome, <?= htmlspecialchars($user['name']) ?></h4>
                </div>
                <div class="card-body">
                    <p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>
                    <p><strong>User ID:</strong> <?= $user_id ?></p>

                    <a href="index.php?logout=true" class="btn btn-danger">Logout</a>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
