<?php include '../includes/auth.php'; ?>
<?php include '../includes/koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?php echo isset($adminTitle) ? $adminTitle . " | Admin" : "Admin Dashboard | TravelKu.APP"; ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../CSS/admin.css">
</head>
<body>
<div class="d-flex w-100" style="min-height: 100vh;">
<?php include 'sidebar.php'; ?>
<main class="main flex-grow-1">
    <!-- TOPBAR -->
    <div class="topbar">
        <div class="brand">TravelKu.APP</div>
        <div class="top-avatar"></div>
    </div>
