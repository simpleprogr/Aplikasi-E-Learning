<html>
<head>
<title>LAPORAN GAJI</title>
</head>
<body onLoad='window.print();'>
<style>
a{
	text-decoration:none;
}
</style>
<table width='100%' border=0>
<tr>
	<td width='10%'><img src='images/logo_abba.jpeg' width=180px height=100px></td>
	<td width='90%'><font size='5vw'><b><br>MAPEL</font><br><font color=red>Khusus</b></font><br>SMK RPL Laksana Martadinata</td>
</tr>
</table>
<hr>
<?Php
error_reporting(0);
$tgl=$_GET['tgl'];
include "sambung.php";
//script cetak berdasarkan bulan
$bulan="";
	for($i=5;$i<=6;$i++)
	{
		$p_to_asc[$i]=ord($tgl[$i]);
		$b[$i]=$p_to_asc[$i];
		$c[$i]=chr($b[$i]);
		$bulan="$bulan$c[$i]";
	}
//echo"$bulan<br>";

//script cetak berdasarkan tahun
$tahun="";
	for($i=0;$i<=3;$i++)
	{
		$p_to_asc[$i]=ord($tgl[$i]);
		$b[$i]=$p_to_asc[$i];
		$c[$i]=chr($b[$i]);
		$tahun="$tahun$c[$i]";
	}
//echo"$tahun";
echo"<form action=accrual.php method=POST>";
echo"<center>
	<table border=0 class='table1' width=100%>
		<tr align=center height=20 bgcolor=blue style='color:white'>
			<td><font size=1>TANGGAL</font></td>
			<td><font size=1>NAMA</font></td>
			<td><font size=1>ALAMAT</font></td>
			<td><font size=1>NO&nbsp;HP</font></td>
			<td><font size=1>JENIS&nbsp;KELAMIN</font></td>
			<td><font size=1>NILAI</font></td>
			<td><font size=1>KONFIRMASI</font></td>
		</tr>";
$query = mysqli_query($link,"select * from daftar_peserta ORDER BY id_peserta ASC");
while($jmlh=mysqli_fetch_array($query))
{
$bln="";
	for($i=5;$i<=6;$i++)
	{
		$p_to_asc[$i]=ord($jmlh[2][$i]);
		$b[$i]=$p_to_asc[$i];
		$c[$i]=chr($b[$i]);
		$bln="$bln$c[$i]";
	}
$thn="";
	for($i=0;$i<=3;$i++)
	{
		$p_to_asc[$i]=ord($jmlh[2][$i]);
		$b[$i]=$p_to_asc[$i];
		$c[$i]=chr($b[$i]);
		$thn="$thn$c[$i]";
	}
	
if($bulan==$bln && $tahun==$thn)
{
	echo"
		<tr align=center>
			<td><font size=1><label style='border:none'>$jmlh[2]</font></td>
			<td><font size=1><label style='border:none'>$jmlh[3]</font></td>
			<td><font size=1><label style='border:none'>$jmlh[4]</font></td>
			<td><font size=1><label style='border:none'>$jmlh[5]</font></td>
			<td><font size=1><label style='border:none'>$jmlh[6]</font></td>
			<td><font size=1><label style='border:none'>$jmlh[7]</font></td>
			<td><font size=1><label style='border:none'>$jmlh[8]</font></td>
		</tr>";
}
}
$tgl=date('d');
$bln=date('m');
if($bln=="01"){$bln="Januari";}
if($bln=="02"){$bln="Februari";}
if($bln=="03"){$bln="Maret";}
if($bln=="04"){$bln="April";}
if($bln=="05"){$bln="Mei";}
if($bln=="06"){$bln="Juni";}
if($bln=="07"){$bln="Juli";}
if($bln=="08"){$bln="Agustus";}
if($bln=="09"){$bln="September";}
if($bln=="10"){$bln="Oktober";}
if($bln=="11"){$bln="November";}
if($bln=="12"){$bln="Desember";}
$thn=date('Y');
echo"
<tr align=center><td colspan=7><hr style='height:1px'></td></tr>
</table>
</form>
</center>
<div align=right>
Medan, $tgl&nbsp;$bln&nbsp;$thn&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<br><br><br><br><br>
________________________&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
";
?>