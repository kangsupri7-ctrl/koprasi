<html>
    <head>
        <title>tambah_anggota</title>
        <style>
            body {
         background-color: #4cff43;
        color: #003cff; /* agar teks tetap terbaca */
        }
        .btn-rainbow {
            display: inline-block;
            padding: 12px 26px;
            border-radius: 999px;
            color: #003cff;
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
        span {
        font-size: 30px; /* ukuran tetap */
        }

        </style>
    </head>
    <body>
        <form action="tambah_db.php" method="post">
            <span>nama:</span> <input type="text" name="name"><br>
            <span>jenis kelamin:</span> 
            <select name="jekel" id="jekel">
                <option value="laki-laki">laki - laki</option>
                <option value="perempuan">perempuan</option>
                <option value="bot">bot</option>
            </select>
            <br>
            <br>
            <input type="submit" class="btn-rainbow">
        </form>
    </body>
</html>