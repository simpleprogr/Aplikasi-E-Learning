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
     </div><br><br><br><br>
      <center>
<form action=masuk_client.php name=satu method=POST>
<center>SILAHKAN LOGIN :&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</center>
<table>
<tr>
<td colspan=2>&nbsp;</td>
</tr>
<tr>
<td><font color=#db8d24>NISN</font></td>
<td><font color=#db8d24><input type=text name=nisn></font></td>
</tr>
<tr>
<td><font color=#db8d24>NAMA</font></td>
<td><font color=#db8d24><input type=text name=nama></font></td>
</tr>
<tr>
<td><font color=#db8d24>MAPEL</font></td>
<td>
<?php
include "sambung.php";
echo"
<select name=id_mapel style='font-family:Trebuchet MS;width:100%;'>
		<option value=''></option>";
$querp = mysqli_query($link,"select * from mata_pelajaran ORDER BY id_mapel ASC");
while($jmp=mysqli_fetch_array($querp))
{
		echo"<option value='$jmp[0]'>$jmp[0].$jmp[3]</option>";
}
		echo"</select></font>";
?>
</td>
</tr>
<tr>
<td><font color=#db8d24>SANDI</font></td>
<td><font color=#db8d24><input type=password name=sandi></font></td>
</tr>
<tr>
<td>&nbsp;</td>
<td><input type=submit name=materi value='MATERI'><input type=submit name=soal value='SOAL'></td>
</tr>
</form>
</td>
</tr>
</table>
</center>
<?php
include"bawah.php";
?>