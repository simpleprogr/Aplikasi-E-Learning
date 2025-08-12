<?Php
error_reporting(0);
if($_POST['simpan']==".")
{
	$a=$_POST['id_materi'];
	$b=$_POST['id_kelas'];
	$c=$_POST['id_mapel'];
	$d=$_POST['tanggal'];
	$e=$_POST['materi'];
$lokasi_file=$_FILES['materi']['tmp_name'];
$tipe_file=$_FILES['materi']['type'];
$nama_file=$_FILES['materi']['name'];
$direktori="Materi/$nama_file";
	include "sambung.php";
	$query = "insert into materi(id_materi,id_kelas,id_mapel,tanggal,materi) values('".$a."','".$b."','".$c."','".$d."','".$direktori."')";
	$result = mysqli_query($link,$query) or die('Error query:  '.$query);
	move_uploaded_file($lokasi_file,$direktori);
	echo "<script language=\"Javascript\">\n";
	echo "window.alert('Data Telah Di Simpan');";
	echo "</script>";
}
if($_GET['hps']=="hps")
{
	$a=$_GET["id_materi"];
	include "sambung.php";
	$query = "delete from materi where id_materi ='".$a."'";
	$result = mysqli_query($link,$query) or die('Error query:  '.$query);
	echo "<script language=\"Javascript\">\n";
	echo "window.alert('Data Telah Di Hapus');";
	echo "</script>";
}
include"atas.php";
include "sambung.php";
echo "<center><font size=4px>MATERI</font></center>";
$query = mysqli_query($link,"select * from materi");
$jmlh=mysqli_fetch_array($query);
echo"<form action=materi.php method=POST enctype=multipart/form-data>";
$query = mysqli_query($link,"select * from materi ORDER BY id_materi ASC");
echo"<center>
	<table border=0 class='table1' width=100%>
		<tr align=center height=20 bgcolor='#006400' style='color:white'>
			<td><font size=2>ID&nbsp;KELAS</font></td>
			<td><font size=2>ID&nbsp;MAPEL</font></td>
			<td><font size=2>TANGGAL</font></td>
			<td><font size=2>MATERI</font></td>
			<td colspan=2><font size=2>AKSI</font></td>
		</tr>";
$queryk = mysqli_query($link,"select * from materi ORDER BY id_materi ASC");
$auto=1;
while($jmlah=mysqli_fetch_array($queryk))
{
	$auto=$jmlah[0]+1;
}
echo"<tr align=center>
			<td><input type=hidden name=id_materi value='$auto'>
			<select name=id_kelas style='font-family:Trebuchet MS;width:100%;'>
		<option value=''></option>";
$querp = mysqli_query($link,"select * from kelas ORDER BY id_kelas ASC");
while($jmp=mysqli_fetch_array($querp))
{
		echo"<option value='$jmp[0]'>$jmp[1] $jmp[2]</option>";
}
		echo"</select></td>
<td>
			<select name=id_kelas style='font-family:Trebuchet MS;width:100%;'>
		<option value=''></option>";
$querp = mysqli_query($link,"select * from mata_pelajaran ORDER BY id_mapel ASC");
while($jmp=mysqli_fetch_array($querp))
{
		echo"<option value='$jmp[0]'>$jmp[0] $jmp[3]</option>";
}
		echo"</select>
</td>
			<td><input type=date name=tanggal style='width:100%'></td>
			<td><input type=file name=materi id=Filetext style='font-family:Trebuchet MS;width:180px;'></td>
			<td colspan=2><input type=submit name=simpan class='simpan' value='.'></td>
		</tr>";
while($jmlh=mysqli_fetch_array($query))
{
	echo"
		<tr align=center>
			<td><font size=2><label style='border:none'>$jmlh[1]</font></td>
			<td><font size=2><label style='border:none'>$jmlh[2]</font></td>
			<td><font size=2><label style='border:none'>$jmlh[3]</font></td>
			<td><font size=2><a href='$jmlh[4]'><img src=images/pdf.jpg height=30px width=30px></a></td>
			<td><font size=2><input type='button' class='ganti' onclick=window.location.href='materi_ganti.php?id_materi=$jmlh[0]'></font></td>
			<td><font size=2><input type='button' class='hapus' onclick=window.location.href='materi.php?id_materi=$jmlh[0]&hps=hps'></font></td>
		</tr>";
}
echo"
<tr align=center><td colspan=8><hr color=#006400 style='height:2px'></td></tr>
</table>
</form>";
include"bawah.php";
?>