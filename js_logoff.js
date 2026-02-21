function logoff()
{
	//Jepi minutat, pas sa minutave mu ba logoff
	var min = 10;

	//tjerat mos i prek
	var time = min * 60 * 1000;
	setInterval(function(){window.location = "index.php"}, time);
}