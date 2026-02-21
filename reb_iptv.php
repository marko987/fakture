<?php
$command = "ssh root@10.2.2.200 'php /var/www/html/radiusmanager/reb_functions.php'";
$output = shell_exec($command);
echo "<pre>$output</pre>";
?>

