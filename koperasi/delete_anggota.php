<!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="random_style.css">
        <title>delete anggota</title>
        <style>
            table, th, td {
                border: 1px solid black;
            }
        </style>
    </head>
    <body>
        <h1>
            Delete anggota
        </h1>
        <table>
            <tr>
                <th>id_anggota</th>
                <th>nama_anggota</th>
                <th>jekel</th>
                <th>tanggal_daftar</th>
                <th>delete</th>
            </tr>
            <?php
            include("conect.php");

            $sql = "SELECT id_anggota, nama_anggota, jekel, tanggal_daftar FROM murid";
            $result = $conn->query($sql);

            if ($result-> num_rows > 0) {
                while ($row = $result->fetch_assoc()){
                    echo "<tr><td>". $row["id_anggota"]."</td><td>". $row["nama_anggota"]."</td><td>". $row["jekel"]."</td><td>". $row["tanggal_daftar"]."</td><td><form action='delete_data.php' method='post'><input type='hidden' name='id' value='".$row["id_anggota"]."'><input type='submit' value=delete class='btn-rainbow'></form></td></tr>";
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