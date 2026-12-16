<html>
    <head>
        <link rel="stylesheet" href="random_style.css">
        <title>update data anggota</title>
    </head>
    <body>
        <?php
        include("conect.php");
        $sql="UPDATE murid SET nama_anggota='".$_POST['name']."' , jekel='".$_POST['jekel']."' WHERE id_anggota = ".$_POST['id'];

        if (mysqli_query($conn, $sql)) {
            echo "<h1>berhasil</h1>  <span>anggota berhasil di update</span>";
        } else {
            echo "error: " . $sql . "<br>" . mysqli_error($conn);
        }

        mysqli_close($conn);
        ?>
        <br>
        <br>
        <a href="index.php" class="btn-rainbow">home</a>
    </body>
</html>