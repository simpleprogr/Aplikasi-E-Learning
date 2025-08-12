<style type='text/css'>
  .ganti {
    padding: 5px 15px;
    background-image: url("images/ganti.png");
    background-size: 30px;
    background-position: 0px 0px;
    background-repeat: no-repeat;
  }

  .simpan {
    padding: 5px 32px;
    background-image: url("images/simpan.png");
    background-size: 30px;
    background-position: 16px 0px;
    background-repeat: no-repeat;
  }

  .hapus {
    padding: 5px 15px;
    background-image: url("images/hapus.png");
    background-size: 30px;
    background-position: 0px 0px;
    background-repeat: no-repeat;
  }

  .cetak {
    padding: 5px 15px;
    background-image: url("images/cetak.png");
    background-size: 30px;
    background-position: 0px 0px;
    background-repeat: no-repeat;
  }

  .cari {
    padding: 5px 15px;
    background-image: url("images/cari.png");
    background-size: 30px;
    background-position: 0px 0px;
    background-repeat: no-repeat;
  }
</style>
<?php
error_reporting(0);
if ($_POST['ok'] == ' ') {
  $a = $_POST['id_guru'];
  $b = $_POST['nip'];
  $c = $_POST['nama'];
  $d = $_POST['jabatan'];
  $e = $_POST['no_hp'];
  $f = $_POST['jenis_kelamin'];
  $t = $_POST['ok'];
  $kr = $_POST['kr'];
  if ($t == true) {
    include "sambung.php";
    $query = "update guru set nip = '$b', nama = '$c', jabatan = '$d' , no_hp = '$e' , jenis_kelamin = '$f' where id_guru ='" . $a . "' ";
    $result = mysqli_query($link, $query) or die('Error query:  ' . $query);
    echo "<script language=\"Javascript\">\n";
    echo "window.alert('Data Telah Di Ganti');";
    echo "</script>";
    include "guru.php";
    exit(0);
  }
}
include "atas.php";
include "sambung.php";
echo "<hr><font size=4px>GURU</font>";
$a = $_GET['id_guru'];
$query = mysqli_query($link, "select * from guru where id_guru ='$a'");
$jmlh = mysqli_fetch_array($query);
echo "<br><form action=guru_ganti.php method=POST enctype=multipart/form-data>";
echo "<table border=0>		
	<tr>
		<td><font face='Trebuchet MS'>ID&nbsp;GURU</font></td>
		<td>&nbsp;</td>
		<td><input type=text name=id_guru style='font-family:Trebuchet MS;width:102px;' value='$jmlh[0]'><input type=submit name=ok class='simpan' value=' '></td>
	</tr>	
	<tr>
		<td><font face='Trebuchet MS'>NIP</font></td>
		<td>&nbsp;</td>
		<td><input type=text name=nip style='font-family:Trebuchet MS;width:180px;' value='$jmlh[1]'></td>
	</tr>
	<tr>
		<td><font face='Trebuchet MS'>NAMA</font></td>
		<td>&nbsp;</td>
		<td><input type=text name=nama style='font-family:Trebuchet MS;width:180px;' value='$jmlh[2]'></td>
	</tr>
	<tr>
		<td><font face='Trebuchet MS'>JABATAN</font></td>
		<td>&nbsp;</td>
		<td><input type=text name=jabatan style='font-family:Trebuchet MS;width:180px;' value='$jmlh[3]'></td>
	</tr>
	<tr>
		<td><font face='Trebuchet MS'>NO.HP</font></td>
		<td>&nbsp;</td>
		<td><input type=text name=no_hp style='font-family:Trebuchet MS;width:180px;' value='$jmlh[4]'></td>
	</tr>
	<tr>
		<td><font face='Trebuchet MS'>JENIS&nbsp;KELAMIN</font></td>
		<td>&nbsp;</td>
		<td><input type=text name=jenis_kelamin style='font-family:Trebuchet MS;width:180px;' value='$jmlh[5]'></td>
	</tr>
	</table>";
include"bawah.php";
?>