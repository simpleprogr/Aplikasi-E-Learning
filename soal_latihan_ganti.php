<?Php
error_reporting(0);
if($_POST['ok']==' ')
{
$a=$_POST['id_soal_latihan'];
$b=$_POST['id_kelas'];
$c=$_POST['id_mapel'];
$d=$_POST['no_soal_latihan'];
$e=$_POST['isi_soal_latihan'];
$f=$_POST['a'];
$g=$_POST['b'];
$h=$_POST['c'];
$i=$_POST['d'];
$j=$_POST['e'];
$k=$_POST['jawaban'];
$t=$_POST['ok'];
if($t==true)
{
include "sambung.php";
$query = "update soal_latihan set id_kelas = '$b', id_mapel = '$c', no_soal_latihan = '$d', isi_soal_latihan = '$e', a = '$f', b = '$g', c = '$h', d = '$i', e = '$j', jawaban = '$k' where id_soal_latihan ='".$a."' ";
$result = mysqli_query($link,$query) or die('Error query:  '.$query);
echo "<script language=\"Javascript\">\n";
echo "window.alert('Data Telah Di Ganti');";
echo "</script>";
include"soal_latihan.php";
exit(0);
}
}
include"atas.php";
echo"<hr>";
include "sambung.php";
echo"<h2><strong>DATA <span class='highlight primary'>SOAL&nbsp;LATIHAN</span></strong></h2>";
$a=$_GET['id_soal_latihan'];
$query = mysqli_query($link,"select * from soal_latihan where id_soal_latihan ='$a'");
$jmlh=mysqli_fetch_array($query);
echo"<br><form action=soal_latihan_ganti.php method=POST enctype=multipart/form-data>";
echo"<table>
	<tr>
		<td><font face='Trebuchet MS'>ID&nbsp;KELAS</font></td>
		<td>&nbsp;</td>
		<td><input type=hidden name=id_soal_latihan value='$jmlh[0]'>
		<select name=id_kelas style='font-family:Trebuchet MS;width:102px;'>
		<option value='$jmlh[1]'>$jmlh[1]</option>";
$querp = mysqli_query($link,"select * from kelas ORDER BY id_kelas ASC");
while($jmp=mysqli_fetch_array($querp))
{
		echo"<option value='$jmp[0]'>$jmp[0].$jmp[1]</option>";
}
		echo"</select>
		<input type=submit name=ok class='simpan' value=' '></td>
		<td>&nbsp;</td>
	</tr>
	<tr>
		<td><font face='Trebuchet MS'>ID&nbsp;MAPEL</font></td>
		<td>&nbsp;</td>
		<td><select name=id_mapel style='font-family:Trebuchet MS;width:100%;'>
		<option value='$jmlh[2]'>$jmlh[2]</option>";
$querp = mysqli_query($link,"select * from mata_pelajaran ORDER BY id_mapel ASC");
while($jmp=mysqli_fetch_array($querp))
{
		echo"<option value='$jmp[0]'>$jmp[0].$jmp[3]</option>";
}
		echo"</select></td>
		<td>&nbsp;</td>
	</tr>
	<tr>
		<td><font face='Trebuchet MS'>NO&nbsp;SOAL&nbsp;LATIHAN</font></td>
		<td>&nbsp;</td>
		<td><input type=number name=no_soal_latihan style='font-family:Trebuchet MS;width:180px;' value='$jmlh[3]'></td>
		<td>&nbsp;</td>
	</tr>
	<tr>
		<td><font face='Trebuchet MS'>ISI&nbsp;SOAL&nbsp;LATIHAN</font></td>
		<td>&nbsp;</td>
		<td><input type=text name=isi_soal_latihan style='font-family:Trebuchet MS;width:180px;' value='$jmlh[4]'></td>
		<td>&nbsp;</td>
	</tr>
	<tr>
		<td><font face='Trebuchet MS'>A</font></td>
		<td>&nbsp;</td>
		<td><input type=text name=a style='font-family:Trebuchet MS;width:180px;' value='$jmlh[5]'></td>
		<td>&nbsp;</td>
	</tr>
	<tr>
		<td><font face='Trebuchet MS'>B</font></td>
		<td>&nbsp;</td>
		<td><input type=text name=b style='font-family:Trebuchet MS;width:180px;' value='$jmlh[6]'></td>
		<td>&nbsp;</td>
	</tr>
	<tr>
		<td><font face='Trebuchet MS'>C</font></td>
		<td>&nbsp;</td>
		<td><input type=text name=c style='font-family:Trebuchet MS;width:180px;' value='$jmlh[7]'></td>
		<td>&nbsp;</td>
	</tr>
	<tr>
		<td><font face='Trebuchet MS'>D</font></td>
		<td>&nbsp;</td>
		<td><input type=text name=d style='font-family:Trebuchet MS;width:180px;' value='$jmlh[8]'></td>
		<td>&nbsp;</td>
	</tr>
	<tr>
		<td><font face='Trebuchet MS'>E</font></td>
		<td>&nbsp;</td>
		<td><input type=text name=e style='font-family:Trebuchet MS;width:180px;' value='$jmlh[9]'></td>
		<td>&nbsp;</td>
	</tr>
	<tr>
		<td><font face='Trebuchet MS'>Jawaban</font></td>
		<td>&nbsp;</td>
		<td><input type=text name=jawaban style='font-family:Trebuchet MS;width:180px;' value='$jmlh[10]'></td>
		<td>&nbsp;</td>
	</tr>
	</table><br><br><br><br><br><br><br><br><br><br><br><br>";
include"bawah.php";
?>