<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enter Daniel Bar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;700;900&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Montserrat', sans-serif;
            background-color: #000;
            background-image: url('https://images.unsplash.com/photo-1572116469696-31de0f17cc34?q=80&w=1974&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .overlay {
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.75); /* Gelapkan background */
        }
        .login-card {
            position: relative;
            background: rgba(20, 20, 20, 0.9);
            border: 1px solid #333;
            border-radius: 15px;
            padding: 40px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 0 40px rgba(138, 43, 226, 0.2); /* Glow Ungu */
            color: white;
        }
        .neon-text {
            color: #fff;
            text-shadow: 0 0 5px #fff, 0 0 10px #fff, 0 0 20px #bc13fe, 0 0 30px #bc13fe;
            font-weight: 900;
            letter-spacing: 2px;
            text-transform: uppercase;
        }
        .form-control {
            background: #111;
            border: 1px solid #333;
            color: #fff;
            border-radius: 8px;
        }
        .form-control:focus {
            background: #111;
            color: #fff;
            border-color: #bc13fe;
            box-shadow: 0 0 10px rgba(188, 19, 254, 0.3);
        }
        .nav-pills .nav-link { color: #888; border-radius: 50px; }
        .nav-pills .nav-link.active {
            background-color: #bc13fe;
            color: white;
            box-shadow: 0 0 15px rgba(188, 19, 254, 0.6);
        }
        .btn-neon {
            background: linear-gradient(45deg, #bc13fe, #4c11fa);
            border: none;
            color: white;
            width: 100%;
            padding: 12px;
            font-weight: bold;
            border-radius: 50px;
            margin-top: 20px;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: 0.3s;
        }
        .btn-neon:hover {
            box-shadow: 0 0 20px rgba(188, 19, 254, 0.8);
            transform: scale(1.02);
        }
    </style>
</head>
<body>

<div class="overlay"></div>

<div class="login-card text-center">
    <h2 class="neon-text mb-2">DANIEL BAR</h2>
    <p class="text-secondary small mb-4">Exclusive Lounge & Bar</p>

    <ul class="nav nav-pills nav-fill mb-4" id="pills-tab" role="tablist">
        <li class="nav-item"><button class="nav-link active" data-bs-toggle="pill" data-bs-target="#pills-guest">GUEST LIST</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#pills-admin">BARTENDER</button></li>
    </ul>

    <div class="tab-content">
        <div class="tab-pane fade show active" id="pills-guest">
            <form action="cek_login.php" method="POST">
                <input type="hidden" name="tipe_login" value="pelanggan">
                <div class="mb-3 text-start">
                    <label class="small text-secondary">Your Name</label>
                    <input type="text" name="nama_pelanggan" class="form-control" placeholder="Mr. Wick" required>
                </div>
                <div class="mb-3 text-start">
                    <label class="small text-secondary">Table Number / VIP Room</label>
                    <input type="text" name="no_meja" class="form-control" placeholder="VIP 1">
                </div>
                <button type="submit" class="btn-neon">ENTER THE BAR</button>
            </form>
        </div>

        <div class="tab-pane fade" id="pills-admin">
            <form action="cek_login.php" method="POST">
                <input type="hidden" name="tipe_login" value="admin">
                <div class="mb-3 text-start">
                    <label class="small text-secondary">Username</label>
                    <input type="text" name="username" class="form-control">
                </div>
                <div class="mb-3 text-start">
                    <label class="small text-secondary">Password</label>
                    <input type="password" name="password" class="form-control">
                </div>
                <button type="submit" class="btn-neon">ACCESS DASHBOARD</button>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>