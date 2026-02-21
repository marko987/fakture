<?php
	session_start();
	$login = $_SESSION['login'];
	if($login != "po") {
		header("Location: index.php");
	}
	
    include 'funksionet.php';
    kyqu();
    
?>
<?php
 $username = $_GET['user'];
      
 if(isset($_POST['submit'])){
	$koment   = $_POST['koment'];
	$query = "update rm_users set comment='$koment' where username='$username'";
    mysql_query($query) or die ('Gabime ne sql');
	echo "<p>Vas komentar je uspesno sacuvan</p>";
}
   
   $query2 = "select comment from rm_users where username='$username'";
   $rezult = mysql_query($query2) or die ("gabime ne sql2 $query2");
   $komenti2 = mysql_fetch_row($rezult);
?>
<form action=koment.php?user=<?php echo $username; ?> method=post>
<font face=verdana size=2>Pisanje ili izmena komentara</font><br><br>
<textarea name=koment rows=7 cols=35><?php echo $komenti2[0]; ?></textarea><br><br>
<input name=submit type=submit value="Sacuvaj"> <input type=button value=Otkazi onclick="window.close()">
</form>
