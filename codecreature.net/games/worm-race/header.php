<?php
	// check if it is currently a holiday event
	checkHolidays();
	
	$banner = "banner.svg";
	if (isset($holidays)) {
		if (array_key_exists($cur_holiday,$holidays) || $cur_holiday == "birthday") {
			echo "<script>document.body.classList.add('holiday','$cur_holiday');</script>";
			$hBanner = $cur_holiday."/".$banner;
			if (file_exists($_SERVER['DOCUMENT_ROOT'].$image_path.$hBanner)) $banner = $hBanner;
		}
	}
?>

<header id="header-banner" style="background-image: url('<?php echo $image_path.$banner ?>');">
	<a href="<?php echo $worm_race_path ?>" class="header-link">
		<h1 class="sr-only">Worm Race</h1>
		<h3 id="banner-subtitle">Feed a Worm</h3>
	</a>
</header>

<script>
	if (typeof headerCooldownInterval == "undefined") {
		function updateHeaderTime() {
			// get Unix timestamp when cooldown ends, in seconds
			let cooldownEnds = Number(sessionStorage.getItem("cooldownEnds"));
			// get current Unix timestamp, in seconds
			let now = Math.floor(Date.now() / 1000);
			
			// text to display in the header
			let displayText = "";
			
			// get the seconds left until cooldown ends
			let cooldown = cooldownEnds - now;
			
			// if the cooldown ended in the past, or less than one second in the future, clear the stored cooldown
			if (cooldown < 1) {
				canFeed = true;
				updateFeedButtons();
				clearInterval(headerCooldownInterval);
				displayText = "Feed a Worm";
			// if the cooldown ends in the future
			} else {
				canFeed = false;
				// convert into display text
				displayText += "Feed again in ";
				let minutes = Math.floor(cooldown / 60);
				let seconds = cooldown - (minutes * 60);
				if (seconds < 10) seconds = "0" + seconds;
				displayText += minutes + ":" + seconds;
			}
			// set the header text
			document.getElementById('banner-subtitle').innerHTML = displayText;
		}
		<?php
			// if there is a user logged in, check that user's recent feed logsc
			if (isset($_SESSION["id"])) userCanFeed($_SESSION["id"],"user_id");
			// pass any PHP cooldown info to javascript
			if ( isset($_SESSION["last_feed"]) && isset($_SESSION["last_cooldown"]) ) {
				$cooldown_end = $_SESSION["last_feed"] + $_SESSION["last_cooldown"];
				// if cooldown ends in the future
				if ($cooldown_end > time()) {
					echo "let now = Math.floor(Date.now() / 1000);";
					echo "console.log('last feeding: ".$_SESSION["last_feed"]."','cooldown ends: ".$cooldown_end."');
								console.log('server time: ".time()."','javascript time: '+now);";
					echo "console.log('calculated offset: '+(Math.ceil(Date.now() / 1000) - ".time()."));";
								
					// adjust for the difference between javascript's calculated UNIX time and the server's
					// I don't know why this is a thing on some devices, but it is
					echo "let cooldownOffset = Math.ceil(Date.now() / 1000) - ".time().";";
					echo "let cooldownEnds = $cooldown_end + (cooldownOffset * 2);";
					echo "sessionStorage.setItem('cooldownEnds',$cooldown_end);";
				}
			}
		?>
		headerCooldownInterval = setInterval(updateHeaderTime, 1000);
		updateHeaderTime();
	};
</script>