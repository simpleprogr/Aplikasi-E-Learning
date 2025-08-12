<style type='text/css'>
	.ganti {
		padding: 5px 15px;
		background-image: url("images/ganti.png");
		background-size: 30px;
		background-position: 0px 0px;
		background-repeat: no-repeat;
	}

	.simpan {
		padding: 5px 15px;
		background-image: url("images/simpan.png");
		background-size: 30px;
		background-position: 0px 0px;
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
if ($_POST['simpan'] == ".") {
	$a = $_POST['id_mapel'];
	$b = $_POST['id_guru'];
	$c = $_POST['id_kelas'];
	$d = $_POST['mata_pelajaran'];
	include "sambung.php";
	$query = "insert into mata_pelajaran(id_mapel, id_guru, id_kelas, mata_pelajaran) values('" . $a . "','" . $b . "','" . $c . "','" . $d . "')";
	$result = mysqli_query($link, $query) or die('Error query:  ' . $query);
	echo "<script language=\"Javascript\">\n";
	echo "window.alert('Data Telah Di Simpan');";
	echo "</script>";
}
if ($_GET['hps'] == "hps") {
	$a = $_GET["id_mapel"];
	include "sambung.php";
	$query = "delete from mata_pelajaran where id_mapel ='" . $a . "'";
	$result = mysqli_query($link, $query) or die('Error query:  ' . $query);
	echo "<script language=\"Javascript\">\n";
	echo "window.alert('Data Telah Di Hapus');";
	echo "</script>";
}
include "atas.php";
echo "<hr>";
include "sambung.php";
echo "<center><font size=4px>MATA&nbsp;PELAJARAN</font></center>";
$query = mysqli_query($link, "select * from mata_pelajaran");
$jmlh = mysqli_fetch_array($query);
echo "<form action=mapel.php method=POST>";
$query = mysqli_query($link, "select * from mata_pelajaran ORDER BY id_mapel ASC");
echo "<center>
	<table border=0 class='table1' width=100%>
		<tr align=center height=20 bgcolor=#006400 style='color:white'>
			<td><font size=2>ID&nbsp;GURU</font></td>
			<td><font size=2>ID&nbsp;KELAS</font></td>
			<td><font size=2>MATA&nbsp;PELAJARAN</font></td>
			<td colspan=2><font size=2>AKSI</font></td>
		</tr>";
$queryk = mysqli_query($link, "select * from mata_pelajaran ORDER BY id_mapel ASC");
$auto = 1;
while ($jmlah = mysqli_fetch_array($queryk)) {
	$auto = $jmlah[0] + 1;
}
echo "<tr align=center>
			<td><input type=hidden name=id_mapel value='$auto' style='width:100%'>
			<select name=id_guru style='font-family:Trebuchet MS;width:100%;'>
		<option value=''></option>";
$queri = mysqli_query($link,"select * from guru");
while($jml=mysqli_fetch_array($queri))
{
		echo"<option value='$jml[0]'>$jml[0].$jml[2]</option>";
}
		echo"</select>
		</td>
			<td>
			<select name=id_kelas style='font-family:Trebuchet MS;width:100%;'>
		<option value=''></option>";
$queri = mysqli_query($link,"select * from kelas");
while($jml=mysqli_fetch_array($queri))
{
		echo"<option value='$jml[0]'>$jml[0].$jml[1] $jml[2]</option>";
}
		echo"</select>
			</td>
			<td><input type=text name=mata_pelajaran style='width:100%'></td>
			<td colspan=2 align=center><input type=hidden name=kr value='$kr'>
			<input type=submit name=simpan class='simpan' value='.'></td>
		</tr>";
while ($jmlh = mysqli_fetch_array($query)) {
	echo "
		<tr align=center>
			<td><font size=2><label style='border:none'>$jmlh[1]</font></td>
			<td><font size=2><label style='border:none'>$jmlh[2]</font></td>
			<td><font size=2><label style='border:none'>$jmlh[3]</font></td>
			<td><font size=2><input type='button' class='ganti' onclick=window.location.href='mapel_ganti.php?id_mapel=$jmlh[0]'></font></td>
			<td><font size=2><input type='button' class='hapus' onclick=window.location.href='mapel.php?id_mapel=$jmlh[0]&hps=hps'></font></td>
		</tr>";
}
echo "
<tr align=center><td colspan=8><hr color=#006400 style='height:2px'></td></tr>
</table>
</form>";
?>
<?php
include"bawah.php";
?>