    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>list anggota</title>
        <style>
            table, th, td {
                border: 1px solid black;
            }
            body {
         background-color: #ffcc00;
        color: #000000; /* agar teks tetap terbaca */
        }
        .btn-rainbow {
            display: inline-block;
            padding: 12px 26px;
            border-radius: 999px;
            color: #000000;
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
        <h1>
            list anggota
        </h1>
        <table>
            <tr>
                <th>id_anggota</th>
                <th>nama_anggota</th>
                <th>jekel</th>
                <th>tanggal_daftar</th>
            </tr>
            <?php
            include("conect.php");

            $sql = "SELECT id_anggota, nama_anggota, jekel, tanggal_daftar FROM murid";
            $result = $conn->query($sql);

            if ($result-> num_rows > 0) {
                while ($row = $result->fetch_assoc()){
                    echo "<tr><td>". $row["id_anggota"]."</td><td>". $row["nama_anggota"]."</td><td>". $row["jekel"]."</td><td>". $row["tanggal_daftar"]."</td></tr>";
                }
            }
            else{
                echo "0 result";
            }

            $conn->close();
            ?>
        </table>
    </body>
    </html>