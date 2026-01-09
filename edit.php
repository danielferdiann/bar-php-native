<?php
session_start();
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("location:login.php"); exit();
}
include 'koneksi.php';

$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM produk WHERE id='$id'");
$data = mysqli_fetch_array($query);

if (isset($_POST['update'])) {
    $id_produk = $_POST['id'];
    $nama      = $_POST['nama'];
    $kategori  = $_POST['kategori'];
    $harga     = $_POST['harga'];
    $stok      = $_POST['stok'];
    $desc      = $_POST['deskripsi'];
    $foto_lama = $_POST['foto_lama'];

    if ($_FILES['foto']['name'] != "") {
        $nama_file = $_FILES['foto']['name'];
        $source    = $_FILES['foto']['tmp_name'];
        $folder    = './img/';
        $nama_baru = date('dmYHis') . "_" . $nama_file;
        move_uploaded_file($source, $folder . $nama_baru);
        $gambar = $nama_baru; 
    } else {
        $gambar = $foto_lama;
    }

    $stmt = mysqli_prepare($koneksi, "UPDATE produk SET nama_menu=?, kategori=?, harga=?, stok=?, deskripsi=?, gambar=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, "ssiisss", $nama, $kategori, $harga, $stok, $desc, $gambar, $id_produk);
    mysqli_stmt_execute($stmt);

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Menu | Daniel Bar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #121212; color: #eee; font-family: 'Segoe UI', sans-serif; display: flex; align-items: center; justify-content: center; min-height: 100vh; }
        .card { background-color: #1e1e1e; border: 1px solid #333; width: 100%; max-width: 600px; }
        .form-control, .form-select { background-color: #2c2c2c; border: 1px solid #444; color: #fff; }
        .form-control:focus, .form-select:focus { background-color: #2c2c2c; color: #fff; border-color: #bc13fe; box-shadow: 0 0 5px #bc13fe; }
        .btn-purple { background-color: #6f42c1; color: white; }
        .btn-purple:hover { background-color: #59359a; color: white; }
        label { margin-bottom: 5px; color: #aaa; font-size: 0.9rem; }
    </style>
</head>
<body>

<div class="container">
    <div class="card shadow-lg mx-auto">
        <div class="card-header bg-dark text-white fw-bold d-flex justify-content-between align-items-center">
            <span>EDIT MENU ITEM</span>
            <a href="index.php" class="btn btn-sm btn-outline-light">Back</a>
        </div>
        <div class="card-body p-4">
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?= $data['id'] ?>">
                <input type="hidden" name="foto_lama" value="<?= $data['gambar'] ?>">

                <div class="mb-3">
                    <label>Item Name</label>
                    <input type="text" name="nama" class="form-control" value="<?= $data['nama_menu'] ?>" required>
                </div>

                <div class="mb-3">
                    <label>Category</label>
                    <select name="kategori" class="form-select">
                        <option value="<?= $data['kategori'] ?>" selected hidden><?= $data['kategori'] ?> (Current)</option>
                        <optgroup label="--- ALCOHOL ---">
                            <option value="Vodka">Vodka</option>
                            <option value="Rum">Rum</option>
                            <option value="Whisky">Whisky</option>
                            <option value="Gin">Gin</option>
                            <option value="Tequila">Tequila</option>
                            <option value="Wine">Wine</option>
                            <option value="Beer">Beer</option>
                            <option value="Soju">Soju</option>
                        </optgroup>
                        <optgroup label="--- NON & FOOD ---">
                            <option value="Mocktail">Mocktail</option>
                            <option value="Juice">Juice</option>
                            <option value="Soft Drink">Soft Drink</option>
                            <option value="Mineral Water">Mineral Water</option>
                            <option value="Mix Platter">Mix Platter</option>
                            <option value="Snack">Snack</option>
                        </optgroup>
                    </select>
                </div>

                <div class="row">
                    <div class="col-6 mb-3">
                        <label>Price (IDR)</label>
                        <input type="number" name="harga" class="form-control" value="<?= $data['harga'] ?>" required>
                    </div>
                    <div class="col-6 mb-3">
                        <label>Stock</label>
                        <input type="number" name="stok" class="form-control" value="<?= $data['stok'] ?>" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label>Description</label>
                    <textarea name="deskripsi" class="form-control" rows="2"><?= $data['deskripsi'] ?></textarea>
                </div>

                <div class="mb-4">
                    <label>Image (Leave empty if not changing)</label>
                    <div class="d-flex align-items-center gap-3">
                        <?php if($data['gambar'] != ""): ?>
                            <img src="img/<?= $data['gambar'] ?>" width="60" height="60" style="object-fit:cover; border-radius:5px; border:1px solid #555;">
                        <?php endif; ?>
                        <input type="file" name="foto" class="form-control">
                    </div>
                </div>

                <button type="submit" name="update" class="btn btn-purple w-100 fw-bold py-2">UPDATE MENU</button>
            </form>
        </div>
    </div>
</div>

</body>
</html>