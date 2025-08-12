<?Php
error_reporting(0);
if($_POST['simpan']==".")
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
	include "sambung.php";
	$query = "insert into soal_latihan(id_soal_latihan,id_kelas,id_mapel,no_soal_latihan,isi_soal_latihan,a,b,c,d,e,jawaban) values('".$a."','".$b."','".$c."','".$d."','".$e."','".$f."','".$g."','".$h."','".$i."','".$j."','".$k."')";
	$result = mysqli_query($link,$query) or die('Error query:  '.$query);
	echo "<script language=\"Javascript\">\n";
	echo "window.alert('Data Telah Di Simpan');";
	echo "</script>";
}
if($_GET['hps']=="hps")
{
	$a=$_GET["id_soal_latihan"];
	include "sambung.php";
	$query = "delete from soal_latihan where id_soal_latihan ='".$a."'";
	$result = mysqli_query($link,$query) or die('Error query:  '.$query);
	echo "<script language=\"Javascript\">\n";
	echo "window.alert('Data Telah Di Hapus');";
	echo "</script>";
}
include"atas.php";
echo "<hr>";
include "sambung.php";
echo "<center><font size=4px>SOAL UJIAN</font></center>";
$query = mysqli_query($link,"select * from soal_latihan");
$jmlh=mysqli_fetch_array($query);
echo"<form action=soal_latihan.php method=POST>";
$query = mysqli_query($link,"select * from soal_latihan ORDER BY id_soal_latihan ASC");
echo"<center>
	<table border=0 class='table1' width=100%>
		<tr align=center height=20 bgcolor='#006400' style='color:white'>
			<td><font size=2>ID&nbsp;KELAS</font></td>
			<td><font size=2>ID&nbsp;MAPEL</font></td>
			<td><font size=2>NO&nbsp;SOAL&nbsp;LATIHAN</font></td>
			<td><font size=2>ISI&nbsp;SOAL&nbsp;LATIHAN</font></td>
			<td><font size=2>A</font></td>
			<td><font size=2>B</font></td>
			<td><font size=2>C</font></td>
			<td><font size=2>D</font></td>
			<td><font size=2>E</font></td>
			<td><font size=2>JAWABAN</font></td>
			<td colspan=2><font size=2>AKSI</font></td>
		</tr>";
$queryk = mysqli_query($link,"select * from soal_latihan ORDER BY id_soal_latihan ASC");
while($jmlah=mysqli_fetch_array($queryk))
{
	$auto=$jmlah[0]+1;
}
echo"<tr align=center>
			<td><input type=hidden name=id_soal_latihan value='$auto'>
			<select name=id_kelas style='font-family:Trebuchet MS;width:100%;'>
		<option value=''></option>";
$querp = mysqli_query($link,"select * from kelas ORDER BY id_kelas ASC");
while($jmp=mysqli_fetch_array($querp))
{
		echo"<option value='$jmp[0]'>$jmp[0].$jmp[1]</option>";
}
		echo"</select></td>
		<td><select name=id_mapel style='font-family:Trebuchet MS;width:100%;'>
		<option value=''></option>";
$querp = mysqli_query($link,"select * from mata_pelajaran ORDER BY id_mapel ASC");
while($jmp=mysqli_fetch_array($querp))
{
		echo"<option value='$jmp[0]'>$jmp[0].$jmp[3]</option>";
}
		echo"</select></td>
			<td><input type=number name=no_soal_latihan style='width:100%'></td>
			<td><input type=text name=isi_soal_latihan style='width:100%'></td>
			<td><input type=text name=a style='width:100%'></td>
			<td><input type=text name=b style='width:100%'></td>
			<td><input type=text name=c style='width:100%'></td>
			<td><input type=text name=d style='width:100%'></td>
			<td><input type=text name=e style='width:100%'></td>
			<td><input type=text name=jawaban style='width:100%'></td>
			<td colspan=2><input type=submit name=simpan class='simpan' value='.'></td>
		</tr>";
while($jmlh=mysqli_fetch_array($query))
{
	echo"
		<tr align=center>
			<td><font size=2><label style='border:none'>$jmlh[1]</font></td>
			<td><font size=2><label style='border:none'>$jmlh[2]</font></td>
			<td><font size=2><label style='border:none'>$jmlh[3]</font></td>
			<td><font size=2><label style='border:none'>$jmlh[4]</font></td>
			<td><font size=2><label style='border:none'>$jmlh[5]</font></td>
			<td><font size=2><label style='border:none'>$jmlh[6]</font></td>
			<td><font size=2><label style='border:none'>$jmlh[7]</font></td>
			<td><font size=2><label style='border:none'>$jmlh[8]</font></td>
			<td><font size=2><label style='border:none'>$jmlh[9]</font></td>
			<td><font size=2><label style='border:none'>$jmlh[10]</font></td>
			<td><font size=2><input type='button' class='ganti' onclick=window.location.href='soal_latihan_ganti.php?id_soal_latihan=$jmlh[0]'></font></td>
			<td><font size=2><input type='button' class='hapus' onclick=window.location.href='soal_latihan.php?id_soal_latihan=$jmlh[0]&hps=hps'></font></td>
		</tr>";
}
echo"
<tr align=center><td colspan=12><hr color=#006400 style='height:2px'></td></tr>
</table>
</form>";
include"bawah.php";
?>