<?php
session_start();
include '../db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $menu_id = $_POST['menu_id'];
    $name = $_POST['name'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];

    $item_array = array(
        'menu_id' => $menu_id,
        'name' => $name,
        'price' => $price,
        'quantity' => $quantity
    );

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = array();
    }

    $found = false;
    foreach ($_SESSION['cart'] as $key => $item) {
        if ($item['menu_id'] == $menu_id) {
            $_SESSION['cart'][$key]['quantity'] += $quantity;
            $found = true;
            break;
        }
    }

    if (!$found) {
        $_SESSION['cart'][] = $item_array;
    }

    header("Location: order.php");
    exit();
}

if (isset($_GET['remove'])) {
    $menu_id = $_GET['remove'];
    foreach ($_SESSION['cart'] as $key => $item) {
        if ($item['menu_id'] == $menu_id) {
            unset($_SESSION['cart'][$key]);
            $_SESSION['cart'] = array_values($_SESSION['cart']);
            break;
        }
    }
    header("Location: order.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['checkout'])) {
    if (isset($_SESSION['cart']) && count($_SESSION['cart']) > 0) {
        $total_price = 0;
        foreach ($_SESSION['cart'] as $item) {
            $total_price += $item['price'] * $item['quantity'];
        }

        $table_id = $_POST['table_id'];
        $query = "INSERT INTO orders (table_id, total_price, created_at) VALUES ('$table_id', '$total_price', NOW())";
        mysqli_query($conn, $query);
        $order_id = mysqli_insert_id($conn);

        foreach ($_SESSION['cart'] as $item) {
            $menu_id = $item['menu_id'];
            $quantity = $item['quantity'];
            $query_detail = "INSERT INTO order_items (order_id, menu_id, quantity) 
                             VALUES ('$order_id', '$menu_id', '$quantity')";
            mysqli_query($conn, $query_detail);
        }

        unset($_SESSION['cart']);
        $success_message = "Pemesanan berhasil disimpan!";
        $last_order_id = $order_id;
    }
}

// Ambil data menu
$menuQuery = "SELECT * FROM menu ORDER BY name ASC";
$menuResult = mysqli_query($conn, $menuQuery);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Order Menu</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <a class="navbar-brand" href="#">Kasir</a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" 
        aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav mr-auto">
            <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
            <li class="nav-item"><a class="nav-link" href="menu_crud.php">Kelola Menu</a></li>
            <li class="nav-item"><a class="nav-link" href="orders.php">Pesanan</a></li>
            <li class="nav-item"><a class="nav-link" href="order.php">Pesan</a></li>
        </ul>
        <a class="btn btn-outline-light" href="logout.php">Logout</a>
    </div>
</nav>

<div class="container mt-4">
    <h2 class="mb-3">Pilih Menu</h2>

    <form method="POST">
    <div class="form-group w-25">
    </div>

        <div class="row">
       <?php while ($menu = mysqli_fetch_assoc($menuResult)) : ?>
        <div class="col-md-3 mb-3">
         <div class="card h-100">

            <div class="card-body text-center">
                <h5 class="card-title"><?= htmlspecialchars($menu['name']) ?></h5>
                <p class="card-text">Rp <?= number_format($menu['price'], 0, ',', '.') ?></p>
                <form method="POST">
                    <input type="hidden" name="menu_id" value="<?= $menu['id'] ?>">
                    <input type="hidden" name="name" value="<?= htmlspecialchars($menu['name']) ?>">
                    <input type="hidden" name="price" value="<?= $menu['price'] ?>">
                    <input type="number" name="quantity" value="1" min="1" class="form-control mb-2" required>
                    <button type="submit" name="add_to_cart" class="btn btn-primary w-100">Tambah</button>
                </form>
             </div>
          </div>
       </div>
       <?php endwhile; ?>

        </div>
    </form>

    <h3 class="mt-4">Keranjang</h3>
    <?php if (!empty($_SESSION['cart'])) : ?>
        <table class="table">
            <thead>
                <tr>
                    <th>Menu</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                    <th>Total</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $grand_total = 0;
                foreach ($_SESSION['cart'] as $item) :
                    $item_total = $item['price'] * $item['quantity'];
                    $grand_total += $item_total;
                ?>
                    <tr>
                        <td><?= htmlspecialchars($item['name']) ?></td>
                        <td>Rp <?= number_format($item['price'], 0, ',', '.') ?></td>
                        <td><?= $item['quantity'] ?></td>
                        <td>Rp <?= number_format($item_total, 0, ',', '.') ?></td>
                        <td>
                            <a href="?remove=<?= $item['menu_id'] ?>" class="btn btn-danger btn-sm">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <tr>
                    <td colspan="3"><strong>Total</strong></td>
                    <td colspan="2"><strong>Rp <?= number_format($grand_total, 0, ',', '.') ?></strong></td>
                </tr>
            </tbody>
        </table>

        <form method="POST">
            <input type="hidden" name="table_id" value="<?= isset($_POST['table_id']) ? $_POST['table_id'] : '' ?>">
            <button type="submit" name="checkout" class="btn btn-success">Checkout</button>
        </form>
    <?php else : ?>
        <p>Keranjang kosong.</p>
    <?php endif; ?>

    <?php if (isset($success_message)) : ?>
        <div class="alert alert-success mt-3"><?= $success_message ?></div>
        <?php if (isset($last_order_id)) : ?>
            <a href="generate_pdfstruk.php?id=<?= $last_order_id ?>" class="btn btn-primary mt-2" target="_blank">Cetak Struk</a>
        <?php endif; ?>
    <?php endif; ?>
</div>

</body>
</html>
