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
    .table-wrapper {
        display: flex;
        justify-content: center;
    }
    table {
        border-collapse: collapse;
        background-color: #ffff;
        text-align: center;
    }
    th, td {
        padding: 8px 24px;
    }
    $Age {
        color: #fd0000;
    }
    </style> 

</head>
<!-- ตั้งรูปพื้นหลังที่นี่ -->
<body background="11.PNG">
    <div class="row">
        
        <div class="column" align="right" style="padding-right: 20px;padding-top: 40px;">
            <!-- ใส่ลิงก์ในหน้าเว็บที่นี่ -->
            <a href="home.php"><strong>HOME</strong></a><strong> |
            |<a href="php1.php"><strong>PHP1</strong></a><strong> |
            |<a href="php2.php"><strong>PHP2</strong></a><strong> |
            |<a href="loop.php"><strong>LOOP</strong></a><strong>
            </strong>
        </div>
		
    </div>
	<hr/>
    <br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/>
    <?php
        $fullname = "siriwut Janla";
        list($firstname,$lastname) = explode(" ",$fullname);
        $Nickname = "Leo";
        $birthdate = date_create("2007-11-14");
        $currentdate = date_create(date("Y-m-d"));
        $Age = date_diff($birthdate, $currentdate);
        $Update = "2026-11-25";
    ?>
<center>
<table border="1" style="background-color: ##########" >
<tr>
<th><h2> &nbsp;&nbsp;Firstname&nbsp;&nbsp; </h2></th>
<th><h2>
    <?php
    echo $firstname;
    ?>
<!-- ########## ใส่ CODE PHP ที่นี่ -->

</h2></th></tr>
<tr>
<th><h2> &nbsp;&nbsp;Lastname&nbsp;&nbsp; </h2></th>
<th><h2>
    <?php
    echo $lastname;
    ?>
<!-- ########## เติม CODE ที่เหลือที่นี่ -->
 </h2></th></tr>
<tr>
<th><h2> &nbsp;&nbsp;Nickname&nbsp;&nbsp; </h2></th>
<th><h2>
    <?php
    echo $Nickname;
    ?>
</h2></th></tr>
<tr>
<th><h2> &nbsp;&nbsp;Age&nbsp;&nbsp; </h2></th>
<th><h2 style="color:red;">
    <?php
    echo $Age->y;
    ?>
</h2></th></tr>
<tr>
<th><h2> &nbsp;&nbsp;Update&nbsp;&nbsp; </h2></th>
<th><h2>
    <?php
    echo $Update;
    ?>
</h2></th></tr>
</table>
</center>

</body>
</html>