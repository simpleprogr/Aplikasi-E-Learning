<?php
error_reporting(0);
$a=$_POST['nisn'];
$b=$_POST['nama'];
$c=$_POST['sandi'];
$d=$_POST['materi'];
$e=$_POST['soal'];
include "sambung.php";
$query = mysqli_query($link,"select * from peserta_didik where nisn ='".$a."'");
$jmlh=mysqli_fetch_array($query);
//echo"$b==$jmlh[4] && $jmlh[9]==Y && $c==$jmlh[10] && $d==MATERI<br>";
if($b==$jmlh[4] && $jmlh[9]=="Y" && $c==$jmlh[10] && $d=="MATERI")
{
	$id=$jmlh[0];
	$mp=$_POST['id_mapel'];
	include"materi_client.php";
	exit(0);
}
//echo"$b==$jmlh[4] && $jmlh[9]==Y && $c==$jmlh[10] && $e==SOAL<br>";
if($b==$jmlh[4] && $jmlh[9]=="Y" && $c==$jmlh[10] && $e=="SOAL")
{
	$id=$jmlh[0];
	$mp=$_POST['id_mapel'];
	include"soal_latihan_client.php";
	exit(0);
}
include"login_client.php";
echo "<center>Login Gagal!!!</center>";
?>