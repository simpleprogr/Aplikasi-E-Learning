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
<?php
//echo"$id";
error_reporting(0);
include "sambung.php";
echo"<form action=soal_latihan_client1.php method=POST><input type=hidden name=nisn value=$id><input type=hidden name=mapel value=$mp>";
echo "<table>
<tr>
	<td><table width=100>";
echo "<tr>";
echo "<td colspan=2 align=center><font color=red size=1>Masukkan Angka Acak<br>(1-9)</font><br></td>";
echo "</tr>";
echo "<tr>";
echo "<td colspan=2 align=center><input type=text name=acak value='$i' size=1></td>";
echo "</tr>";
echo "<tr>";
echo "<td colspan=2 align=center><input type=submit name=submit0 value='SUBMIT' id='header'></td>";
echo "</tr>";
echo "<tr>
<br></form>";
echo"</td>";
echo "</td>";
echo "</tr>";
echo "</table></td></tr></table>";echo"</center>";
echo"</div>";
echo"</body></html>";
?>
<?php
include"bawah.php";
?>