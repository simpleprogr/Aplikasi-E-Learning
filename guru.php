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
	$a = $_POST['id_guru'];
	$b = $_POST['nip'];
	$c = $_POST['nama'];
	$d = $_POST['jabatan'];
	$e = $_POST['no_hp'];
	$f = $_POST['jenis_kelamin'];
	include "sambung.php";
	$query = "insert into guru(id_guru, nip, nama, jabatan,no_hp,jenis_kelamin) values('" . $a . "','" . $b . "','" . $c . "','" . $d . "','" . $e. "','" . $f . "')";
	$result = mysqli_query($link, $query) or die('Error query:  ' . $query);
	echo "<script language=\"Javascript\">\n";
	echo "window.alert('Data Telah Di Simpan');";
	echo "</script>";
}
if ($_GET['hps'] == "hps") {
	$a = $_GET["id_guru"];
	include "sambung.php";
	$query = "delete from guru where id_guru ='" . $a . "'";
	$result = mysqli_query($link, $query) or die('Error query:  ' . $query);
	echo "<script language=\"Javascript\">\n";
	echo "window.alert('Data Telah Di Hapus');";
	echo "</script>";
}
include "atas.php";
echo "<hr>";
include "sambung.php";
echo "<center><font size=4px>GURU</font></center>";
$query = mysqli_query($link, "select * from guru");
$jmlh = mysqli_fetch_array($query);
echo "<form action=guru.php method=POST>";
$query = mysqli_query($link, "select * from guru ORDER BY id_guru ASC");
echo "<center>
	<table border=0 class='table1' width=100%>
		<tr align=center height=20 bgcolor=#006400 style='color:white'>
			<td><font size=2>NIP</font></td>
			<td><font size=2>NAMA</font></td>
			<td><font size=2>JABATAN</font></td>
			<td><font size=2>NO.HP</font></td>
			<td><font size=2>JENIS&nbsp;KELAMIN</font></td>
			<td colspan=2><font size=2>AKSI</font></td>
		</tr>";
$queri = mysqli_query($link, "select * from guru ORDER BY id_guru ASC");
$auto = 1;
while ($jmlah = mysqli_fetch_array($queri)) {
	$auto = $jmlah[0] + 1;
}
echo "<tr align=center>
			<td><input type=hidden name=id_guru value='$auto' style='width:100%'><input type=text name=nip style='width:100%'></td>
			<td><input type=text name=nama style='width:100%'></td>
			<td><input type=text name=jabatan style='width:100%'></td>
			<td><input type=text name=no_hp style='width:100%'></td>
			<td><input type=text name=jenis_kelamin style='width:100%'></td>
			<td colspan=2 align=center><input type=hidden name=kr value='$kr'>
			<input type=submit name=simpan class='simpan' value='.'></td>
		</tr>";
while ($jmlh = mysqli_fetch_array($query)) {
	echo "
		<tr align=center>
			<td><font size=2><label style='border:none'>$jmlh[1]</font></td>
			<td><font size=2><label style='border:none'>$jmlh[2]</font></td>
			<td><font size=2><label style='border:none'>$jmlh[3]</font></td>
			<td><font size=2><label style='border:none'>$jmlh[4]</font></td>
			<td><font size=2><label style='border:none'>$jmlh[5]</font></td>
			<td><font size=2><input type='button' class='ganti' onclick=window.location.href='guru_ganti.php?id_guru=$jmlh[0]'></font></td>
			<td><font size=2><input type='button' class='hapus' onclick=window.location.href='guru.php?id_guru=$jmlh[0]&hps=hps'></font></td>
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