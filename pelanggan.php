<?php
session_start();
include 'koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu - Daniel Bar</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;700;900&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Montserrat', sans-serif;
            background-color: #000;
            color: white;
            padding-bottom: 0; /* Footer akan handle padding */
            overflow-x: hidden;
        }
        .bar-header {
            background: linear-gradient(to bottom, rgba(0,0,0,0.6), #000), url('https://images.unsplash.com/photo-1572116469696-31de0f17cc34?ixlib=rb-4.0.3&auto=format&fit=crop&w=1974&q=80');
            background-size: cover;
            background-position: center;
            height: 300px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
        }
        .neon-title {
            font-size: 3rem; font-weight: 900; color: #fff;
            text-shadow: 0 0 10px #bc13fe, 0 0 20px #bc13fe;
            letter-spacing: 3px;
        }
        .cat-card {
            background: #111;
            border: 1px solid #333;
            border-radius: 15px;
            text-align: center;
            padding: 30px 20px;
            cursor: pointer;
            transition: 0.3s;
            height: 100%;
            display: flex; flex-direction: column; align-items: center; justify-content: center;
        }
        .cat-card:hover {
            background: #1a1a1a;
            border-color: #bc13fe;
            box-shadow: 0 0 20px rgba(188, 19, 254, 0.4);
            transform: translateY(-5px);
        }
        .cat-icon { font-size: 3rem; margin-bottom: 15px; color: #bc13fe; }
        .cat-name { font-weight: 800; text-transform: uppercase; letter-spacing: 1px; }

        .card-bar {
            background: #141414;
            border: 1px solid #222;
            border-radius: 15px;
            overflow: hidden;
            transition: 0.3s;
            height: 100%;
        }
        .card-bar:hover {
            transform: translateY(-5px);
            border-color: #00f3ff;
            box-shadow: 0 0 20px rgba(0, 243, 255, 0.2);
        }
        .card-img-top { height: 180px; object-fit: cover; opacity: 0.8; }
        .card-bar:hover .card-img-top { opacity: 1; }
        .price-tag { color: #00f3ff; font-weight: bold; }

        .btn-float-cart {
            position: fixed;
            bottom: 100px; 
            right: 30px;
            background-color: #bc13fe;
            color: white;
            width: 60px; height: 60px;
            border-radius: 50%;
            text-align: center; line-height: 60px; font-size: 24px;
            box-shadow: 0px 0px 15px rgba(188, 19, 254, 0.6);
            z-index: 1000;
            cursor: pointer;
            transition: transform 0.3s;
        }
        .btn-float-cart:hover { transform: scale(1.1); color: white; }
        
        .cart-badge {
            position: absolute; top: -5px; right: -5px;
            background-color: red; color: white;
            font-size: 12px; font-weight: bold;
            padding: 4px 8px; border-radius: 50%;
        }

        .wa-float {
            position: fixed;
            bottom: 30px; /* Paling Bawah */
            right: 30px;
            background-color: #25D366;
            color: white;
            width: 60px; height: 60px;
            border-radius: 50%;
            text-align: center; line-height: 60px;
            font-size: 30px;
            box-shadow: 0px 4px 10px rgba(0,0,0,0.5);
            z-index: 1000;
            transition: transform 0.3s;
        }
        .wa-float:hover { transform: scale(1.1); color: white; }

        .modal-content { background-color: #1e1e1e; color: #eee; border: 1px solid #333; }
        .modal-header, .modal-footer { border-color: #333; }
        .btn-close { filter: invert(1); }

        #menuSection { display: none; animation: fadeIn 0.5s; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }

        .footer-daniel {
            background-color: #000;
            border-top: 1px solid #222;
            color: #fff;
            padding: 50px 0;
            margin-top: 80px;
        }
        .payment-badge {
            background-color: #fff; color: #000;
            font-weight: 800; padding: 5px 12px;
            border-radius: 6px; font-size: 0.9rem;
            letter-spacing: 1px; display: inline-block;
        }
    </style>
</head>
<body>

    <div class="bar-header">
        <h1 class="neon-title">DANIEL BAR</h1>
        <p class="text-white opacity-75">WHAT ARE YOU DRINKING TONIGHT?</p>
        <div class="mt-3 d-flex justify-content-center align-items-center gap-2">
            <span class="badge bg-dark border border-secondary p-2">
                <i class="bi bi-person-circle"></i> <?= isset($_SESSION['nama_pelanggan']) ? $_SESSION['nama_pelanggan'] : 'Guest' ?>
            </span>
            
            <?php if(isset($_SESSION['no_meja'])): ?>
            <span class="badge bg-dark border border-secondary p-2">
                TAB: <?= $_SESSION['no_meja'] ?>
            </span>
            <?php endif; ?>

            <a href="logout.php" class="btn btn-sm btn-danger fw-bold py-1 px-3 ms-2" style="border-radius: 8px;" onclick="return confirm('Yakin ingin keluar dari menu?')">
                <i class="bi bi-box-arrow-right"></i> EXIT
            </a>
        </div>
    </div>

    <div class="container mt-5" style="min-height: 50vh;">
        
        <div id="categorySection">
            <h4 class="text-center mb-4 fw-bold text-secondary">SELECT CATEGORY</h4>
            <div class="row g-3">
                <div class="col-6 col-md-3" onclick="showMenu('Vodka')">
                    <div class="cat-card"><i class="bi bi-droplet cat-icon"></i><div class="cat-name">VODKA</div></div>
                </div>
                <div class="col-6 col-md-3" onclick="showMenu('Whisky')">
                    <div class="cat-card"><i class="bi bi-cup-straw cat-icon"></i><div class="cat-name">WHISKY</div></div>
                </div>
                <div class="col-6 col-md-3" onclick="showMenu('Rum')">
                    <div class="cat-card"><i class="bi bi-tsunami cat-icon"></i><div class="cat-name">RUM</div></div>
                </div>
                <div class="col-6 col-md-3" onclick="showMenu('Gin')">
                    <div class="cat-card"><i class="bi bi-snow cat-icon"></i><div class="cat-name">GIN</div></div>
                </div>
                <div class="col-6 col-md-3" onclick="showMenu('Tequila')">
                    <div class="cat-card"><i class="bi bi-fire cat-icon"></i><div class="cat-name">TEQUILA</div></div>
                </div>
                <div class="col-6 col-md-3" onclick="showMenu('Beer')">
                    <div class="cat-card"><i class="bi bi-cup-fill cat-icon"></i><div class="cat-name">BEER</div></div>
                </div>
                <div class="col-6 col-md-3" onclick="showMenu('Wine')">
                    <div class="cat-card"><i class="bi bi-gem cat-icon"></i><div class="cat-name">WINE</div></div>
                </div>
                <div class="col-6 col-md-3" onclick="showMenu('Soju')">
                    <div class="cat-card"><i class="bi bi-bottle cat-icon"></i><div class="cat-name">SOJU</div></div>
                </div>

                <div class="col-12"><hr class="border-secondary my-3"></div>
                
                <div class="col-6 col-md-4" onclick="showMenu('Soft Drink')">
                    <div class="cat-card"><i class="bi bi-cup cat-icon" style="color:#00f3ff"></i><div class="cat-name">SOFT DRINK</div></div>
                </div>
                <div class="col-6 col-md-4" onclick="showMenu('Juice')">
                    <div class="cat-card"><i class="bi bi-cup-hot cat-icon" style="color:#00f3ff"></i><div class="cat-name">JUICE / WATER</div></div>
                </div>
                <div class="col-12 col-md-4" onclick="showMenu('Snack')">
                    <div class="cat-card"><i class="bi bi-egg-fried cat-icon" style="color:#ffbd00"></i><div class="cat-name">SNACKS & FOOD</div></div>
                </div>
            </div>
        </div>

        <div id="menuSection">
            <div class="d-flex align-items-center mb-4">
                <button class="btn btn-outline-light rounded-circle me-3" onclick="backToCat()">
                    <i class="bi bi-arrow-left"></i>
                </button>
                <h3 class="fw-bold mb-0 text-uppercase" id="selectedCatTitle">CATEGORY NAME</h3>
            </div>

            <div class="row g-4" id="menuContainer">
                <?php
                $query = mysqli_query($koneksi, "SELECT * FROM produk");
                while ($d = mysqli_fetch_array($query)) :
                ?>
                <div class="col-6 col-md-4 col-lg-3 menu-item-card" 
                     data-category="<?= $d['kategori'] ?>"
                     data-category-alt="<?= ($d['kategori']=='Mineral Water') ? 'Juice' : '' ?>"
                     style="display:none;">
                    
                    <div class="card card-bar h-100">
                        <div style="position: relative;">
                            <?php if($d['gambar'] == ""): ?>
                                <div class="bg-dark d-flex align-items-center justify-content-center text-secondary" style="height: 180px;">
                                    <i class="bi bi-image fs-1 opacity-25"></i>
                                </div>
                            <?php else: ?>
                                <img src="img/<?= htmlspecialchars($d['gambar']) ?>" class="card-img-top" alt="Menu">
                            <?php endif; ?>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <h6 class="fw-bold text-white mb-1"><?= $d['nama_menu'] ?></h6>
                            <small class="text-secondary mb-3 flex-grow-1" style="font-size: 11px;"><?= $d['deskripsi'] ?></small>
                            <div class="d-flex justify-content-between align-items-center mt-auto">
                                <div class="price-tag small">Rp <?= number_format($d['harga']/1000) ?>K</div>
                                <button class="btn btn-sm btn-outline-light rounded-pill px-3" 
                                    onclick="addToCart('<?= $d['id'] ?>', '<?= addslashes($d['nama_menu']) ?>', <?= $d['harga'] ?>)">
                                    ADD +
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
            
            <div id="emptyMsg" class="text-center text-secondary mt-5" style="display:none;">
                <h4>Stock Empty for this Category</h4>
            </div>
        </div>

    </div>

    <div class="btn-float-cart" data-bs-toggle="modal" data-bs-target="#cartModal">
        <i class="bi bi-cart-fill"></i>
        <span class="cart-badge" id="cartCount">0</span>
    </div>

    <a href="https://wa.me/6281263575573" target="_blank" class="wa-float">
        <i class="bi bi-whatsapp"></i>
    </a>

    <div class="modal fade" id="cartModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content bg-dark text-white border border-secondary">
                <div class="modal-header border-bottom border-secondary">
                    <h5 class="modal-title fw-bold"><i class="bi bi-receipt"></i> YOUR ORDER</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div id="cartList" class="mb-3">
                        <div class="text-center text-secondary small">Cart is empty</div>
                    </div>
                    
                    <div class="mt-3 pt-3 border-top border-secondary">
                         <div class="mb-2">
                            <label class="small text-secondary">Table Number</label>
                            <input type="text" id="inputMeja" class="form-control form-control-sm bg-dark text-white border-secondary" 
                                   value="<?= isset($_SESSION['no_meja']) ? $_SESSION['no_meja'] : '' ?>" placeholder="No Meja">
                         </div>
                         <div class="mb-2">
                            <label class="small text-secondary">Your Name</label>
                            <input type="text" id="inputNama" class="form-control form-control-sm bg-dark text-white border-secondary" 
                                   value="<?= isset($_SESSION['nama_pelanggan']) ? $_SESSION['nama_pelanggan'] : '' ?>" placeholder="Nama">
                         </div>
                    </div>

                    <div class="d-flex justify-content-between fw-bold fs-5 pt-3 mt-2 border-top border-secondary">
                        <span>TOTAL</span>
                        <span id="cartTotal" class="text-info">Rp 0</span>
                    </div>
                </div>
                <div class="modal-footer border-top border-secondary">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-success rounded-pill w-100 fw-bold" onclick="checkoutWA()">
                        <i class="bi bi-whatsapp"></i> ORDER NOW
                    </button>
                </div>
            </div>
        </div>
    </div>

    <footer class="footer-daniel">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start mb-4 mb-md-0">
                    <h2 class="fw-bold mb-1" style="text-transform: uppercase; letter-spacing: 2px;">
                        DANIEL BAR
                    </h2>
                    <p class="text-secondary mb-3 fst-italic">#teman ceritamu</p>
                    <div class="d-flex align-items-center justify-content-center justify-content-md-start gap-2">
                        <i class="bi bi-whatsapp text-success fs-5"></i>
                        <span class="fw-bold">WA ADMIN : 0812-6357-5573</span>
                    </div>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <p class="text-secondary mb-2" style="font-size: 0.9rem;">Payment yang diterima:</p>
                    <div class="d-flex justify-content-center justify-content-md-end gap-2">
                        <div class="payment-badge">QRIS</div>
                        <div class="payment-badge">CASH</div>
                    </div>
                    <p class="mt-3 text-secondary" style="font-size: 0.8rem; letter-spacing: 2px;">
                        PREMIUM DRINKS & LOUNGE
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        const NOMOR_WA_ADMIN = "6281263575573";
        let keranjang = [];

        // --- 1. LOGIKA KATEGORI MENU ---
        function showMenu(category) {
            document.getElementById('categorySection').style.display = 'none';
            document.getElementById('menuSection').style.display = 'block';
            document.getElementById('selectedCatTitle').innerText = category;
            
            let items = document.querySelectorAll('.menu-item-card');
            let found = 0;

            items.forEach(item => {
                let itemCat = item.getAttribute('data-category');
                let itemAlt = item.getAttribute('data-category-alt');

                if(itemCat === category || itemAlt === category) {
                    item.style.display = 'block';
                    found++;
                } else {
                    item.style.display = 'none';
                }
            });
            document.getElementById('emptyMsg').style.display = (found === 0) ? 'block' : 'none';
        }

        function backToCat() {
            document.getElementById('menuSection').style.display = 'none';
            document.getElementById('categorySection').style.display = 'block';
        }

        function addToCart(id, nama, harga) {
            let ada = keranjang.find(item => item.id === id);
            
            if (ada) {
                ada.qty++;
            } else {
                keranjang.push({ id: id, nama: nama, harga: harga, qty: 1 });
            }
            updateCartUI();
            
            let btnCart = document.querySelector('.btn-float-cart');
            btnCart.style.transform = "scale(1.2)";
            setTimeout(() => btnCart.style.transform = "scale(1)", 200);
        }

        function hapusItem(index) {
            if(keranjang[index].qty > 1) {
                keranjang[index].qty--;
            } else {
                keranjang.splice(index, 1);
            }
            updateCartUI();
        }

        function updateCartUI() {
            let listHtml = '';
            let totalHarga = 0;
            let totalCount = 0;

            if (keranjang.length === 0) {
                listHtml = '<div class="text-center text-secondary small py-3">Cart is empty</div>';
            } else {
                keranjang.forEach((item, index) => {
                    let subtotal = item.harga * item.qty;
                    totalHarga += subtotal;
                    totalCount += item.qty;

                    listHtml += `
                    <div class="d-flex justify-content-between align-items-center mb-2 small border-bottom border-secondary pb-2">
                        <div>
                            <div class="fw-bold text-white">${item.nama}</div>
                            <span class="text-secondary" style="font-size:11px;">${item.qty} x ${formatRupiah(item.harga)}</span>
                        </div>
                        <div class="d-flex align-items-center">
                            <span class="text-info me-3 fw-bold">${formatRupiah(subtotal)}</span>
                            <button class="btn btn-sm btn-danger py-0 px-2 rounded-circle" onclick="hapusItem(${index})">&times;</button>
                        </div>
                    </div>`;
                });
            }

            document.getElementById('cartList').innerHTML = listHtml;
            document.getElementById('cartTotal').innerText = formatRupiah(totalHarga);
            document.getElementById('cartCount').innerText = totalCount;
            
            document.getElementById('cartCount').style.display = (totalCount > 0) ? 'block' : 'none';
        }

        function checkoutWA() {
            if (keranjang.length === 0) {
                alert('Keranjang masih kosong, Bos!');
                return;
            }

            let nama = document.getElementById('inputNama').value;
            let meja = document.getElementById('inputMeja').value;

            if(meja === "") {
                alert('Mohon isi Nomor Meja!');
                return;
            }

            let text = `*ORDER BARU - DANIEL BAR*%0A`;
            text += `---------------------------%0A`;
            text += `Nama: ${nama}%0A`;
            text += `Meja: *${meja}*%0A`;
            text += `---------------------------%0A`;
            
            let grandTotal = 0;
            keranjang.forEach(item => {
                let sub = item.harga * item.qty;
                grandTotal += sub;
                text += `${item.qty}x ${item.nama} = ${formatRupiah(sub)}%0A`;
            });
            
            text += `---------------------------%0A`;
            text += `*TOTAL: ${formatRupiah(grandTotal)}*%0A`;
            text += `---------------------------%0A`;
            text += `Mohon diproses segera. Terima Kasih! 🥂`;

            window.open(`https://wa.me/${NOMOR_WA_ADMIN}?text=${text}`, '_blank');
        }

        function formatRupiah(angka) {
            return 'Rp ' + new Intl.NumberFormat('id-ID').format(angka);
        }
        
        updateCartUI();
    </script>
</body>
</html>