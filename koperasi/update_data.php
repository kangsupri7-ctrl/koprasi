<html>
    <head>
        <link rel="stylesheet" href="random_style.css">
        <title>update data anggota</title>
    </head>
    <body>
        <h1>update data anggota</h1>
        <?php
        $id = $_GET["id"];
        include ('conect.php');

        $sql = 'SELECT nama_anggota, jekel FROM murid WHERE id_anggota = '.$id;
        $result = $conn->query ($sql);
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
        } else {
            echo "0 results";
        }

        $conn->close();
        ?>
        <form action="update_db.php" method = 'post'>
            <input type="hidden" name="id" value="<?php echo $id;?>"><br>
            nama: <input type="text" name="name" value="<?php echo $row['nama_anggota'];?>"><br>
            jenis kelamin: 
            <select name="jekel" id="jekel">
                <option value="laki-laki">laki - laki</option>
                <option value="perempuan">perempuan</option>
                <option value="bot">bot</option>
            </select>
            <br>
            <input type="submit" class="btn-rainbow" class="tombol-putar">
        </form>
    </body>
</html>