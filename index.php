<?php
include_once("config.php");

session_start();

if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}

$result = mysqli_query($mysqli, "SELECT * FROM barangmainan");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Senarai Barangan Kedai Dulu-Dulu</title>
    <a href="logout.php">Logout</a>
</head>

<body>

<center>

<h2>SENARAI BARANGAN DAN HARGA</h2>

<fieldset>

<table width="80%" border="1" cellspacing="0" cellpadding="5">

<tr bgcolor="#CCCCCC">
    <th>Bil.</th>
    <th>Nama Produk</th>
    <th>Harga</th>
    <th>Tindakan</th>
</tr>

<?php
$no = 1;

while($res = mysqli_fetch_assoc($result))
{
    echo "<tr>";
    echo "<td>".$no."</td>";
    echo "<td>".$res['nama']."</td>";
    echo "<td>".$res['HARGA']."</td>";
    echo "<td>
            <a href='delete.php?id=".$res['Bil']."' onclick=\"return confirm('Adakah anda pasti?')\">
                Hapus
            </a>
          </td>";
    echo "</tr>";

    $no++;
}
?>

</table>

<br><br>

<a href="add.php">Daftar Barang Baru</a>

</fieldset>

</center>

</body>
</html>