<?Php
error_reporting(0);
if($_POST['simpan']==".")
{
	$a=$_POST['id_kelas'];
	$b=$_POST['tingkat'];
	$c=$_POST['parallel'];
	include "sambung.php";
	$query = "insert into kelas(id_kelas,tingkat,parallel) values('".$a."','".$b."','".$c."')";
	$result = mysqli_query($link,$query) or die('Error query:  '.$query);
	echo "<script language=\"Javascript\">\n";
	echo "window.alert('Data Telah Di Simpan');";
	echo "</script>";
}
if($_GET['hps']=="hps")
{
	$a=$_GET["id_kelas"];
	include "sambung.php";
	$query = "delete from kelas where id_kelas ='".$a."'";
	$result = mysqli_query($link,$query) or die('Error query:  '.$query);
	echo "<script language=\"Javascript\">\n";
	echo "window.alert('Data Telah Di Hapus');";
	echo "</script>";
}
include"atas.php";
echo "<hr>";
include "sambung.php";
echo "<center><font size=4px>KELAS</font></center>";
$query = mysqli_query($link,"select * from kelas");
$jmlh=mysqli_fetch_array($query);
echo"<form action=kelas.php method=POST>";
$query = mysqli_query($link,"select * from kelas ORDER BY id_kelas ASC");
echo"<center>
	<table border=0 class='table1' width=100%>
		<tr align=center height=20 bgcolor='#006400' style='color:white'>
			<td><font size=2>TINGKAT</font></td>
			<td><font size=2>PARALLEL</font></td>
			<td colspan=2><font size=2>AKSI</font></td>
		</tr>";
$queryk = mysqli_query($link,"select * from kelas ORDER BY id_kelas ASC");
$auto=1;
while($jmlah=mysqli_fetch_array($queryk))
{
	$auto=$jmlah[0]+1;
}
echo"<tr align=center>
			<td><input type=hidden name=id_kelas value='$auto'>
			<input type=text name=tingkat style='width:100%'></td>
			<td><input type=text name=parallel style='width:100%'></td>
			<td colspan=2><input type=submit name=simpan class='simpan' value='.'></td>
		</tr>";
while($jmlh=mysqli_fetch_array($query))
{
	echo"
		<tr align=center>
			<td><font size=2><label style='border:none'>$jmlh[1]</font></td>
			<td><font size=2><label style='border:none'>$jmlh[2]</font></td>
			<td><font size=2><input type='button' class='ganti' onclick=window.location.href='kelas_ganti.php?id_kelas=$jmlh[0]'></font></td>
			<td><font size=2><input type='button' class='hapus' onclick=window.location.href='kelas.php?id_kelas=$jmlh[0]&hps=hps'></font></td>
		</tr>";
}
echo"
<tr align=center><td colspan=8><hr color=#006400 style='height:2px'></td></tr>
</table>
</form>";
include"bawah.php";
?>