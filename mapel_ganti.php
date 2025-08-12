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
  $a = $_POST['id_mapel'];
  $b = $_POST['id_guru'];
  $c = $_POST['id_kelas'];
  $d = $_POST['mata_pelajaran'];
  $t = $_POST['ok'];
  $kr = $_POST['kr'];
  if ($t == true) {
    include "sambung.php";
    $query = "update mata_pelajaran set id_guru = '$b', id_kelas = '$c', mata_pelajaran = '$d' where id_mapel ='" . $a . "' ";
    $result = mysqli_query($link, $query) or die('Error query:  ' . $query);
    echo "<script language=\"Javascript\">\n";
    echo "window.alert('Data Telah Di Ganti');";
    echo "</script>";
    include "mapel.php";
    exit(0);
  }
}
include "atas.php";
include "sambung.php";
echo "<hr><font size=4px>MATA&nbsp;PELAJARAN</font>";
$a = $_GET['id_mapel'];
$query = mysqli_query($link, "select * from mata_pelajaran where id_mapel ='$a'");
$jmlh = mysqli_fetch_array($query);
echo "<br><form action=mapel_ganti.php method=POST enctype=multipart/form-data>";
echo "<table border=0>		
	<tr>
		<td><font face='Trebuchet MS'>ID&nbsp;MAPEL</font></td>
		<td>&nbsp;</td>
		<td><input type=text name=id_mapel style='font-family:Trebuchet MS;width:102px;' value='$jmlh[0]'><input type=submit name=ok class='simpan' value=' '></td>
	</tr>	
	<tr>
		<td><font face='Trebuchet MS'>ID&nbsp;GURU</font></td>
		<td>&nbsp;</td>
		<td><select name=id_guru style='font-family:Trebuchet MS;width:100%;'>
		<option value='$jmlh[1]'>$jmlh[1]</option>";
$queri = mysqli_query($link,"select * from guru");
while($jml=mysqli_fetch_array($queri))
{
		echo"<option value='$jml[0]'>$jml[0].$jml[2]</option>";
}
		echo"</select></td>
	</tr>
	<tr>
		<td><font face='Trebuchet MS'>ID&nbsp;KELAS</font></td>
		<td>&nbsp;</td>
		<td><select name=id_kelas style='font-family:Trebuchet MS;width:100%;'>
		<option value='$jmlh[2]'>$jmlh[2]</option>";
$queri = mysqli_query($link,"select * from kelas");
while($jml=mysqli_fetch_array($queri))
{
		echo"<option value='$jml[0]'>$jml[0].$jml[1] $jml[2]</option>";
}
		echo"</select></td>
	</tr>
	<tr>
		<td><font face='Trebuchet MS'>MATA&nbsp;PELAJARAN</font></td>
		<td>&nbsp;</td>
		<td><input type=text name=mata_pelajaran style='font-family:Trebuchet MS;width:180px;' value='$jmlh[3]'></td>
	</tr>
	</table>";
?>
<?php
include"bawah.php";
?>