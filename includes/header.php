<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . " - TravelKu.APP" : "TravelKu.APP - Temukan Petualangan Berikutnya"; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../CSS/footer.css">
    <?php if (isset($extraStyles)) echo $extraStyles; ?>
</head>
<body>
    <!-- Header -->
    <nav class="navbar navbar-expand-lg bg-white shadow-sm px-5 py-3 sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold fst-italic" href="index.php">TravelKu.APP</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-end" id="mainNavbar">
                <ul class="navbar-nav gap-lg-4">
                    <li class="nav-item"><a class="nav-link <?php echo ($currentPage == 'home') ? 'active fw-semibold text-primary' : ''; ?>" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link <?php echo ($currentPage == 'packages') ? 'active fw-semibold text-primary' : ''; ?>" href="travelpackage.php">Travel Packages</a></li>
                    <li class="nav-item"><a class="nav-link <?php echo ($currentPage == 'mybook') ? 'active fw-semibold text-primary' : ''; ?>" href="mybook.php">My Bookings</a></li>
                    <li class="nav-item"><a class="nav-link <?php echo ($currentPage == 'about') ? 'active fw-semibold text-primary' : ''; ?>" href="aboutus.php">About Us</a></li>
                    <li class="nav-item"><a class="nav-link <?php echo ($currentPage == 'mitra') ? 'active fw-semibold text-primary' : ''; ?>" href="daftarmitra.php">Gabung Mitra</a></li>
                </ul>
            </div>
        </div>
    </nav>
