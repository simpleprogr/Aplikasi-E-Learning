<?Php
error_reporting(0);
if($_POST['ok']==' ')
{
$a=$_POST['id_kelas'];
$b=$_POST['tingkat'];
$c=$_POST['parallel'];
$t=$_POST['ok'];
if($t==true)
{
include "sambung.php";
$query = "update kelas set tingkat = '$b', parallel = '$c' where id_kelas ='".$a."' ";
$result = mysqli_query($link,$query) or die('Error query:  '.$query);
echo "<script language=\"Javascript\">\n";
echo "window.alert('Data Telah Di Ganti');";
echo "</script>";
include"kelas.php";
exit(0);
}
}
include"atas.php";
echo"<hr>";
include "sambung.php";
echo"<h2><strong>DATA <span class='highlight primary'>KELAS</span></strong></h2>";
$a=$_GET['id_kelas'];
$query = mysqli_query($link,"select * from kelas where id_kelas ='$a'");
$jmlh=mysqli_fetch_array($query);
echo"<br><form action=kelas_ganti.php method=POST enctype=multipart/form-data>";
echo"<table>
	<tr>
		<td><font face='Trebuchet MS'>TINGKAT</font></td>
		<td>&nbsp;</td>
		<td><input type=hidden name=id_kelas value='$jmlh[0]'>
		<input type=text name=tingkat style='font-family:Trebuchet MS;width:102px;' value='$jmlh[1]'>
		<input type=submit name=ok class='simpan' value=' '></td>
		<td>&nbsp;</td>
	</tr>
	<tr>
		<td><font face='Trebuchet MS'>PARALLEL</font></td>
		<td>&nbsp;</td>
		<td><input type=text name=parallel style='font-family:Trebuchet MS;width:180px;' value='$jmlh[2]'></td>
		<td>&nbsp;</td>
	</tr>
	</table><br><br><br><br><br><br><br><br><br><br><br><br>";
include"bawah.php";
?>