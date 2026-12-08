<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Kanit:wght@200;500&family=Sarabun&display=swap" rel="stylesheet">
    <title>My Home Page</title>
    <!-- #### ส่วนของ CSS ตกแต่งเว็บไซต์ ### -->
    <link href="https://fonts.googleapis.com/css?family=Abel&display=swap" rel="stylesheet">
    <style>
    body, html {
    background-size: cover;
    font-family: 'Kanit', sans-serif;
    }
    a{
        text-decoration: none;
        color: black;
    }
    img,H2{

        display: inline;
    }
    .row {
    display: flex;
    }

    .column {
    flex: 50%;
    }
    </style> 

</head>
<!-- ตั้งรูปพื้นหลังที่นี่ -->
<body background="./20.PNG">
    <div class="row">
        
        <div class="column" align="right" style="padding-right: 20px;padding-top: 40px;">
            <!-- ใส่ลิงก์ในหน้าเว็บที่นี่ -->
            <a href="home.php"><strong>HOME</strong></a><strong> |
            <a href="php1.php">PHP 1 </a> |
           <a href="php2.php">PHP 2 </a> |
            <a href="loop.php">LOOP</a> 
            </strong>
        </div>
		
    </div>
	<hr/>
	<br/><br/><br/><br/><br/><br/><br/>

<table width="300" align="center">
<tr>
<td>
<?php

    $day = 14;
    $month = 11;
    $year = 2550;

    $monthName = "September";
    $daysInMonth = 30;

    echo "My Birthday is $monthName <br>";

    if ($daysInMonth == 30) {

        for ($i = 30; $i >= 0; $i -= 10) {
            echo "Countdown $i <br>";
        }

        echo "Happy Birthday to You !!! <br>";
        echo "Wish you all the happiness in the world!";

    } elseif ($daysInMonth == 31) {

        for ($i = 31; $i >= 1; $i -= 1) {
            echo "Countdown $i <br>";
        }

        echo "May all your dreams come true!";

    } else {

        echo "May your life be colorful!";

    }

?>

  <!-- ########## ใส่ CODE PHP ที่นี่ -->

</td>
</tr>

</table>
</body>
</html>