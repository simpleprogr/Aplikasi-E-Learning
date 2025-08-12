<style>
.ganti{
  padding:5px 15px;
  background-image: url("images/ganti.png");
  background-size: 30px;
  background-position: 0px 0px;
  background-repeat: no-repeat;
}
.simpan{
  padding:5px 32px;
  background-image: url("images/simpan.png");
  background-size: 30px;
  background-position: 16px 0px;
  background-repeat: no-repeat;
}
.hapus{
  padding:5px 15px;
  background-image: url("images/hapus.png");
  background-size: 30px;
  background-position: 0px 0px;
  background-repeat: no-repeat;
}
.cetak{
  padding:5px 15px;
  background-image: url("images/cetak.png");
  background-size: 30px;
  background-position: 0px 0px;
  background-repeat: no-repeat;
}
.cari{
  padding:5px 15px;
  background-image: url("images/cari.png");
  background-size: 30px;
  background-position: 0px 0px;
  background-repeat: no-repeat;
}
a{
	text-decoration:none;
	color:blue;
	}
</style>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="viewport" content="initial-scale=1, maximum-scale=1">
  <title>LCM</title>
  <meta name="keywords" content="">
  <meta name="description" content="">
  <meta name="author" content="">
  <link rel="icon" href="images/fevicon.png" type="image/gif" />
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="css/responsive.css">  
  <link rel="stylesheet" href="css/jquery.mCustomScrollbar.min.css">
  <link rel="stylesheet" href="https://netdna.bootstrapcdn.com/font-awesome/4.0.3/css/font-awesome.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/2.1.5/jquery.fancybox.min.css" media="screen">
</head>
<body class="main-layout">
  <header>
    <div class="header-top">
      <div class="header">
        <div class="container-fluid">
          <div class="row">
            <div class="col-xl-2 col-lg-4 col-md-4 col-sm-3 col logo_section">
              <div class="full">
                <div class="center-desk" align=center>
                    <a href="#">
                    <table>
                    	<tr>
                    		<td><img src="images/Logo_tritech.png" width=90px height=90px alt="#" /></td>
                    		<td align=left><font size=4px color=black>SMK RPL Laksana Martadinata</font></td>
                    	</tr>
                    </table></a>
                  </div>
              </div>
            </div>
         </div>
       </div>
     </div><br><br><br>
      <center>
      <center>
<?php
error_reporting(0);
include"menu_client.php";
$id=$_POST['nisn'];
$mp=$_POST['mapel'];
$kls=$_POST['kelas'];
$i=$_POST['acak'];
$m=0;
include"sambung.php";
$is=$_POST['isi_soal_latihan'];
$jw=$_POST['jawaban'];
$hsb=$_POST['hasilb'];
$hss=$_POST['hasils'];
$toso=$_POST['total_soal_latihan'];
//echo"$id, $mp, $kls, $i, $is, $jw, $hsb, $hss, $toso<br>";
//echo"a<input type=text value='$is' name=isi_soal_latihan style='width:100%'><br>";
$queryx = mysqli_query($link,"select * from soal_latihan order by id_soal_latihan asc");
$hslb=$hsb+0;
$hsls=$hss+1;
while($jmlhx=mysqli_fetch_array($queryx))
{
	if($is==$jmlhx[4] && $jw==$jmlhx[10])
	{
//echo"$is==$jmlhx[4] <br> $jw==$jmlhx[10]<br>";
//echo"a<input type=text value='$jmlhx[2]' name=isi_asesmen style='width:100%'><br>";
		$hslb=$hsb+1;
		$hsls=$hss+0;
	}
}

echo"
</head>
<body>";
echo"<form action=soal_latihan_client1.php method=POST name=waw><input type=hidden name=nisn value=$id>";
$querys = mysqli_query($link,"select * from soal_latihan order by id_soal_latihan asc");
$is="";
if($toso!=11)
{
	echo"<table>
<tr>
	<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
	<td>";
while($jmlah=mysqli_fetch_array($querys))
{
//echo"<br>$i==$jmlah[3] && $mp==$jmlah[2]<br>";
	if($i==$jmlah[3] && $mp==$jmlah[2])
	{
		echo "<table width=130 border=0>";
		echo "<tr>";
		echo "<td valign=top colspan=2><font color='#B8860B' size=1>Isi&nbsp;Soal&nbsp;Latihan</font></td>";
		echo "</tr>";
		echo "<tr>";
		echo "<td valign=top colspan=2><font size=1>$jmlah[4]</font></td>";
		echo "</tr>";		
		echo "<tr>";
		echo "<td valign=top colspan=2>
		<font color=yellow size=1>Jawaban :</font><br>
		<input type=radio name=jawaban  style='size:1' value='a'>
		<font size=1>A.&nbsp;$jmlah[5]</font><br>
		<input type=radio name=jawaban value='b'>
		<font size=1>B.&nbsp;$jmlah[6]</font><br>";		
		if($jmlah[7]!=""){
		echo"
		<input type=radio name=jawaban value='c'>
		<font size=1>C.&nbsp;$jmlah[7]</font><br>";	}
		if($jmlah[8]!=""){
		echo"
		<input type=radio name=jawaban value='d'>
		<font size=1>D.&nbsp;$jmlah[8]</font><br>";	}
		if($jmlah[9]!=""){
		echo"
		<input type=radio name=jawaban value='e'>
		<font size=1>E.&nbsp;$jmlah[9]</font><br>"; }
		echo"			
		</td></tr>";
		$is="$jmlah[4]";
		$m=$m+1;
		$toso=$toso+1;
	}
}
$a=2;
$c=1;
$m=11;
$x=(($a*$i)+$c) % $m;
//echo"$x=(($a*$i)+$c) % $m;<br>";
echo"<input type=hidden value='$x' name=acak><br>";
echo"<input type=hidden value='$is' name=isi_soal_latihan><br>";
echo"<input type=hidden value='$toso' name=total_soal_latihan><br>";
echo"<input type=hidden value='$mp' name=mapel><br>";
echo"<input type=hidden value='$hslb' name=hasilb><br>";
echo"<input type=hidden value='$hsls' name=hasils><br>";
echo"<input type=hidden value='$kls' name=kelas><br>";
echo"<tr><td colspan=2 align=center>";
echo"<input type=submit value='           NEXT           ' id='header'>";
}
else
{
$hasil_akhir=($hslb/10)*100;
$hslslh=$hsls-2;
	echo"<br><br><br>
	<table>
	<tr>
	<td><font color=red style='font-size:10px'>Jawaban Benar : </font></td>
	<td><font color=red style='font-size:10px'>$hslb </font></td>
	</tr>
	<tr>
	<td colspan=2>&nbsp;</td>
	</tr>
	<tr>
	<td><font color=red style='font-size:10px'>Jawaban Salah : </font></td>
	<td><font color=red style='font-size:10px'>$hslslh </font></td>
	</tr>
	<tr>
	<td colspan=2>&nbsp;</td>
	</tr>
	<tr>
	<td><font color=red style='font-size:10px'>Skor : </font></td>
	<td><font color=red style='font-size:10px'>$hasil_akhir </font></td>
	</tr>
	<tr>
	<td colspan=2>&nbsp;</td>
	</tr>
	<tr>
	<td colspan=2></form>
	<form action=login_client.php method=POST name=okeh>
	<input type=submit name=kembali value='            KEMBALI             ' id='header'>
	</form>		
	</td>
	</tr>	
	</table>";
	$quecy = "update peserta_didik set nilai = '$hasil_akhir' where nisn ='".$id."' ";
$result = mysqli_query($link,$quecy) or die('Error query:  '.$quecy);
	
}
echo"</td></tr>";
echo"</table></td></tr></table>";
?>
<?php
include"bawah.php";
?>