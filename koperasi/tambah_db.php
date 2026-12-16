<html>
    <head>
        <title>tambah anggota</title>
        <style>
        .tombol-putar {
        display: inline-block; /* Wajib agar tag <a> bisa diputar */
        padding: 12px 24px;
        background-color: #007bff;
        color: white;
        text-decoration: none;
        border-radius: 6px;
        font-family: sans-serif;
        
        /* Mengatur kehalusan animasi */
        transition: transform 0.4s ease;
        }

        /* Efek saat diklik */
        .tombol-putar:active {
        transform: rotate(360deg);
        }       


        </style>
    </head>
    <body>
        <?php
        include("conect.php");
        $sql="insert into murid (nama_anggota, jekel) values ('".$_POST['name']."','".$_POST['jekel']."')";

        if (mysqli_query($conn, $sql)) {
            echo "<p>anggota baru berhasil di tambahkan </p>";
        } else {
            echo "error: " . $sql . "<br>" . mysqli_error($conn);
        }

        mysqli_close($conn);
        ?>
        <br>
        <a href="index.php" class="tombol-putar">home</a>
    </body>
</html>