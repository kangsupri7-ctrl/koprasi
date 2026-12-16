<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>koperasi</title>
    <style>
        .hihu{
            
        }
        body {
         background-color: #000000;
        color: #ffffff; /* agar teks tetap terbaca */
        }
        .btn-rainbow {
            display: inline-block;
            padding: 12px 26px;
            border-radius: 999px;
            color: #ffffff;
            font-weight: 600;
            text-decoration: none;
            background: linear-gradient(90deg, #ff5f6d, #ffc371, #47c9e5, #9b5de5);
            background-size: 300% 100%;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            animation: jalan-warna 5s ease infinite;
            }

            .btn-rainbow:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 24px rgba(0, 0, 0, 0.2);
            }

            @keyframes jalan-warna {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
            }
            h1 {
        font-size: 100px; /* ukuran tetap */
        }


    </style>
</head>
<body>
    <h1>WEB koperasi</h1>
    <p>pilih menu yang ingin anda kunjungi</p>
    <a href="list_anggota.php" class="btn-rainbow">list anggota</a>
    <br>
    <br>
    <a href="tambah_anggota.php" class="btn-rainbow">tambah anggota</a>
    <br>
    <br>
    <a href="update_anggota.php" class="btn-rainbow">update anggota</a>
    <br>
    <br>
    <a href="delete_anggota.php" class="btn-rainbow">hapus anggota</a>
</body>
</html>