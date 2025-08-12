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
                    		<td align=left><font size=4px color=black>SMK Tritech Medan</font></td>
                    	</tr>
                    </table></a>
                  </div>
              </div>
            </div>
         </div>
       </div>
     </div><br><br><br>
      <center>
<?php
error_reporting(0);
include "sambung.php";
echo"
<form action=login_client.php method=POST>
<input type=submit value='LOGOUT'>
</form>
";
echo "<font size=4px>MATERI</font>";
$query = mysqli_query($link, "select * from materi");
$jmlh = mysqli_fetch_array($query);
echo "<form action=materi.php method=POST>";
$query = mysqli_query($link, "select * from materi ORDER BY id_materi ASC");
echo "<center>
	<table border=0 class='table1' width=100%>
		<tr align=center height=20 bgcolor=green style='color:white'>
			<td><font size=2>ID&nbsp;KELAS</font></td>
			<td><font size=2>ID&nbsp;MAPEL</font></td>
			<td><font size=2>TANGGAL</font></td>
			<td><font size=2>MATERI</font></td>
		</tr>";
while($jmlh=mysqli_fetch_array($query))
{
	//echo"$jmlh[2]==$mp<br>";
	if($jmlh[2]==$mp){
	echo"
		<tr align=center>
			<td><font size=2><label style='border:none'>$jmlh[1]</font></td>
			<td><font size=2><label style='border:none'>$jmlh[2]</font></td>
			<td><font size=2><label style='border:none'>$jmlh[3]</font></td>
			<td><font size=2><a href='$jmlh[4]'><img src=images/pdf.jpg height=30px width=30px></a></td>
		</tr>";
	}
}
echo "
<tr align=center><td colspan=8><hr color=green style='height:2px'></td></tr>
</table>
</form>";
?>
<?php
include"bawah.php";
?>