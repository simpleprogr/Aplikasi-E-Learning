<?Php
error_reporting(0);
if($_POST['cetak'])
{
	$z=$_POST['tanggal'];
}
if($_POST['simpan']==".")
{
	$a=$_POST['nisn'];
	$b=$_POST['nis'];
	$c=$_POST['id_kelas'];
	$d=$_POST['tanggal'];
	$e=$_POST['nama'];
	$f=$_POST['alamat'];
	$g=$_POST['no_hp'];
	$h=$_POST['jenis_kelamin'];
	$i=$_POST['nilai'];
	$j=$_POST['konfirmasi'];
	include "sambung.php";
	$query = "insert into peserta_didik(nisn,nis,id_kelas,tanggal,nama,alamat,no_hp,jenis_kelamin,nilai,konfirmasi) values('".$a."','".$b."','".$c."','".$d."','".$e."','".$f."','".$g."','".$h."','".$i."','".$j."')";
	$result = mysqli_query($link,$query) or die('Error query:  '.$query);
	echo "<script language=\"Javascript\">\n";
	echo "window.alert('Data Telah Di Simpan');";
	echo "</script>";
}
if($_GET['hps']=="hps")
{
	$a=$_GET["nisn"];
	include "sambung.php";
	$query = "delete from peserta_didik where nisn ='".$a."'";
	$result = mysqli_query($link,$query) or die('Error query:  '.$query);
	echo "<script language=\"Javascript\">\n";
	echo "window.alert('Data Telah Di Hapus');";
	echo "</script>";
}
include"atas.php";
echo "<hr>";
include "sambung.php";
echo "<center><font size=4px>PESERTA DIDIK</font></center>";
$query = mysqli_query($link,"select * from peserta_didik");
$jmlh=mysqli_fetch_array($query);
echo"<form action=peserta_didik.php method=POST>";
$query = mysqli_query($link,"select * from peserta_didik ORDER BY nisn ASC");
echo"<center>
	<table border=0 class='table1' width=100%>
		<tr align=center height=20 bgcolor='#006400' style='color:white'>
			<td><font size=1>NISN</font></td>
			<td><font size=1>NIS</font></td>
			<td><font size=1>ID&nbsp;KELAS</font></td>
			<td><font size=1>TANGGAL</font></td>
			<td><font size=1>NAMA</font></td>
			<td><font size=1>ALAMAT</font></td>
			<td><font size=1>NO&nbsp;HP</font></td>
			<td><font size=1>JENIS&nbsp;KELAMIN</font></td>
			<td><font size=1>NILAI</font></td>
			<td><font size=1>KONFIRMASI</font></td>
			<td><font size=1>SANDI</font></td>
			<td colspan=2><font size=1>AKSI</font></td>
		</tr>";
echo"<tr align=center>
			<td><input type=text name=nisn style='width:100%'></td>
			<td><input type=text name=nis style='width:100%'></td>
			<td>
			<select name=id_kelas style='font-family:Trebuchet MS;width:100%;'>
		<option value=''></option>";
$querp = mysqli_query($link,"select * from kelas ORDER BY id_kelas ASC");
while($jmp=mysqli_fetch_array($querp))
{
		echo"<option value='$jmp[0]'>$jmp[1] $jmp[2]</option>";
}
		echo"</select></td>
			<td><input type=date name=tanggal style='width:70%'></td>
			<td><input type=text name=nama style='width:100%'></td>
			<td><input type=text name=alamat style='width:100%'></td>
			<td><input type=text name=no_hp style='width:100%'></td>
			<td>
			<select name=jenis_kelamin style='width:100%'>
				<option value=''></option>
				<option value='Laki-Laki'>Laki-Laki</option>
				<option value='Perempuan'>Perempuan</option>
			</select>
			</td>
			<td><input type=text name=nilai style='width:100%'></td>
			<td>
			<select name=konfirmasi style='width:100%'>
				<option value=''></option>
				<option value='Y'>Y</option>
				<option value='T'>T</option>
			</select>
			</td>
			<td><input type=password name=sandi style='width:100%'></td>
			<td colspan=2><input type=submit name=simpan class='simpan' value='.'>
		</tr>";
while($jmlh=mysqli_fetch_array($query))
{
	echo"
		<tr align=center>
			<td><font size=1><label style='border:none'>$jmlh[0]</font></td>
			<td><font size=1><label style='border:none'>$jmlh[1]</font></td>
			<td><font size=1><label style='border:none'>$jmlh[2]</font></td>
			<td><font size=1><label style='border:none'>$jmlh[3]</font></td>
			<td><font size=1><label style='border:none'>$jmlh[4]</font></td>
			<td><font size=1><label style='border:none'>$jmlh[5]</font></td>
			<td><font size=1><label style='border:none'>$jmlh[6]</font></td>
			<td><font size=1><label style='border:none'>$jmlh[7]</font></td>
			<td><font size=1><label style='border:none'>$jmlh[8]</font></td>
			<td><font size=1><label style='border:none'>$jmlh[9]</font></td>
			<td><font size=1><label style='border:none'>*****</font></td>
			<td><font size=1><input type='button' class='ganti' onclick=window.location.href='peserta_didik_ganti.php?nisn=$jmlh[0]'></font></td>
			<td><font size=1><input type='button' class='hapus' onclick=window.location.href='peserta_didik.php?nisn=$jmlh[0]&hps=hps'></font></td>
		</tr>";
}
echo"
<tr align=center><td colspan=13><hr color=#006400 style='height:2px'></td></tr>
</table>
</form>";
include"bawah.php";
?>