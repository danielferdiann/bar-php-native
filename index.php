<?php
session_start();
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("location:login.php"); exit();
}
include 'koneksi.php';

// LOGIKA CREATE
if (isset($_POST['simpan'])) {
    $nama     = $_POST['nama'];
    $kategori = $_POST['kategori'];
    $harga    = $_POST['harga'];
    $stok     = $_POST['stok'];
    $desc     = $_POST['deskripsi'];
    $gambar = ""; 
    if ($_FILES['foto']['name'] != "") {
        $nama_file = $_FILES['foto']['name'];
        $source    = $_FILES['foto']['tmp_name'];
        $folder    = './img/';
        $nama_baru = date('dmYHis') . "_" . $nama_file;
        move_uploaded_file($source, $folder . $nama_baru);
        $gambar = $nama_baru;
    }
    $stmt = mysqli_prepare($koneksi, "INSERT INTO produk (nama_menu, harga, stok, kategori, deskripsi, gambar) VALUES (?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "siisss", $nama, $harga, $stok, $kategori, $desc, $gambar);
    mysqli_stmt_execute($stmt);
    header("Location: index.php");
}

// LOGIKA DELETE
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $data = mysqli_fetch_array(mysqli_query($koneksi, "SELECT gambar FROM produk WHERE id = '$id'"));
    if($data['gambar'] != "") { unlink("img/" . $data['gambar']); }
    mysqli_query($koneksi, "DELETE FROM produk WHERE id = '$id'");
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Bartender Panel | Daniel Bar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body { background-color: #121212; color: #eee; font-family: 'Segoe UI', sans-serif; }
        .card { background-color: #1e1e1e; border: 1px solid #333; }
        .form-control, .form-select { background-color: #2c2c2c; border: 1px solid #444; color: #fff; }
        .form-control:focus, .form-select:focus { background-color: #2c2c2c; color: #fff; border-color: #bc13fe; box-shadow: 0 0 5px #bc13fe; }
        .table { color: #ccc; }
        .table-dark { background-color: #000; }
        .btn-purple { background-color: #6f42c1; color: white; }
        .btn-purple:hover { background-color: #59359a; color: white; }
    </style>
</head>
<body class="p-4">

<div class="d-flex justify-content-between align-items-center mb-4 border-bottom border-secondary pb-3">
    <h3 class="fw-bold"><i class="bi bi-cup-straw me-2"></i>DANIEL BAR <span class="text-secondary fs-6">| Manager Area</span></h3>
    <a href="logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
</div>

<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white fw-bold">ADD NEW ITEM</div>
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-2">
                        <label class="small text-secondary">Item Name</label>
                        <input type="text" name="nama" class="form-control" required placeholder="e.g. Jack Daniels, Mix Platter">
                    </div>
                    <div class="mb-2">
                        <label class="small text-secondary">Category</label>
                        <select name="kategori" class="form-select">
                            <optgroup label="--- ALCOHOL ---">
                                <option value="Vodka">Vodka</option>
                                <option value="Rum">Rum</option>
                                <option value="Whisky">Whisky</option>
                                <option value="Gin">Gin</option>
                                <option value="Tequila">Tequila</option>
                                <option value="Wine">Wine</option>
                                <option value="Beer">Beer</option>
                                <option value="Cocktail">Cocktail</option>
                                <option value="Soju">Soju</option>
                            </optgroup>
                            <optgroup label="--- NON ALCOHOL ---">
                                <option value="Mocktail">Mocktail</option>
                                <option value="Juice">Juice</option>
                                <option value="Soft Drink">Soft Drink</option>
                                <option value="Mineral Water">Mineral Water</option>
                            </optgroup>
                            <optgroup label="--- FOOD & SNACKS ---">
                                <option value="Mix Platter">Mix Platter</option>
                                <option value="Snack">Snack Light (Kacang/Chips)</option>
                                <option value="Main Course">Main Course</option>
                            </optgroup>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-6 mb-2">
                            <label class="small text-secondary">Price (IDR)</label>
                            <input type="number" name="harga" class="form-control" required>
                        </div>
                        <div class="col-6 mb-2">
                            <label class="small text-secondary">Stock</label>
                            <input type="number" name="stok" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="small text-secondary">Image</label>
                        <input type="file" name="foto" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="small text-secondary">Description</label>
                        <textarea name="deskripsi" class="form-control" rows="2"></textarea>
                    </div>
                    <button type="submit" name="simpan" class="btn btn-purple w-100 fw-bold">SAVE ITEM</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-body p-0">
                <table class="table table-hover table-dark mb-0 align-middle">
                    <thead>
                        <tr>
                            <th class="ps-3">Img</th>
                            <th>Item Name</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $tampil = mysqli_query($koneksi, "SELECT * FROM produk ORDER BY id DESC");
                        while ($d = mysqli_fetch_array($tampil)) :
                        ?>
                        <tr>
                            <td class="ps-3">
                                <?php if($d['gambar'] != "") { ?>
                                    <img src="img/<?= htmlspecialchars($d['gambar']) ?>" width="50" height="50" style="object-fit:cover; border-radius: 5px;">
                                <?php } ?>
                            </td>
                            <td>
                                <span class="fw-bold"><?= $d['nama_menu'] ?></span>
                                <div class="small text-secondary"><?= $d['deskripsi'] ?></div>
                            </td>
                            <td><span class="badge border border-secondary"><?= $d['kategori'] ?></span></td>
                            <td>Rp <?= number_format($d['harga']) ?></td>
                            <td>
                                <a href="edit.php?id=<?= $d['id'] ?>" class="btn btn-sm btn-warning me-1 text-dark">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <a href="index.php?hapus=<?= $d['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus?')">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

</body>
</html>