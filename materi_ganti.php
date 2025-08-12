<?Php
error_reporting(0);
if($_POST['ok']==' ')
{
$a=$_POST['id_materi'];
$b=$_POST['id_kelas'];
$c=$_POST['id_mapel'];
$d=$_POST['tanggal'];
$t=$_POST['ok'];
$lokasi_file=$_FILES['materi']['tmp_name'];
$tipe_file=$_FILES['materi']['type'];
$nama_file=$_FILES['materi']['name'];
$direktori="Materi/$nama_file";
if($t==true)
{
include "sambung.php";

	if($direktori=="Materi/")
	{
	$query = "update materi set id_kelas = '$b', id_mapel = '$c', tanggal = '$d' where id_materi ='".$a."' ";
	}
	else{
	$query = "update materi set id_kelas = '$b', id_mapel = '$c', tanggal = '$d' , materi = '$direktori' where id_materi ='".$a."' ";
	}
$result = mysqli_query($link,$query) or die('Error query:  '.$query);
move_uploaded_file($lokasi_file,$direktori);
echo "<script language=\"Javascript\">\n";
echo "window.alert('Data Telah Di Ganti');";
echo "</script>";
include"materi.php";
exit(0);
}
}
include"atas.php";
include "sambung.php";
echo"<h2><strong>DATA <span class='highlight primary'>MATERI</span></strong></h2>";
$a=$_GET['id_materi'];
$query = mysqli_query($link,"select * from materi where id_materi ='$a'");
$jmlh=mysqli_fetch_array($query);
echo"<br><form action=materi_ganti.php method=POST enctype=multipart/form-data>";
echo"<table>
	<tr>
		<td><font face='Trebuchet MS'>ID&nbsp;KELAS</font></td>
		<td>&nbsp;</td>
		<td><input type=hidden name=id_materi value='$jmlh[0]'>
		<select name=id_kelas style='font-family:Trebuchet MS;width:102px;'>
		<option value='$jmlh[1]'>$jmlh[1]</option>";
$querp = mysqli_query($link,"select * from kelas ORDER BY id_kelas ASC");
while($jmp=mysqli_fetch_array($querp))
{
		echo"<option value='$jmp[0]'>$jmp[1] $jmp[2]</option>";
}
		echo"</select>
		<input type=submit name=ok class='simpan' value=' '></td>
		<td>&nbsp;</td>
	</tr>
	<tr>
		<td><font face='Trebuchet MS'>ID&nbsp;MAPEL</font></td>
		<td>&nbsp;</td>
		<td>
		<select name=id_mapel style='font-family:Trebuchet MS;width:102px;'>
		<option value='$jmlh[2]'>$jmlh[2]</option>";
$querm = mysqli_query($link,"select * from mata_pelajaran ORDER BY id_mapel ASC");
while($jmm=mysqli_fetch_array($querm))
{
		echo"<option value='$jmm[0]'>$jmm[1]</option>";
}
		echo"</select></td>
		<td>&nbsp;</td>
	</tr>
	<tr>
		<td><font face='Trebuchet MS'>TANGGAL</font></td>
		<td>&nbsp;</td>
		<td><input type=date name=tanggal style='font-family:Trebuchet MS;width:180px;' value='$jmlh[3]'></td>
		<td>&nbsp;</td>
	</tr>
	<tr>
		<td valign=top><font face='Trebuchet MS'>MATERI</font></td>
		<td>&nbsp;</td>
		<td><input type=file name=materi id=Filetext style='font-family:Trebuchet MS;width:180px;'><br><a href='$jmlh[4]'><img src=images/pdf.jpg height=30px width=30px></a></td>
		<td>&nbsp;</td>
	</tr>
	</table><br><br><br><br><br><br><br><br><br><br><br><br>";
include"bawah.php";
?>