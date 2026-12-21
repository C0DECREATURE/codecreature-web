<!DOCTYPE html>
<html lang="en">
	<head>
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		
		<title>the garf</title>
		<!-- favicon -->
		<link rel="icon" type="image/x-icon" href="favicon.gif">
		
		<base href="/shrines/garfield/">
		
		<!-- universal base javascript -->
		<script src="/codefiles/required.js?fileversion=20260410"></script>
		<!-- universal base css -->
		<link href="/codefiles/required.css?fileversion=20260410" rel="stylesheet" type="text/css"></link>
		
		<script>fonts.load('Garfield')</script>
		
		<!-- svg icons -->
		<script src="/graphix/svg-icons/svg-icons.js?fileversion=20260410" id="svg-icons-js"></script>
		<!-- page settings -->
		<script src="/codefiles/page-settings.min.js?fileversion=20260410"></script>
		<!-- typing quirk alt text -->
		<script src="/codefiles/typing-quirks.min.js?fileversion=20260410"></script>
		
		<!-- load jQuery -->
		<script src="https://ajax.googleapis.com/ajax/libs/jquery/1/jquery.min.js?fileversion=20260410"></script>
		<!-- load navigation -->
		<script> $(function(){ $("#nav-wrapper").load("/shrines/garfield/nav.txt"); }); </script>
		<!-- load right bar -->
		<script> $(function(){ $("#right-bar-wrapper").load("/shrines/garfield/right.txt"); }); </script> 
		
		<!--this page's stylesheet-->
		<link href="style.css?fileversion=20261219" rel="stylesheet" type="text/css" media="all">
		<link href="home.css?fileversion=20261219" rel="stylesheet" type="text/css" media="all">
		<!--this page's script(s)-->
		<script src="newspaper.js?fileversion=20260410"></script>
	</head>
	
	<!-----------BODY------------------->
	<body>
		<a class="skip-to-content" href="#content">skip to content</a>
		
		<main>
			<div id="nav-wrapper" class="left">
			</div>
			
			<div class="center">
				<header><h1><a href="/garfield"><img id="logo" src="images/logo.png" alt="Garfield"></a></h1></header>
				
				<div class="wrapper">
					<img id="content-topper" src="images/garfield_laying_wave.png" alt="">
				</div>
				
				<section id="content" class="whitebox">
					<a href="comics/?year=random&num=today"><img src="images/comics_ad.gif" alt="Today's Comic"></a>
					<a href="merch/"><img style="max-height: 150px;" src="images/items_ad.gif" alt="New Items"></a>
					<a href="games/"><img src="images/games_ad.gif" alt="Garfield Games"></a>
				</section>
				
				<div id="best-garfield"><a href="/best-garfield">
					<img src="images/best_garfield_1980.png" alt="My favorite Garfield is 1980 Comics! What's yours?">
				</a></div>
				
				<div id="no-reading"><div class="wrapper">
					<img class="sign" src="images/no_reading.png" alt="No Sign Reading">
					<div class="grass"></div>
					<a class="aha" href="/garfield/comics/?year=2017&num=328"><div class="wrapper"><img src="images/no_reading_aha.png"></div></a>
				</div></div>
			</div>
			
			<div id="right-bar-wrapper" class="right">
			</div>
			
		</main>
		
	</body>
	<!--------------END BODY------------->
</html>