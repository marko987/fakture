<!DOCTYPE html>
<?php 
	session_start();
	$login = $_SESSION['login'];
	if($login != "po") {
		header("Location: index.php");
	}
	$admin = $_SESSION['admin'];
	$adminid = $_SESSION['id'];
    include 'funksionet.php';
    kyqu(); 
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>
<body>
<table width="200" border="0" align="center">
  <tr>
    <th scope="col"><a href=shtoklient_kabllor.php>Kablovski</a></th>
    <th></th>
        <th></th>
           <th><a>|</a></th>
                <th></th>
                    <th></th>
    <br />
    <br />
    <th scope="col"><a href=shtoklient_wireless.php>Wireless</a></th>
        <th></th>
        <th></th>
            <th><a>|</a></th>
                <th></th>
                    <th></th>
    <th nowrap="nowrap" scope="col"><a href=shtoklient_fiber.php>Fiber NET</a></th>
        <th></th>
        <th></th>
            <th></th>
                <th></th>
                    <th></th>
  </tr>
</table>

</body>
</html>
