<section id="stamps" class="pause">
	<button class="pause-button" onclick="document.getElementById('stamps').classList.toggle('pause');"></button>
	<div class="marquee-wrapper" onclick="document.getElementById('stamps').classList.toggle('pause');">
		<div class="marquee-track">
			<?php
			$stamps = [
				"garf-yknow.png",
				"not-immune-to-propoganda-garf.png",
				"garfsplat.png",
				"garf_caffeine.png",
				"garf_pirate.gif",
				"garf_soup.png",
				"garf_grump.png",
				"garf_nap_attack.png",
				"garf_sunbeam.png",
				"garf_chainsaw.png",
				"garf_tp.png",
				"garf_electricity.png",
				"garf_spoon.png",
				"garf_flying.png",
			];
			shuffle($stamps);
			foreach ($stamps as $s) echo "<img src='/graphix/stamps/$s' alt=''>";
			?>
		</div>
		<div class="marquee-track-2"></div>
	</div>
</section>
<script>
	// self-executing function to set up marquee
	(()=>{
		let marquee = document.getElementById("stamps").querySelector(".marquee-wrapper");
		let duplicate = document.createElement("noindex"); // hide duplicate content from bots
		duplicate.ariaHidden = "true"; // hide duplicate track from screenreaders
		duplicate.innerHTML = marquee.querySelector(".marquee-track").innerHTML;
		marquee.querySelector(".marquee-track-2").appendChild(duplicate);
	})();
</script>

<a id="newspaper" href="/shrines/garfield/comics/?year=random&num=today">
	<header>
		<h2>COMICS</h2>
		<h4 id="news-date"></h4>
	</header>
	<div class="comics">
		<img src="https://dailycomicsonline.com/wp-content/uploads/2025/08/3505710.gif" alt="">
		<img src="https://dailycomicsonline.com/wp-content/uploads/2025/08/3512063.gif" alt="">
		<img src="https://dailycomicsonline.com/wp-content/uploads/2025/08/3512063.gif" alt="">
	</div>
</a>



<script>
	document.querySelector('main').querySelector('.center').addEventListener('click',()=>{
		document.getElementById('nav-wrapper').classList.remove('show');
	});
</script>