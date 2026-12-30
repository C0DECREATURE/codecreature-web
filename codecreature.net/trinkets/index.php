<!DOCTYPE html>
<html lang="en">
	<head>
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		
		<title>trinkets</title>
		<!-- favicon -->
		<link rel="icon" type="image/x-icon" href="favicon.ico">
		<link rel="icon" type="image/png" sizes="16x16" href="favicon16.png">
		<link rel="icon" type="image/png" sizes="32x32" href="favicon32.png">
		<link rel="icon" type="image/png" sizes="48x48" href="favicon48.png">
		<link rel="apple-touch-icon" sizes="180x180" href="favicon_apple_touch.png">
		
		<!-- universal base javascript -->
		<script src="/codefiles/required.js?fileversion=20261004"></script>
		<!-- universal base css -->
		<link href="/codefiles/required.css?fileversion=20261004" rel="stylesheet" type="text/css"></link>
		
		<script>fonts.load('Victorian Parlor','Paint Hand','Hultog');</script>
		
		<!-- page settings -->
		<script src="/codefiles/page-settings.min.js?fileversion=20261004"></script>
		
		<!--this page's stylesheets-->
		<link href="trinkets-default.css?fileversion=20261221" rel="stylesheet" type="text/css" media="all">
		<link href="my-stuff.css?fileversion=20261221" rel="stylesheet" type="text/css" media="all">
		<link href="credits.css?fileversion=20261230" rel="stylesheet" type="text/css" media="all">
		<link href="book.css?fileversion=202612083" rel="stylesheet" type="text/css" media="all">
		<link href="background.css?fileversion=202612112" rel="preload" type="text/css" as="style" onload="this.rel='stylesheet'">
		<!-- this page's scripts -->
		<script src="magnifying-glass.js?fileversion=20261212"></script>
		<script src="loading.js?fileversion=20261212"></script>
		
		<!-- preload font for loading screen -->
		<link rel="preload" href="/fonts/VictorianParlor/VictorianParlor.ttf" type="font/ttf" as="font" crossorigin>
	</head>
	
	<!-----------BODY------------------->
	<body>
		<div class="effect-layers el-1"></div> <div class="effect-layers el-2"></div> <div class="effect-layers el-3"></div>
		
		<base target="_blank"><!-- open links in new tab unless otherwise specified -->
		
		<div id="load-screen"><div class="wrapper">
			<img src="images/waiting_room.png" alt="">
			<br>Loading<span class="loading-dots"></span>
		</div></div>
		
		<nav id="nav" class="open-on-load">
			<p class="sr-only">Sorry, this page is not screen reader friendly!</p>
			<a href="/" target="_self" class="navbutton home glow-focus">
				<div class="paper-popout"><span>Home</span></div>
				<img src="images/house_charm.png">
			</a>
			<div id="page-settings" class="page-settings">
				<button id="page-settings-button" class="navbutton open-page-settings glow-focus" aria-label="page settings">
					<div class="paper-popout left"><span>Settings</span></div>
					<img src="images/gear.png" alt="settings">
				</button>
			</div>
			
			<!-- I spy menu -->
			<div id="findables">
				<button class="navbutton" onclick="
				document.getElementById('findables').querySelector('.details').classList.toggle('closed');
				findables.startISpy();
				">
					<div class="paper-popout"><span>I Spy</span></div>
					<img class="icon" src="images/magnifying_glass_charm.png" alt="I Spy">
				</button>
				<div class="details closed"><div class="wrapper">
					Find and click these objects! Undiscovered items show a <img src="/graphix/cursors/victorian_magnifier.png" alt="" class="emoji"> magnifying glass cursor when hovered over.
					<ol id="findables-list"></ol>
					<button onclick="body.classList.toggle('highlight-findables');">highlight missing</button>
					<button onclick="this.closest('.details').classList.add('closed')">close</button>
				</div></div>
				<div popover id="findables-certificate" class="framed landscape"><div class="wrapper">
					You completed I Spy!
				</div></div>
				<script>
					// uncomment below line to show certificate immediately
					// document.getElementById('findables-certificate').showPopover();
					
					let findables = {
						iSpy: false, // whether I Spy mode has been started
						displayNames: {
							"bug": "Things with Bugs",
							"moon": "Crescent Moons",
							"key": "Keys",
							"humanimal": "Human-Faced Animals",
							"crown": "Crowns",
						},
						total: {},
						foundCount: {},
						found: (el)=>{
							if (el.dataset.found != "true") {
								let type = el.dataset.findableType;
								el.dataset.found = "true";
								findables.foundCount[type] += 1;
								let listEntry = document.getElementById('findable-'+type);
								listEntry.querySelector('.count').innerHTML = findables.foundCount[type];
								// if all findables of this type have been found
								if (findables.foundCount[type] == findables.total[type]) {
									// style the list entry
									listEntry.classList.add('done');
									// check if all findables of ALL types have been found
									let foundAll = true;
									for (const [key, value] of Object.entries(findables.total)) {
										if (findables.foundCount[key] != value) {
											foundAll = false;
											break;
										}
									}
									if (foundAll) { console.log("I Spy game complete!"); }
								}
							}
						},
						startISpy: ()=>{
							document.body.classList.add("iSpy");
							findables.iSpy = true;
						},
						initElements: ()=>{
							let fEls = document.getElementsByClassName('findable');
							for (let i = 0; i < fEls.length; i++) {
								fEls[i].dataset.found = "false";
								fEls[i].addEventListener("click",(e)=>{
									if (findables.iSpy && fEls[i].dataset.found != "true") {
										e.preventDefault();
										findables.found(fEls[i]);
									}
								});
								let type = fEls[i].dataset.findableType;
								if (typeof(findables.total[type]) == "undefined") findables.total[type] = 1;
								else findables.total[type] += 1;
							};
							for (const [key, value] of Object.entries(findables.total)) {
								// set found count of findable to zero
								findables.foundCount[key] = 0;
								// create a counter display for the findable type
								let counterEl = document.createElement("li");
								counterEl.id = "findable-"+key;
								let name = typeof(findables.displayNames[key]) == "undefined" ? key : findables.displayNames[key];
								counterEl.innerHTML = `<span class="name">${name}:</span> <span class="count">0</span>/${value}`;
								document.getElementById("findables-list").appendChild(counterEl);
							}
						},
					};
				</script>
			</div>
		</nav>
		
		<?php include "credits.php"; ?>
		
		<main><div id="drag-wrapper" class="open-on-load"> <!-- hidden until images load -->
			<img id="top-left-marker" class="corner" src="images/corner.png" alt="">
			<img id="top-right-marker" class="corner" src="images/corner.png" alt="">
			<img id="bottom-left-marker" class="corner" src="images/corner.png" alt="">
			<img id="bottom-right-marker" class="corner" src="images/corner.png" alt="">
			
			<!--section to move around when I need to make more space -->
			<div class="repositioner">
				
				<div id="intro">
					<img src="images/envelope.png" alt="" style="left: -269px; top: -147px; scale: .800;">
					<img class="stamp" src="images/stamp_polska.png" alt="" style="rotate: 5deg; left: -116px; top: -101px;">
					<img class="stamp" src="images/stamp_felis_cattus.png" alt="" style="left: -182px; top: -89px;">
					<img class="stamp" src="images/stamp_mongolia_cat.png" alt="" style="rotate: 7deg; left: -181px; top: 97px;">
					<img class="stamp" src="images/stamp_denmark_cat.png" alt="" style="rotate:-3deg; left: -70px; top: -69px;">
					<img class="stamp" src="images/stamp_korean_tiger.png" alt="" style="left: 173px; top: 47px;">
					<p style="left: 21px; top: 16px;">Click and drag to explore...</p>
				</div>
				
				<button id="credit-button" popovertarget="credits" class="glow-focus link">
					<div class="paper-popout"><span>Credits</span></div>
					<img src="images/wax_c.png">
				</button>
				
				<button id="palette-button" popovertarget="palettes" class="container glow-focus link" style="left: 73px; top: 245px;">
					<div class="paper-popout"><span>Palettes</span></div>
					<img src="images/moon_inkpot.png" alt="" style="width:124px;">
					<div class="findable container clipped" data-findable-type="moon">
						<img src="images/moon_inkpot_moon.png" alt="" style="width:124px;">
						<div class="clip-area" style="width: 50px; height: 50px; left:36px; top: 82px;">
					</div>
				</button>
				<div popover id="palettes"><div class="wrapper">
					<h2 class="sr-only">Palettes</h2>
					<div class="paint-palette" alt="">
						<img class="bg" src="images/paint_palette.png">
						<div class="options">
							<button class="palette-option" data-name="default">
								Default</button>
							<button class="palette-option" data-name="sepia">
								Sepia</button>
							<button class="palette-option" data-name="gray">
								Gray</button>
							<button class="palette-option" data-name="neon">
								Neon</button>
							<button class="palette-option" data-name="none">
								None</button>
							<button class="close" popovertarget="palettes">Close</button>
						</div>
					</div>
					<div class="preview">
						<div class="effect-layers el-1"></div> <div class="effect-layers el-2"></div> <div class="effect-layers el-3"></div>
						<img class="bg" src="images/leroy_cats.png" alt="">
					</div>
					<script>
						(()=>{
							curPalette = 'color-default';
							function setPagePalette(name) {
							}
							let buttons = document.getElementsByClassName('palette-option');
							for (let i = 0; i < buttons.length; i++) {
								buttons[i].addEventListener('click',()=>{
									document.body.classList.remove(curPalette);
									curPalette = 'color-' + buttons[i].dataset.name;
									document.body.classList.add(curPalette);
								});
							}
						})();
					</script>
				</div></div>
				
				<img src="images/louis_wain.png" alt="" style="left: 1993px; top: 106px; rotate: -60deg;">
				<img src="images/scenery_clouds.png" alt="" style="left: 1490px; top: 1642px;">
				
				<!-- BACK LAYER TAPESTRIES -->
				<img src="images/tapestry_floral_green.png" alt="" style="rotate: 5deg; left: 27px; top: 635px;">
				<img src="images/tapestry_floral_red.png" alt="" style="rotate: -4deg; left: 1393px; top: 580px;">
				<img src="images/tapestry_lady_unicorn.png" alt="" style="rotate: 24deg; left: -612px; top: 1417px;">
				<img src="images/tapestry_thistle.png" alt="" style="left: 224px; top: 1599px; scale: .800">
				
				<!-- bottom center ribbon -->
				<div class="vertical-ribbon" style="left: 828px; top: 1982px; height: 800px; width: 90px; rotate: 90deg;"></div>
				
				<img src="images/kuzu_pin.png" alt="" style="left: 1300px; top: 2274px; rotate: -13deg; scale: .800;">
				<img src="images/tapestry_rabbits.png" alt="" style="rotate: 5deg; left: 1132px; top: 1934px; rotate: -8deg; scale: .800;">
				<img src="images/crochet_star.png" alt="" style="rotate: -8deg; left: -700px; top: -290px;">
				
				
				
				<div class="container" style="left: 500px; top: 1447px; rotate: -11deg; scale: .800;">
					<img src="images/koi_charm_back.png" alt="">
					<img class="swing-animate" src="images/koi_charm_tail.png" alt=""
						style="top: 0; left: 0; transform-origin: 47% 34%;
						clip-path: polygon(61% 100%, 0% 100%, 1% 75%, 61% 0%, 100% 33%, 100% 51%, 63% 58%);">
					<img src="images/koi_charm_front.png" alt="" style="top: 0; left: 0; pointer-events: none;">
				</div>
				
				<img src="images/beetle_cage.png" alt="" style="left: 786px; top: 1326px;">
				<img id="tarot-fool" class="interactive" src="images/tarot_fool.png" alt="" style="rotate: -38deg; left: 1017px; top: 1413px; width: 192px;">
				
				<img class="findable" data-findable-type="key" src="images/key_star.png" alt="" style="rotate: -50deg; left: 732px; top: 1323px; scale:.800;">
				
				<div id="shadow-box" class="img-magnifier-container" style="width: 457px; height: 1041px;">
					<img id="shadow-box-img" src="images/shadow_box.png" alt="" style="width: 100%;">
					<div class="findable container clipped" data-findable-type="moon">
						<img src="images/shadow_box_moon.png" alt="" style="width: 100%;">
						<div class="clip-area" style="width: 50px; height: 50px; left: 125px; top: 30px;"></div>
					</div>
				</div>
				
				<img src="images/coffin_doily.png" alt="" style="rotate: -11deg; left: 1544px; top: 649px; scale: .800;">
				<img src="images/black_wing.png" alt="" style="rotate: 13deg; left: 1310px; top: 953px; scale: .800;">
				
				<!-- GOLD SUN RAYS WINDOW -->
				<div class="wrapper" style="left: 1465px; top: 340px;"><div class="window window-20 window-round">
					<div class="window-scene"></div>
					<img src="images/sun_window.png" alt="">
				</div></div>
				
				<img src="images/fish_fossil.png" alt="" style="rotate: 18deg; left: 532px; top: -125px; scale: 0.800;">
				<img src="images/ant_hill.png" alt="" style="rotate: 3deg; left: 1129px; top: 61px;">
				<img src="images/thorn_hand.png" class="passthrough" alt="" style="left: 817px; top: 149px;">
				<img src="images/toad_freak.png" class="findable" data-findable-type="humanimal" alt="" style="left: 855px; top: 539px; border-radius: 45%;">
				<img src="images/kill_that_fly.png" alt="" style="left: 675px; top: 780px;">
				
				<img src="images/centiworm.png" alt="" style="left: 799px; top: 976px;">
				<!-- EGG DOLL -->
				<button id="egg-doll" class="clipped" style="rotate: 15deg; left: 480px; top: 1023px;">
					<img src="images/egg_doll_blink.png" alt="">
					<img class="hover-hide" src="images/egg_doll.png" alt="" style="border-radius: 50%;">
				</button>
				
				<img src="images/medieval_harpy.png" class="findable" data-findable-type="humanimal" alt="" style="left: 1395px; top: 39px;">
				<img src="images/felt_cat.png" alt="" style="left: 1489px; top: 120px;">
				<img src="images/magnus_spider.png" alt="" style="left: 1638px; top: -98px; rotate: 16deg; scale: 0.800;">
				<img src="images/mirror_blue_star.png" alt="" style="top: 295px; left: 1272px;">
				<img src="images/stone_orb.png" alt="" style="left: 1382px; top: 279px;">
				<img src="images/thin_lamb.png" alt="" style="rotate: -5deg; left: 1092px; top: 367px;">
				<img src="images/bar_chain.png" alt="" style="left: 972px; top: -238px; scale: .800;">
				
				<div id="iron-owl" class="container interactive" style="left: 1049px; top: 684px;">
					<img class="top" src="images/iron_owl_back.png" alt="">
					<img src="images/iron_owl_bottom.png" alt="">
					<img class="top" src="images/iron_owl_top.png" alt="">
				</div>
				
				<img src="images/hands_pin.png" alt="" style="z-index: -1; rotate: 15deg; left: 1188px; top: 653px;">
				
				<a id="cut-worms" class="interactive container glow-focus" href="/games/worm-race/" style="left: 1271px; top: 730px;">
					<div class="paper-popout left"><span>WormRace</span></div>
					<img src="images/cut_worms.png" alt="">
				</a>
				
				<div class="container" style="left: -278px; top: 491px; scale:.800;">
					<img src="images/nebra_disc.png" alt="">
					<div class="container findable clipped" data-findable-type="moon">
						<img src="images/nebra_disc_moon.png" alt="">
						<div class="clip-area" style="width: 91px; height: 177px; left: 255px; top: 106px; rotate: 14deg;"></div>
					</div>
				</div>
				
				<!-- AREA AROUND INTRO ENVELOPE -->
				<img id="bug-pearls" class="clipped container" src="images/bug_pearls.png" alt="" style="top: 594px; left: 461px;">
				<img src="images/leg_plan_of_the_baby.png" alt="" style="rotate: -8deg; left: 327px; top: 338px;">
				
				<!-- SMILING FACE CERAMIC HAND -->
				<img class="findable" data-findable-type="key" src="images/key_bird.png" alt="" style="rotate: -78deg; left: -3px; top: 345px;">
				
				<button id="hey-hand" class="clipped interactive container" style="left: 57px; top: 348px; scale: .800;">
					<img src="images/face_hand_smile.png" alt="">
					<img class="hover-hide" src="images/face_hand.png" alt="">
				</button>
				<img src="images/etoile.png" class="passthrough" alt="" style="left: 11px; top: 510px; rotate: -20deg; scale: .800;">
				
				<div class="container" style="left: 648px; top: 149px;">
					<img src="images/unicorn_shield.png" alt="">
					<div class="findable container clipped" data-findable-type="crown">
						<img src="images/unicorn_shield_crown.png" alt="">
						<div class="clip-area" style="width: 72px; height: 43px; left: 82px; top: -5px;"></div>
					</div>
				</div>
				<img src="images/bead_red_swirl.png" alt="" style="left: 754px; top: 464px;">
				<img src="images/lily_perfume.png" alt="" style="left: 808px; top: 364px;">
				
				<img src="images/arion_horse.png" alt="" style="left: 176px; top: 627px; rotate: 29deg; scale: .800;">
				
				<!-- UPPER LEFT -->
				
				<div class="container" style="left: -128px; top: -274px; rotate: 11deg; scale: .800;">
					<img src="images/secret_teachings_of_all_ages.png" alt="">
					<img class="findable" data-findable-type="key" src="images/secret_teachings_of_all_ages_key.png" alt="" style="clip-path: polygon(36% 28%, 40% 40%, 30% 41%, 29% 28%);">
					<img class="findable" data-findable-type="moon" src="images/secret_teachings_of_all_ages_moon1.png" alt="" style="clip-path: polygon(70% 29%, 69% 37%, 62% 37%, 63% 29%);">
					<img class="findable" data-findable-type="moon" src="images/secret_teachings_of_all_ages_moon2.png" alt="" style="clip-path: polygon(79% 39%, 78% 47%, 71% 48%, 71% 39%);">
					<div class="findable container clipped" data-findable-type="crown">
						<img src="images/secret_teachings_of_all_ages_crown.png" alt="">
						<div class="clip-area" style="width: 60px; height: 35px; top: 252px; left: 250px;"></div>
					</div>
				</div>
				<div class="container" style="left: -381px; top: -163px; scale: .7;">
					<img src="images/wilhelm_pantomime.png" alt="" >
					
					<div class="findable container clipped" data-findable-type="moon">
						<img src="images/wilhelm_pantomime_moon.png" alt="" style="filter: none;">
						<div class="clip-area" style="width: 100px; height: 108px; left: 237px; top: -8px;"></div>
					</div>
				</div>
				<!-- CELESTIAL BOOK -->
				<button class="book interactive container" style="width: 220px; height: 310px; rotate: -11deg; left: -171px; top: 74px;">
					<div class="back"><img src="images/books/astronomy_observation.png" alt=""></div>
					<!-- inner pages here, in reverse order -->
					<div class="page pageInner"><img src="images/books/mallet_11.png" alt=""></div>
					<div class="page pageInner"><img src="images/books/mallet_02.png" alt=""></div>
					<div class="page pageInner"><img src="images/books/mallet_48.png" alt=""></div>
					<div class="page pageInner"><img src="images/books/mallet_34.png" alt=""></div>
					<div class="page pageInner"><img src="images/books/mallet_24.png" alt=""></div>
					<div class="page pageInner"><img src="images/books/mallet_23.png" alt=""></div>
					<div class="page pageInner"><img src="images/books/mallet_title.png" alt=""></div>
					<div class="page pageInner flip"><img src="images/books/mallet_cover.png" alt=""></div>
					<!-- end inner pages -->
					<div class="page page4"><img src="images/books/mallet_blank_5.png" alt=""></div><!--#5-->
					<div class="page page3"><img src="images/books/mallet_blank_2.png" alt=""></div><!--#2-->
					<div class="page page2"><img src="images/books/mallet_blank_1.png" alt=""></div><!--#6-->
					<div class="page page1"><img src="images/books/mallet_blank_1.png" alt=""></div><!--#1-->
					<div class="front"><img src="images/books/astronomy_observation.png" alt=""></div>
				</button>
				
				<!-- MORAVIAN STAR WINDOW -->
				<div class="wrapper" style="left: -395px; top: 362px;"><div class="window window-50 window-round">
					<div class="window-scene"></div>
					<img src="images/moravian_star_frame.png" alt="" style="width:272px;">
				</div></div>
				
				<!----------------- LEFT SIDE ------------------>
				<img src="images/shark_egg.png" alt="" style="rotate: -24deg; left: -420px; top: 506px; scale: .800;">
				<img src="images/shell_charm.png" alt="" style="left: -398px; top: 1259px; scale: .800;">
				<a id="snailfish" class="interactive container glow-focus" href="/shrines/snailfish" style="rotate: -10deg; left: -393px; top: 983px;">
					<div class="paper-popout top"><span>Snailfish</span></div>
					<img src="images/snailfish_swirei.png" alt="">
				</a>
				<img src="images/greek_star_necklace.png" class="passthrough" alt="" style="rotate: -45deg; left: -513px; top: 929px; scale: .800;">
				<img src="images/cat_bite.jpg" alt="" style="rotate: 21deg; left: -180px; top: 835px; scale: .800;">
				<img src="images/kind_to_animals.png" alt="" style="left: -30px; top: 804px; scale: .800;">
				
				<!-- LOBSTER BOX -->
				<div id="lobster-box" class="container" style="left: -569px; top: 1150px; scale: .800;">
					<img src="images/lobster_box_back.png" alt="">
					<div class="contents"><div class="popup">
						<img src="images/lobster_brooch.png" alt="" style="left: 117px; top: 274px; scale: .800; rotate: -54deg;">
					</div></div>
					<img src="images/lobster_box.png?fileversion=20261211" alt="">
					<button class="top">
						<div class="interactive-area"></div>
						<img src="images/lobster_box_top.png" alt="">
					</button>
				</div>
				<img src="images/whale_bone.png" alt="" style="left: -315px; top: 1631px; rotate: 12deg; scale: .800;">
				
				<!----------------- BOTTOM LEFT ------------------>
				
				<!-- TAROT HERMIT -->
				<div class="container interactive clipped" style="left: -474px; top: 1813px; scale: .9; filter: none;">
					<img src="images/tarot_hermit.png" alt="" style="filter: var(--shadow);">
					<img class="hover-show" src="images/tarot_hermit_on.png" alt="">
					<div class="clip-area" style="clip-path: polygon(68% 54%, 28% 53%, 26% 13%, 35% 0%, 95% 0%, 98% 23%, 77% 32%);"></div>
				</div>
				
				<img src="images/star_goose.png" alt="" style="left: -69px; top: 1307px;">
				<img src="images/shell_flower.png" alt="" style="left: -329px; top: 1685px; scale: .800;">
				
				<!--<img src="images/table.png" alt="" style="left: -377px; top: 2020px; scale: .800;">-->
				
				<img src="images/soprano_scream.png" alt="" style="rotate: 19deg; left: 82px; top: 1684px;">
				<img src="images/swan_bead.png" alt="" style="rotate: 20deg; left: 213px; top: 1645px;">
				<img src="images/louisville_bottle.png" alt="" style="left: 175px; top: 1795px; scale: .800;">
				<img src="images/fat_ant.png" alt="" style="left: 169px; top: 2000px; rotate: 130deg;">
				<div id="insect-lamp" class="container clipped"
				onclick="this.querySelector('.light').classList.toggle('hidden');" style="left: -193px; top: 1461px; scale: .800">
					<div class="light hidden"></div>
					<img src="images/insect_lamp.png" alt="">
				</div>
				<img src="images/ancient_idol.png" alt="" style="left: -198px; top: 2004px; scale: .800;">
				
				<div class="container" style="left: -110px; top: 2133px;">
					<img src="images/suits_die.png" alt="">
					<img class="findable" data-findable-type="crown" src="images/suits_die_crown.png" alt="">
				</div>
				
				<!-- POKEMON BOOK -->
				<a href="/shrines/pokemon" class="book" style="rotate: -8deg; left: 311px; top: 1605px;">
					<div class="paper-popout"><span>Pokemon Shrine</span></div>
					<div class="back"><img src="images/books/pokemon_cover.png" alt=""></div>
					<!-- inner pages here, in reverse order -->
					<div class="page pageInner"><img src="images/books/pokemon_2.png" alt=""></div>
					<div class="page pageInner flip"><img src="images/books/pokemon_1.png" alt=""></div>
					<!-- end inner pages -->
					<div class="page page4"><img src="images/books/blank_5.png" alt=""></div><!--#5-->
					<div class="page page3"><img src="images/books/blank_2.png" alt=""></div><!--#2-->
					<div class="page page2"><img src="images/books/blank_1.png" alt=""></div><!--#6-->
					<div class="page page1"><img src="images/books/blank_1.png" alt=""></div><!--#1-->
					<div class="front"><img src="images/books/pokemon_cover.png" alt=""></div>
				</a>
				
				<!----------------- BOTTOM CENTER ------------------>
				
				<div id="grandfather-clock" class="container" style="left: 175px; top: 1955px; scale: .850;">
					<?php
						require_once $_SERVER["DOCUMENT_ROOT"]."/codefiles/moonphase/moonphase.inc.php";
						$moondata = phase();
						$MoonAgeFraction	= round( ($moondata[2] / 29.5), 2 );
					?>
					<img src="images/grandfather_clock/face.png" alt="">
					<img src="images/grandfather_clock/moondial.png" alt="" style="left: 20.5%; top: 8.3%; z-index: -1;
						rotate: <?php echo ($MoonAgeFraction * 164) + 20; ?>deg">
				</div>
				
				<img class="passthrough" src="images/black_wing.png" alt="" style="left: -544px; top: 2227px; rotate: -29deg; transform: scaleX(-1); scale: .800;">
				<img src="images/pressed_flower_tulip.png" alt="" style="left: -107px; top: 2045px; rotate: 4deg; scale: .800;">
				<img class="passthrough" src="images/memento_mori.png" alt="" style="left: -472px; top: 2091px; scale: .800;">
				<img src="images/wax_cat.png" alt="" style="left: -421px; top: 2400px; scale: .800;">
				
				<div class="container" style="left: 60px; top: 2273px; scale: .800;">
					<img src="images/lion_puppet.png" alt="">
					<div class="findable container clipped" data-findable-type="crown">
						<img src="images/lion_puppet_crown.png" alt="">
						<div class="clip-area" style="width: 66px; height: 70px; top: -7px; left: 70px;"></div>
					</div>
				</div>
				
				<img src="images/bug_paper_dolls.png" alt="" style="left: 992px; top: 1900px;">
				<img src="images/knotwork_cats.png" alt="" style="left: 892px; top: 1998px; scale: .800;">
				
				<img class="findable" data-findable-type="moon" src="images/moon_embroidery.png" alt="" style="left: 1073px; top: 2147px; rotate: -7deg; scale: .800;">
				<img src="images/zsolnay_cat.png" alt="" style="left: 865px; top: 2188px; scale: .800;">
				
				<!----------------- BOTTOM RIGHT ------------------>
				
				<!-- black fern ribbon -->
				<div class="vertical-ribbon" style="left: 2124px; top: 442px; height: calc(var(--page-height) * 1.5); width: 90px;"></div>
				
				<img class="findable" data-findable-type="humanimal" src="images/walters_hours.png" alt="" style="left: 1072px; top: 2457px; rotate: 0deg; scale: .800;">
				
				<!-- GOLD RECTANGLE WINDOW -->
				<div class="wrapper" style="left: 1536px; top: 1239px;"><div class="window window-80">
					<div class="window-scene"></div>
					<img src="images/gold_frame.png" alt="" style="width:280px;">
				</div></div>
				<img src="images/ceramic_cat.png" alt="" style="left: 1661px; top: 1382px;">
				
				<div class="findable container clipped" data-findable-type="key" style="rotate: 32deg; left: 1787px; top: 1435px; scale:.800;">
					<img src="images/key_spikey.png" alt="">
					<div class="clip-area" style="clip-path: polygon(100% 92%, 51% 100%, 27% 100%, 0% 20%, 0% 0%, 78% 0%, 79% 23%, 62% 35%, 62% 56%, 100% 58%);"></div>
				</div>
				
				<!-- ROUND PEARL PAINTED EYE BROOCH -->
				<button style="left: 1489px; top: 1565px;">
					<img src="images/pearl_eye_left.png" alt="" style="border-radius: 50%;">
					<img class="hover-hide" src="images/pearl_eye.png" alt="" style="border-radius: 50%;">
				</button>
				
				<img src="images/night_photo.jpg" alt="" style="rotate: -12deg; left: 1899px; top: 1291px; scale: .800">
				
				<img class="passthrough" src="images/hedgehog_shaker.png" alt="" style="left: 1445px; top: 1795px;">
				<img src="images/green_orb.png" alt="" style="left: 1865px; top: 1511px;">
				<img class="findable" data-findable-type="humanimal" src="images/fat_caterpillar.png" alt="" style="rotate: 10deg; left: 1865px; top: 1813px;">
				
				<img class="findable" data-findable-type="moon" src="images/moon_lady.png" alt="" style="left: 1480px; top: 2104px; scale: .800; clip-path: polygon(59% 0%, 76% 0%, 100% 16%, 100% 52%, 64% 100%, 23% 100%, 0% 74%, 0% 63%, 45% 43%);">
				
				<img src="images/buccellati_bug.png" alt="" style="left: 1481px; top: 1910px; scale: .800;">
				
				<img src="images/ornate_ship_chain.png" alt="" style="z-index: -1; left: 1720px; top: 1390px; scale: .800;">
				<button id="ship" class="interactive swing-animate" style="left: 1540px; top: 1636px; scale: .800;">
					<img class="passthrough" src="images/ornate_ship.png" alt="">
				</button>
				
				<!----------------- TOP RIGHT ------------------>
				<!-- SPOONS STACK -->
				<button class="spoons interactive container" style="left: 1779px; top: -5px;">
					<img src="images/spoon_3.png" alt="">
					<img src="images/spoon_2.png" alt="">
					<img src="images/spoon_1.png" alt="">
				</button>
				
				<img src="images/coin_pile.png" alt="" style="left: 1294px; top: -140px; rotate: 25deg; scale: .800">
				
				<a id="jack-box" href="toys" target="_self" class="container" style="left: 1904px; top: 220px;">
					<div class="paper-popout left"><span>Toy Trinkets</span></div>
					<img class="hover-hide" src="images/jack_box_closed.png" alt="">
					<img class="hover-show" src="images/jack_box_open.png" alt="" style="pointer-events: none;">
				</a>
				<img class="passthrough" src="images/bleeding_heart.png" alt="" style="left: 1829px; top: 300px; scale: .800">
				
				<img src="images/green_glass_lanterns.png" alt="" style="left: 1485px; top: -200px; scale: .800;">
				
				<!-- TINY TOPPERS -->
				<img src="images/button_ivory.png" style="left: 708px; top: 489px;" alt="">
				<img src="images/ammonite_worm.png" alt="" style="left: 1478px; top: 460px;">
				
				<img src="images/mirror_blue_star_sm.png" alt="" style="top: 548px; left: 303px;">
				<img src="images/mirror_blue_sun.png" alt="" style="top: 538px; left: 712px;">
				<img src="images/mirror_silver_moon.png" class="findable" data-findable-type="moon" alt="" style="top: 975px; left: 634px;">
				
				<!-- FINGER POT -->
				<div class="pot" style="left: 666px; top: 1575px;">
					<img class="back" src="images/finger_pot_back.png" alt="">
					<div class="contents"><div class="content-wrapper">
						<img src="images/taxidermy_rat.png" alt="">
					</div></div>
					<button class="front"><img src="images/finger_pot_front.png" alt=""></button>
				</div>
				
				<img src="images/skeleton_gaze.png" alt="" style="left: 1911px; top: 962px;">
				<img src="images/ivory_ring.png" alt="" style="left: 1739px; top: 1111px;">
				<img src="images/dark_cicada.png" alt="" style="left: 2079px; top: 869px; rotate: -40deg;">
				
				<!-- DICE BOX -->
				<button class="dice-box" style="rotate: -25deg; left: 1523px; top: 1097px; scale: .800;">
					<img class="inner" src="images/dice_box_inner.png" alt="">
					<img class="outer" src="images/dice_box_outer.png" alt="">
				</button>
				
				<!-- SPIRIT PHOTOGRAPHY BOOK -->
				<button id="spirit-book" class="book interactive container" style="width: 220px; height: 330px; rotate: 10deg; left: 1750px; top: 676px;">
					<div class="back"><img src="images/books/spirit_photography.png" alt=""></div>
					<!-- inner pages here, in reverse order -->
					<div class="page pageInner"><img src="images/books/spirit_photography_3.png" alt=""></div>
					<div class="page pageInner"><img src="images/books/spirit_photography_blank.png" alt=""></div>
					<div class="page pageInner"><img src="images/books/spirit_photography_2.png" alt=""></div>
					<div class="page pageInner flip"><img src="images/books/spirit_photography_1.png" alt=""></div>
					<!-- end inner pages -->
					<div class="page page5"><img src="images/books/spirit_photography_blank.png" alt=""></div><!--#3-->
					<div class="page page3"><img src="images/books/spirit_photography_blank.png" alt=""></div><!--#2-->
					<div class="page page1"><img src="images/books/spirit_photography_blank.png" alt=""></div><!--#1-->
					<div class="page page2"><img src="images/books/spirit_photography_blank.png" alt=""></div><!--#6-->
					<div class="page page4"><img src="images/books/spirit_photography_blank.png" alt=""></div><!--#5-->
					<div class="page page6"><img src="images/books/spirit_photography_blank.png" alt=""></div><!--#4-->
					<div class="front"><img src="images/books/spirit_photography.png" alt=""></div>
				</button>
				
				<!-- FOLLOWING EYES -->
				<!-- bottom left eye -->
				<div class="eye-wrapper" style="rotate: -10deg; left: 285px; top: 1459px; scale: .800;">
					<img class="bottom" src="images/eye_bead_bottom.png" alt="">
					<img class="pupil" src="images/eye_bead_center.png" alt="">
					<img class="top" src="images/eye_bead_top.png" alt="">
				</div>
				<!-- top right eye -->
				<div class="eye-wrapper" style="rotate: 15deg; left: 1936px; top: -37px; scale: .800;">
					<img src="images/gem_snake.png" alt="" style="rotate: -8deg; left: -80px; top: 37px;">
					<img class="bottom" src="images/eye_bead_bottom.png" alt="">
					<img class="pupil" src="images/eye_bead_center.png" alt="">
					<img class="top" src="images/eye_bead_top.png" alt="">
				</div>
				<!-- following eye script -->
				<script src="follow-eye.js?fileversion=20261004"></script>
				
				<!-- MEDIEVAL SPINNING WINDOW -->
				<div class="wrapper" style="left: -50px; top: 930px; border-radius: 50%;"><div class="window window-50 window-round" style="overflow: hidden;">
					<div class="window-scene"></div>
					<div class="outer container" id="medieval-frame-rotate" style="pointer-events: initial; transform: rotate(0deg);">
						<img src="images/medieval_frame_outer.png" alt="">
						<div class="findable container clipped" data-findable-type="moon">	
							<img src="images/medieval_frame_moon.png" alt="">
							<div class="clip-area" style="position: absolute; left: 30px; top: 194px; width: 80px; height: 62px;"></div>
						</div>
					</div>
					<img class="inner" src="images/medieval_frame_inner.png" alt="">
				</div></div>
				<!-- rotate medieval frame outer part on hover -->
				<script>
					(()=>{
						let f = document.getElementById('medieval-frame-rotate');
						let container = document.getElementById('medieval-frame-rotate').parentNode;
						container.addEventListener("mouseenter", rotateFrame);
						container.addEventListener("touchstart", rotateFrame);
						function rotateFrame() {
							let r = Number(f.style.transform.replaceAll("rotate(","").replaceAll("deg)","").replaceAll(" ",""));
							r += 45;
							f.style.transform = "rotate(" + r + "deg)";
						}
					})();
				</script>
				
				<!-- TOP EDGE -->
				<img class="passthrough" src="images/tall_tapestries.png" alt="" style="left: 758px; top: -122px;">
			</div>
		</div></main>
	</body>
	<!--------------END BODY------------->
	
	<!-- script to update findable counts -->
	<script>findables.initElements();</script>
	
	<!-- script to set up swinging animations -->
	<script>
	function swingAnimate(el) {
		function swing() {
			if (!el.classList.contains("swing")) {
				el.classList.add("swing");
				setTimeout(()=>{ el.classList.remove("swing"); }, 820);
			}
		}
		el.addEventListener("mouseover",swing);
		el.addEventListener("click",swing);
		el.addEventListener("touchdown",swing);
		el.addEventListener("focus",swing);
	}
	(()=>{
		let els = document.getElementsByClassName('swing-animate');
		for (let i = 0; i < els.length; i++) {
			swingAnimate(els[i]);
		}
	})();
	</script>
	
	<!-- script to enable the dragging movement -->
	<script src="trinkets-draggable.js?fileversion=20261230"></script>
	<!-- script for book behavior -->
	<script src="book.js?fileversion=20261004"></script>
</html>