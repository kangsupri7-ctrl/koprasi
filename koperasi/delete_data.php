<html>
    <head>
        <link rel="stylesheet" href="random_style.css">
        <title>delete data anggota</title>
    </head>
    <body>
        <?php
        include("conect.php");
        $sql="DELETE FROM murid WHERE id_anggota = ".$_POST['id'];

        if (mysqli_query($conn, $sql)) {
            echo "<span>anggota berhasil di hapus</span>";
        } else {
            echo "error: " . $sql . "<br>" . mysqli_error($conn);
        }

        mysqli_close($conn);
        ?>
        <br>
        <a href="index.php" class="tombol-putar">home</a>
    </body>
</html>