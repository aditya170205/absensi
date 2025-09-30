<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="assets/style.css">
</head>

<body>
    <?php
    // Selalu muncul pada halaman yang sedang active
    $currentPage = basename($_SERVER['PHP_SELF']);
    ?>

    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-fingerprint"></i> Sistem Absensi RFID
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link <?= ($currentPage == 'index.php') ? 'active' : ''; ?>" aria-current="page" href="index.php">
                            <i class="fas fa-home"></i> Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($currentPage == 'karyawan.php') ? 'active' : ''; ?>" href="karyawan.php">
                            <i class="fas fa-users"></i> Daftar Karyawan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($currentPage == 'scan.php') ? 'active' : ''; ?>" href="scan.php">
                            <i class="fas fa-credit-card"></i> Scan Kartu
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($currentPage == 'data_absensi.php') ? 'active' : ''; ?>" href="data_absensi.php">
                            <i class="fas fa-clipboard-list"></i> Data Absensi
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($currentPage == 'rekap.php') ? 'active' : ''; ?>" href="rekap.php">
                            <i class="fas fa-chart-bar"></i> Rekapitulasi
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</body>

</html>