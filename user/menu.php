<?php
ini_set('session.cookie_path', '/');
session_start();

include '../db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$table_id = isset($_GET['table']) ? intval($_GET['table']) : 0;

if ($table_id === 0) {
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <title>Pilih Meja</title>
        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
        <style>
            body, html {
                height: 100%;
                margin: 0;
                background: #f8f9fa;
                display: flex;
                align-items: center;
                justify-content: center;
            }
            .card {
                padding: 2rem;
                border-radius: 1rem;
                box-shadow: 0 0 20px rgba(0,0,0,0.1);
                width: 100%;
                max-width: 400px;
            }
            .card {
               display: flex;
               flex-direction: column;
            }

            .card-body {
              flex: 1;
              display: flex;
              flex-direction: column;
              justify-content: space-between;
            }
           .card-text.description {
              margin-bottom: 1rem;
           }

        </style>
    </head>
    <body>
        <div class="card text-center">
            <h4 class="mb-4">Pilih Meja</h4>
            <form method="get">
                <div class="form-group">
                    <select name="table" class="form-control form-control-lg" required>
                        <option value="" disabled selected>-- Pilih Meja --</option>
                        <?php for ($i = 1; $i <= 10; $i++) {
                            echo "<option value=\"$i\">Meja $i</option>";
                        } ?>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary btn-block btn-lg">Lihat Menu</button>
            </form>
        </div>
    </body>
    </html>
    <?php
    exit;
}

$menus = $conn->query("SELECT * FROM menu");
$pending_order = $conn->query("SELECT id FROM orders WHERE table_id = $table_id AND status = 'pending' LIMIT 1")->fetch_assoc();
$order_id = $pending_order['id'] ?? null;
?>
<!DOCTYPE html>
<html>
<head>
    <title>Menu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .card img:hover {
            transform: scale(1.05);
            transition: transform 0.3s ease;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="../index.php">Dawn & Dine</a>
   <div class="collapse navbar-collapse">
  <ul class="navbar-nav me-auto">
    <li class="nav-item"><a class="nav-link" href="menu.php">Pesan</a></li>
    <li class="nav-item"><a class="nav-link" href="order_status.php">Lihat Order</a></li>
  </ul>

  <div class="d-flex ms-auto align-items-center">
    <span class="navbar-text text-light me-3"><?= $_SESSION['username'] ?></span>
    <a href="../logout.php" class="btn btn-outline-light">Logout</a>
  </div>
</div>

    </div>
  </div>
</nav>

<nav class="navbar navbar-light bg-light justify-content-between">
    <span class="navbar-brand mb-0 h1">Menu Meja #<?= $table_id ?></span>
    <a href="cart.php?table=<?= $table_id ?>" class="btn btn-outline-primary">🛒 Lihat Keranjang</a>
</nav>

<div class="container mt-4">
    <?php if (isset($_GET['success']) && $_GET['success'] == 1): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            Item berhasil ditambahkan ke keranjang!
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="row">
    <?php while ($row = $menus->fetch_assoc()): ?>
        <div class="col-6 col-md-4 col-lg-3 d-flex">
            <div class="card mb-4 h-100 shadow-sm" style="width: 100%; max-width: 400px;">
                <div style="height: 280px; background-color: #fff; display: flex; align-items: center; justify-content: center;">
                    <img src="<?= $row['image'] ?>" alt="<?= $row['name'] ?>" style="max-height: 100%; max-width: 100%; object-fit: contain;">
                </div>
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title"><?= $row['name'] ?></h5>
                    <p class="card-text description"><?= $row['description'] ?></p>

                    <p class="card-text fw-bold mt-auto">Rp <?= number_format($row['price'], 0, ',', '.') ?></p>
                    <form method="post" action="place_order.php">
                        <input type="hidden" name="menu_id" value="<?= $row['id'] ?>">
                        <input type="hidden" name="table_id" value="<?= $table_id ?>">
                        <button type="submit" name="order" class="btn btn-success btn-block mt-2">Tambah ke Keranjang</button>
                    </form>
                </div>
            </div>
        </div>
    <?php endwhile; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
