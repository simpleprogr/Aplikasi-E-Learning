<?Php
error_reporting(0);
if($_POST['ok']==' ')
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
$k=$_POST['sandi'];
$t=$_POST['ok'];
if($t==true)
{
include "sambung.php";
$query = "update peserta_didik set nis = '$b', id_kelas = '$c', tanggal = '$d', nama = '$e', alamat = '$f', no_hp = '$g', jenis_kelamin = '$h', nilai = '$i', konfirmasi = '$j', sandi = '$k' where nisn ='".$a."' ";
$result = mysqli_query($link,$query) or die('Error query:  '.$query);
echo "<script language=\"Javascript\">\n";
echo "window.alert('Data Telah Di Ganti');";
echo "</script>";
include"peserta_didik.php";
exit(0);
}
}
include"atas.php";
echo"<hr>";
include "sambung.php";
echo"<h2><strong>DATA <span class='highlight primary'> PESERTA DIDIK</span></strong></h2>";
$a=$_GET['nisn'];
$query = mysqli_query($link,"select * from peserta_didik where nisn ='$a'");
$jmlh=mysqli_fetch_array($query);
echo"<br><form action=peserta_didik_ganti.php method=POST enctype=multipart/form-data>";
echo"<table>
	<tr>
		<td><font face='Trebuchet MS'>NIS</font></td>
		<td>&nbsp;</td>
		<td><input type=hidden name=nisn value='$jmlh[0]'>
<input type=text name=nis value='$jmlh[1]'>
		<input type=submit name=ok class='simpan' value=' '></td>
		<td>&nbsp;</td>
	</tr>
	<tr>
		<td><font face='Trebuchet MS'>ID&nbsp;KELAS</font></td>
		<td>&nbsp;</td>
		<td>
<select name=id_kelas style='font-family:Trebuchet MS;width:180px;'>
		<option value='$jmlh[2]'>$jmlh[2]</option>";
$querp = mysqli_query($link,"select * from kelas ORDER BY id_kelas ASC");
while($jmp=mysqli_fetch_array($querp))
{
		echo"<option value='$jmp[0]'>$jmp[1] $jmp[2]</option>";
}
		echo"</select>
</td>
		<td>&nbsp;</td>
	</tr>
	<tr>
		<td><font face='Trebuchet MS'>TANGGAL</font></td>
		<td>&nbsp;</td>
		<td><input type=date name=tanggal style='font-family:Trebuchet MS;width:180px;' value='$jmlh[3]'></td>
		<td>&nbsp;</td>
	</tr>
	<tr>
		<td><font face='Trebuchet MS'>NAMA</font></td>
		<td>&nbsp;</td>
		<td><input type=text name=nama style='font-family:Trebuchet MS;width:180px;' value='$jmlh[4]'></td>
		<td>&nbsp;</td>
	</tr>
	<tr>
		<td><font face='Trebuchet MS'>ALAMAT</font></td>
		<td>&nbsp;</td>
		<td><input type=text name=alamat style='font-family:Trebuchet MS;width:180px;' value='$jmlh[5]'></td>
		<td>&nbsp;</td>
	</tr>
	<tr>
		<td><font face='Trebuchet MS'>NO.HP</font></td>
		<td>&nbsp;</td>
		<td><input type=text name=no_hp style='font-family:Trebuchet MS;width:180px;' value='$jmlh[6]'></td>
		<td>&nbsp;</td>
	</tr>
	<tr>
		<td><font face='Trebuchet MS'>JENIS&nbsp;KELAMIN</font></td>
		<td>&nbsp;</td>
		<td>
			<select name=jenis_kelamin style='width:100%'>
				<option value='$jmlh[7]'>$jmlh[7]</option>
				<option value='Laki-Laki'>Laki-Laki</option>
				<option value='Perempuan'>Perempuan</option>
			</select>
		</td>
		<td>&nbsp;</td>
	</tr>
	<tr>
		<td><font face='Trebuchet MS'>NILAI</font></td>
		<td>&nbsp;</td>
		<td><input type=text name=nilai style='font-family:Trebuchet MS;width:180px;' value='$jmlh[8]'></td>
		<td>&nbsp;</td>
	</tr>
	<tr>
		<td><font face='Trebuchet MS'>KONFIRMASI</font></td>
		<td>&nbsp;</td>
		<td><select name=konfirmasi style='width:100%'>
				<option value='$jmlh[9]'>$jmlh[9]</option>
				<option value='Y'>Y</option>
				<option value='T'>T</option>
			</select>
		</td>
		<td>&nbsp;</td>
	</tr>
	<tr>
		<td><font face='Trebuchet MS'>SANDI</font></td>
		<td>&nbsp;</td>
		<td><input type=password name=sandi style='font-family:Trebuchet MS;width:180px;' value='$jmlh[10]'></td>
		<td>&nbsp;</td>
	</tr>
	</table><br><br><br><br><br><br><br><br><br><br><br><br>";
include"bawah.php";
?>