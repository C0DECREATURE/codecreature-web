<!DOCTYPE html>
<html lang="en">
	<head>
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		
		<title>graphix collection!!</title>
		
		<script>const specificWarnings = ["flashing","gore"];</script>
		
		<!-- universal base javascript -->
		<script src="/codefiles/required.js?fileversion=20260410"></script>
		<!-- universal base css -->
		<link href="/codefiles/required.css?fileversion=20260410" rel="stylesheet" type="text/css"></link>
		
		<!-- page settings -->
		<script src="/codefiles/page-settings.min.js?fileversion=20260410"></script>
		
		<!-- fonts -->
		<link href="/fonts/DSDigital/stylesheet.css" rel="stylesheet" type="text/css">
		
		<!--full image view-->
		<script src="/codefiles/full-image.js"></script>
		
		<!-- jQuery -->
		<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
		<!-- masonry package for image grid layout -->
		<script src="https://unpkg.com/masonry-layout@4/dist/masonry.pkgd.min.js"></script>
		<!-- image loader package -->
		<script src="https://unpkg.com/imagesloaded@5/imagesloaded.pkgd.min.js"></script>
		
		<script>
			$(document).ready(function(){
				
				// init Masonry
				var $grid = $('.img-grid').masonry({
					// options
					itemSelector: '.m-item',
					columnWidth: 5
				});
				// layout Masonry after each image loads
				$grid.imagesLoaded().progress( function() {
				  $grid.masonry('layout');
				});
				
			});
		</script>
		
		<!-- typing quirk alt text -->
		<script src="/codefiles/typing-quirks.min.js?fileversion=20260410"></script>
		<!-- svg icons -->
		<script src="/graphix/svg-icons/svg-icons.js?fileversion=20260410" id="svg-icons-js"></script>
		
		<!--hexagon stamps css-->
		<link href="/graphix/stamps/hexagon/style.css?fileversion=20260410" rel="stylesheet" type="text/css" media="all">
		
		<!-- freezeframe.js -->
		<link rel="stylesheet" href="https://unpkg.com/freezeframe@3.0.10/build/css/freezeframe_styles.min.css">
		<script type="text/javascript" src="https://unpkg.com/freezeframe@3.0.10/build/js/freezeframe.pkgd.min.js"></script>
		
		<!-- this page's stylesheet -->
		<link href="style.css?fileversion=20261023" rel="stylesheet" type="text/css" media="all">
		<!-- this page's javascript -->
		<script src="script.js?fileversion=20261023"></script>
	</head>
	
	<!-----------BODY------------------->
	<body>
		<!-- title -->
		<header>
			<!-- for screenreaders/keyboard navigation -->
			<a class="skip-to-content" href="#summary" tabindex="1">skip to content</a>
			
			<h1>
				<img src="/graphix/deco/spinning-disc.gif" alt="">
				graphix collection
				<img src="/graphix/deco/spinning-disc.gif" alt="">
			</h1>
			
			<nav class="nav">
				<button class="btn-strip dropdown-btn">navigation</button>
				<div class="navlinks">
					<a href="/home">home</a>
					<a href="#summary">top</a>
					<a href="/links/#clubs">cliques</a>
				</div>
			</nav>
			
			<button id="freezeframe-button" class="hidden" onclick="toggleFreezeframe();">pause</button>
		</header>
		
		
		<div class="summary tq-format" id="summary">
			
			<div>
				<h4>info</h4>
				some of these <u class="tq" data-txt="r"><span class="sr-only">are</span><span aria-hidden="true">r</span></u> old web media or have <u class="tq-nep tq" data-txt="b33n"><span class="sr-only">been</span><span aria-hidden="true">b33n</span></u> passed around so much the source is difficult <u class="tq" data-txt="2"><span class="sr-only">to</span><span aria-hidden="true">2</span></u> find. sources <u class="tq" data-txt="r"><span class="sr-only">are</span><span aria-hidden="true">r</span></u> linked when <u class="tq" data-a="possible" data-txt="pawssible"><span class="sr-only">possible</span><span aria-hidden="true">pawssible</span></u>!!
				
				<p>
					images on this page <u class="tq">r</u> not mine unless stated otherwise
				</p>
			</div>
			
			<div id="rules">
				<h4>usage rights</h4>
				<ol>
					<li>
						save images and rehost, <strong>no hotlinking!</strong>
					</li>
					<li>
						<strong>click images</strong> <u class="tq">2</u> check if a creator is linked. follow their credit rules!
					</li>
					<li>
						<strong>credit appreciated but not required</strong> <u class="tq">4</u> my graphics on this page
					</li>
					<li>
						<u class="tq" data-a="please">pls</u> <strong>do not</strong> use images from elsewhere on my site without <u class="tq" data-a="permission">purrmission</u> (unless otherwise specified)
					</li>
					<li>
						feel free <u class="tq">2</u> <strong>copy my alt text</strong> descriptions!
					</li>
				</ol>
			</div>
			
		</div>
		
		<?php
		// replace quotes in string with html safe character
		function replaceQuotes($str) { return str_replace('"',"&quot;",$str); }
		
		/* image array format:
		["path"=>"",
			"credLink"=>"","credLabel"=>"",
			"alt"=>"",
			"caption"=>"",
			"wrapper"=>[],],
		*/
		
		// insert image based on given type string and image data array
		function insertImage($type,$img) {
			if (isset($img["wrapper"])) {
				?><div class="img-wrapper<?php foreach ($img["wrapper"] as $class) { echo " $class"; } ?>"><?php
			}
			?><img src="/graphix/<?php echo "$type/".$img["path"]; ?>"
				alt="<?php echo replaceQuotes($img["alt"]); ?>"<?php
				if (!empty($img["credLink"])) echo " data-credit=\"".replaceQuotes($img["credLink"])."\"";
				if (!empty($img["credLabel"])) echo " data-credit-label=\"".replaceQuotes($img["credLabel"])."\"";
				if (!empty($img["caption"])) echo " data-caption=\"".replaceQuotes($img["caption"])."\"";
			?>><?php
			if (isset($img["wrapper"])) { ?></div><?php }
		}
		?>
		
		<!-- main content container -->
		<div class="main-container">
			
			<!-- stamps and bumper stickers column -->
			<div class="section-wrapper">
				<!-- stamps -->
				<section class="section" id="stamps">
					<header>
						<h3>stamps</h3>
					</header>
					<button class="btn scale-btn" onclick="sectionScale2x(this);">2x</button>
					<div class="gallery block-grid">
						<?php
						$stamps_arr = [
							["path"=>"autistic_endeavors.gif",
								"alt"=>"\"Good luck in your autistic endeavors\" stamp in black text on wood grain background.",],
							["path"=>"borgor.gif",
								"alt"=>"Stamp of a tiny shark randomly moving around a burger in dark blue water. Small text above reads \"borgor\" (sic).",],
							["path"=>"cat_pupils.gif",
								"alt"=>"Stamp of a black cat with its pupils expanding and contracting.",],
							["path"=>"cat_typist.gif",
								"alt"=>"Animated stamp of a photorealistic tabby cat ina tie typing on an old computer.",],
							["path"=>"fury_devils.png",
								"alt"=>"Misspelled stamp reading \"furys are the devels pets\" (furries are the devil's pets) in black and red text with upside-down crosses.",],
							["path"=>"game_over.gif",
								"alt"=>"Stamp of a PC error window that glitches rapidly and then says \"game over\" in red text on black background.",
								"wrapper"=>["center"]],
							["path"=>"internet_cool.png",
								"alt"=>"\"The Internet is cool because\" stamp with the end of the sentence trailing off the edge. It has a black background and rainbow border.",],
							["path"=>"make_bad_art.gif",
								"alt"=>"\"make bad art\" stamp in a fun font with a smiley face. Every part of the stamp is flashing different neon colors.",],
							["path"=>"beads.png",
								"credLink"=>"https://www.deviantart.com/crypticgoth/art/059-696478286","credLabel"=>"crypticgoth",
								"alt"=>"Rainbow pony beads stamp.",
								"caption"=>""],
						];
						foreach ($stamps_arr as $stamp) { insertImage("stamps",$stamp); }
						?>
						<img src="/graphix/stamps/blue-red-squiggles.png" alt="blue and red squiggle pattern stamp"
							data-credit="https://www.deviantart.com/bunsona/art/5-599984670"
							data-credit-label="bunsona">
						<img src="/graphix/stamps/depressed-pizza-cat-kin.png" alt="'depressed pizza cat kin' stamp with picture of cat with watery eyes holding a slice of pizza in its mouth"
							data-credit="https://www.deviantart.com/darkishweb/art/depressed-pizza-cat-kin-f2u-stamp-721465846"
							data-credit-label="darkishweb">
						<img src="/graphix/stamps/giant-rat.png" alt="'giant rat' stamp with low-poly 3D model of a rat">
						<img src="/graphix/stamps/hands-you-a-very-small-cat.gif" alt="'*hands you a very small cat*' stamp with rapidly flashing solid primary colors background"
							data-credit="https://www.deviantart.com/murderawrz/art/stamp-again-so-sorry-omfgggggggggggggggggggggggggg-814331176"
							data-credit-label="murderawrz">
						<img src="/graphix/stamps/heck-yea-worm-on-string.gif" alt="'heck yea worm on string' stamp with picture of worm on string flashing rapidly in bright colors"
							data-credit="https://www.deviantart.com/100ghosts/art/Heck-Yea-Worm-On-String-793381668"
							data-credit-label="100ghosts">
						<div class="img-wrapper center vcenter">
							<img src="/graphix/stamps/i-am-an-alien-swirl.gif" alt="'I am an alien' stamp with slowly swirling blue, purple, and pink background."
								data-credit="https://www.deviantart.com/majikkanbeingsunite/art/Alien-stamp-603875316"
								data-credit-label="MajikkanBeingsUnite">
						</div>
						<img src="/graphix/stamps/i-drink-glitter-glue.png" alt="'I drink glitter glue' stamp with smiling emoticon and glitter rainbow background."
							data-credit="https://www.deviantart.com/goatglam/art/Glitter-glue-connoisseur-FTU-810633546"
							data-credit-label="goatglam">
						<img src="/graphix/stamps/im-lov-sanic.gif" alt="'im lov ssanic hedghag' (sic) stamp (misspelling of 'i love Sonic Hedgehog') with poorly drawn animated Sonic face smiling, blinking, sticking his tongue out, and blushing."
							data-credit="https://www.deviantart.com/requiemblanchett/art/sonic-stamp-ftu-790356091"
							data-credit-label="requiemblanchett">
						<img src="/graphix/stamps/minecraft-is-gay-culture.png" alt="'minecraft is gay culture' stamp with dirt block background"
							data-credit="https://www.deviantart.com/iceofwaterflock/art/minecraft-is-gay-culture-765560485"
							data-credit-label="IceOfWaterflock">
						<img src="/graphix/stamps/nepeta-caramelldansen.gif" alt="caramelldansen nepeta leijon stamp covered in sparkles"
							data-credit="https://www.deviantart.com/stu-pixels/art/619-823529114"
							data-credit-label="stu-pixels">
						<img src="/graphix/stamps/not-immune-to-propoganda-garf.png" alt="'you are not immune to propoganda' stamp written over garfield's face">
						<img src="/graphix/stamps/owo-red-green.png" alt="clashing neon 'owo' face emoticon stamp in clashing red, yellow, and green"
							data-credit="https://www.deviantart.com/rosegoldscrub/art/FINNA-HIT-THAT-OWO-811130191"
							data-credit-label="RoseGoldScrub">
						<img src="/graphix/stamps/pikachu-nyancat.gif" alt="running pikachu as nyancat stamp">
						<img src="/graphix/stamps/queer-bouncy-rainbow.gif" alt="colorful leopard print 'queer' stamp">
						<img src="/graphix/stamps/sillybands-rainbow.png" alt="photo of rainbow sillybands on a person's arm stamp"
							data-credit="https://www.deviantart.com/heirl00m/art/aesthetic-stamp-50-810912374"
							data-credit-label="heirl00m">
						<img src="/graphix/stamps/this-cat-thinks-ure-12-10.png" alt="'this cat thinks u're 12 out of 10' stamp with a badly drawn cat showing its butt and yellow sparkles on white background."
							data-credit="https://www.deviantart.com/toxicstamps/art/best-motivational-stamp-611918626"
							data-credit-label="ToxicStamps">
						<img src="/graphix/stamps/totally-rad-flash.gif" alt="retro flickering 'totally rad' stamp on black background">
						<img src="/graphix/stamps/tubular.gif" alt="'tubular' stamp with flashing text and purple triangles on hot pink background"
							data-credit="https://www.deviantart.com/rosegoldscrub/art/wanna-be-80s-cool-kid-811141061"
							data-credit-label="RoseGoldScrub">
						<img src="/graphix/stamps/tuna-juice-is-delicious.gif" alt="'tuna juice is delicious' stamp with green checkmark over an image of canned tuna on white background."
							data-credit="https://www.deviantart.com/azrael-legna/art/Stamp-Tuna-juice-is-delicious-708563514"
							data-credit-label="azrael-legna">
						<img src="/graphix/stamps/weird-spiral.webp" alt="stamp with the word 'weird' spinning around on a swirling yellow background. the letters and border are brightly colored."
							data-credit="https://www.deviantart.com/rogue-ranger/art/Weird-Stamp-611849893"
							data-credit-label="rogue-ranger">
						<img src="/graphix/stamps/worm-gay-flag.png" alt="green worm on a string over the gay flag stamp">
						<img src="/graphix/stamps/centipede-rave.gif" alt="realistic centipede dancing on flashing rainbow texture stamp"
							data-credit="https://www.deviantart.com/nano7e2/art/centipede-stamp-651178332"
							data-credit-label="nano7e2">
						<img src="/graphix/stamps/do-what-you-want-forever.png" alt="'do what you want forever' stamp with white text on neon rainbow background."
							data-credit="https://www.deviantart.com/toxicyuri/art/dwywf-stamp-986424367">
						<img src="/graphix/stamps/want-to-believe-mms.gif" alt="'I want to believe' stamp with dancing red M&M mascot and heart emoji in front of a purple starry background"
							data-credit="https://www.deviantart.com/skeletonnekogems12/art/The-Truth-Is-Out-There-643187330"
							data-credit-label="SkeletonNekoGems12">
						<img src="/graphix/stamps/my-sanctuary-is-a-biohazard.jpg" alt="'my sanctuary is a biological hazard' stamp with a large yellow biohazard symbol on dark yellow background."
							data-credit="https://www.deviantart.com/big-argonian/art/Bio-hazard-stamp-72460858"
							data-credit-label="big-argonian">
						<img src="/graphix/stamps/gay-clown.png" alt="'gay clown' stamp. the text is in multicolored 3D bubble letters on a black background."
							data-credit="https://www.deviantart.com/clairskiller/art/Stamp1-817887117"
							data-credit-label="ClairsKiller">
						<img src="/graphix/stamps/fruit.png" alt="assorted cartoon fruits stamp with dark purple background and green border"
							data-credit="https://www.deviantart.com/bunsona/art/fruit-599986503"
							data-credit-label="bunsona">
						<img src="/graphix/stamps/clown-license.gif" alt="'clown license' stamp with a smiling clown emoticon between flashing rainbow arches. it has red text on a white background with dark blue border."
							data-credit="https://www.deviantart.com/xxalienat7elevenxx/art/F2U-ANIMATED-CLOWN-LICENSE-STAMP-948655264"
							data-credit-label="XxAlienAt7ElevenxX">
						<div class="img-wrapper center">
							<img src="/graphix/stamps/anti-internet.gif" alt="'anti internet, fuck the internet hate it so much' stamp. The text is Comic Sans in bright clashing colors, and runs off the bottom edge.">
						</div>
						<img src="/graphix/stamps/theyll-be-sorry.png" alt="'They'll all be sorry once i get my life together' stamp.">
						<div class="img-wrapper center vcenter">
							<img src="/graphix/stamps/cat-irl.gif" alt="'Cat IRL' stamp with a gray tabby cat in front of a sparkly blue background with a red stamp border.">
						</div>
						<img src="/graphix/stamps/garf-yknow.png" alt="Garfield the cartoon cat doing a gay limp wrist pose with a gay flag overlay."
							data-credit="https://killing-machine.neocities.org/"
							data-credit-label="killing-machine">
						<img src="/graphix/stamps/garf_caffeine.png" alt="Garfield the cartoon cat grinning manically with a cup of coffee."
							data-credit="https://deviantart.com/destinysgrace"
							data-credit-label="DestinysGrace">
						<img src="/graphix/stamps/garf_spoon.png" alt="Garfield the cartoon cat sitting with a spoon and bowl of soup, eyes closed and smiling.">
						<img src="/graphix/stamps/garf_chainsaw.png" alt="Garfield the cartoon cat gleefully attacking a computer monitor with a chainsaw.">
						<img src="/graphix/stamps/garf_pirate.gif" alt="Garfield the cartoon cat and Odie the dog trick-or-treating in pirate costumes. They both smile with open mouths as candy falls into their bags.">
						<img src="/graphix/stamps/radiodontids.png" alt="'i heart radiodontids' stamp featuring realistic paleo art of an Anomalocaris"
							data-credit="https://www.deviantart.com/wishmasteralchemist/art/I-love-Radiodontids-540082950"
							data-credit-label="WishmasterAlchemist">
						<img src="/graphix/stamps/vampires-will-never-hurt-you.png" alt="'vampires will never hurt you' stamp with dark red text on black background">
						<div class="img-wrapper center vcenter">
							<img src="/graphix/stamps/lisa-frank-aliens.gif" alt="lisa frank aliens stamp">
						</div>
						<img src="/graphix/stamps/so-far-so-good.gif" alt="'so far so good' stamp with a tuxedo cat falling infinitely in front of a rainbow brick wall. there is a yellow smiley face in the corner.">
						<img src="/graphix/stamps/toy-centipede.png" alt="toy centipede on leaves stamp">
						<img src="/graphix/stamps/aesthetic.gif" alt="neon rapid shifting aesthetic stamp"
							data-credit="https://ninacti0n.neocities.org/graphics"
							data-credit-label="ninacti0n">
						<img src="/graphix/stamps/garfsplat.png" alt="stamp of garfield flattened like roadkill"
							data-credit="https://killing-machine.neocities.org/"
							data-credit-label="killing-machine">
						<img src="/graphix/stamps/pc-question.gif" alt="old pc stamp with brightly flashing question mark on screen and colorful zigzags emerging from monitor"
							data-credit="https://killing-machine.neocities.org/"
							data-credit-label="killing-machine">
						<img src="/graphix/stamps/cassette.png" alt="red casette tape with light blue label stamp">
						<img src="/graphix/stamps/cat_bw.png" alt="black stamp with thin white horizontal line that is shaped like a cat's head in the middle">
						<img src="/graphix/stamps/glitchy.png" alt="Blue and pink glitchy scan lines stamp.">
						<img src="/graphix/stamps/glow_stars.png" alt="Green glow-in-the-dark stars on purple background stamp.">
						<img src="/graphix/stamps/gnarp.png" alt="Stamp of Gnarp the photoshopped green alien cat on black background.">
						<img src="/graphix/stamps/going_online_to_act_silly.png" alt="'going online to act silly' stamp with low resolution emoji sitting behind PC monitor on light blue background">
						<img src="/graphix/stamps/neon_glitch_swirls.png" alt="Glitchy pixelated neon color swirls stamp with neon green border.">
						<img src="/graphix/stamps/neon_glitch_swirls_2.png" alt="Glitchy pixelated neon color swirls stamp with hot pink border.">
						<img src="/graphix/stamps/stuff_on_computer.png" alt="'I love to do stuff on the computer' stamp in plain black text on white background.">
						<img src="/graphix/stamps/anime_gateway.png" alt="'Anime is a gateway to canniballism' (sic) stamp in plain black text on neon green background.">
						<img src="/graphix/stamps/furbies.png" alt="furbies stamp with rainbow border">
						<img src="/graphix/stamps/gender_question.png" alt="'gender' stamp with many question marks in black text on white background. It has a lot of compression artifacts.">
						<img src="/graphix/stamps/monitor_warp.gif" alt="Computer monitor with shifting purple, pink, and teal screen display in front of a purple wall.">
						<img src="/graphix/stamps/queer_swirls.png" alt="'Queer' stamp written in green and teal bubble letters on a swirled pastel rainbow background.">
						<img src="/graphix/stamps/static.gif" alt="Multicolored screen static stamp.">
						<img src="/graphix/stamps/support_dizzy.gif" alt="'I support spinning around and getting really really dizzy' stamp on neon green and pink swirl background.">
						<img src="/graphix/stamps/worm_slut.gif" alt="Flashing stamp with 'this perosn is a slut for' (sic) written over a photo of a pink worm on a string. 'Slut' is written in large pink uppercase.">
						<img src="/graphix/stamps/fish_rings.gif" alt="colorful fish toy pixel art with a water ring toss game inside its body">
						<img src="/graphix/stamps/place_of_honor.gif" alt="Stamp with the long-term nuclear waste warning message requirements from the Sandia National Laboratories report, shown one line at a time in white text on black spiky background. It reads 'This place is a message... and part of a system of messages... pay attention to it! Sending this message was important to us. We considered ourselves to be a powerful culture. This place is not a place of honor... No highly esteemed deed is commemorated here... nothing valued is here. What is here was dangerous and repulsive to us. This message is a warning about danger. The danger is in a particular location... it increases towards a center... the center of danger is here... of a particular size and shape, and below us. The danger is still present, in your time, as it was in ours. The danger is to the body, and it can kill. The form of the danger is an emanation of energy. The danger is unleashed only if you substantially disturb this place physically. This place is best shunned and left uninhabited.'"
							data-credit="https://toyhou.se/16586814.blinkies-stamps-etc-f2u/21934560.blinkies"
							data-credit-label="GREAZYGUTS"
							data-caption="F2U without credit">
						<img src="/graphix/stamps/the_last_unicorn.png" alt="'The Last Unicorn' stamp with a screenshot from the animated film of a white unicorn looking up at the moon.">
						<img src="/graphix/stamps/sinners_winners.png" alt="'Sinners are winners' stamp with outlined red text on a flaming background.">
						<img src="/graphix/stamps/go_kitty_go.gif" alt=""
							data-credit="https://toyhou.se/34660252" data-credit-label="Hexmiel"
							data-caption="credit required">
						<img src="/graphix/stamps/dvd_bounce.gif" alt="Stamp of a dark TV screen with the DVD logo bouncing screensaver. Every time the logo hits an edge, it changes color."
							data-credit="https://toyhou.se/34660252" data-credit-label="Hexmiel"
							data-caption="credit required">
						<img src="/graphix/stamps/you_are_dead.png" alt="Blue and gray Windows popup stamp titled 'Virus detected' with the error message 'You are dead.' There is a pixel skull with pointed black ears/horns on either side of the message."
							data-credit="https://toyhou.se/34660252" data-credit-label="Hexmiel"
							data-caption="credit required">
						<img src="/graphix/stamps/half_evil.png" alt="'333 only half evil' stamp in red block text on black background with red stamp border."
							data-credit="https://toyhou.se/34660252" data-credit-label="Hexmiel"
							data-caption="credit required">
						<img src="/graphix/stamps/kiss_computers.png" alt=""
							data-credit="https://toyhou.se/34660252" data-credit-label="Hexmiel"
							data-caption="credit required">
						<img src="/graphix/stamps/buff_baby.gif" alt=""
							data-credit="https://www.deviantart.com/kezzi-rose"
							data-credit-label="Kezzi-Rose">
					</div>
					
					<h4>pokemon</h4>
					<div class="gallery block-grid">
						<img src="/graphix/stamps/snorunt.png" alt="Snorunt stamp featuring art from the Hidden Legends Pokemon card set."
							data-credit="https://www.deviantart.com/captain-chompers/art/Snorunt-Stamp-726653693"
							data-credit-label="Captain-Chompers">
						<img src="/graphix/stamps/latias_support.gif" alt="'I support Latias going nutz' stamp with pixel art of Latias, a red and white Pokemon, flailing around and saying 'yay' on blue background."
							data-credit="https://www.deviantart.com/vypor"
							data-credit-label="Vypor">
						<img src="/graphix/stamps/porygon_pink.gif" alt=""
							data-credit="https://www.deviantart.com/koolcroc/art/porygon-stamp-5-f2u-1211676364"
							data-credit-label="koolcroc">
						<img src="/graphix/stamps/shut_your_meowth.png" alt="'Shut your Meowth' stamp with a pixel sprite of Meowth the cat Pokemon on a light pink background."
							data-credit="https://www.deviantart.com/kezzi-rose"
							data-credit-label="Kezzi-Rose">
						<img src="/graphix/stamps/skitty_field.png" alt="Stamp with Skitty the pink cat Pokemon in a field of flowers."
							data-credit="https://www.deviantart.com/chocostarii/art/skitty-stamp-pixel-over-1176265694"
							data-credit-label="ChocoStarii"
							data-caption="F2U without credit">
						<img src="/graphix/stamps/porygon2.png" alt="Porygon Z Pokemon stamp with purple and pink computer code background"
							data-credit="https://www.deviantart.com/greenimagination/art/porygon-Z-stamp-671255881"
							data-credit-label="Greenimagination">
						<img src="/graphix/stamps/ekans_see.png" alt="'Ekans see clearly now the rain has gone' stamp with a pixel sprite of Ekans the purple snake Pokemon on a light green background."
							data-credit="https://www.deviantart.com/kezzi-rose"
							data-credit-label="Kezzi-Rose">
						<img src="/graphix/stamps/skitty_bounce.gif" alt=""
							data-credit="https://www.deviantart.com/fuzzyfinx/art/Skitty-Stamp-362799098"
							data-credit-label="Fuzzyfinks">
						<img src="/graphix/stamps/minior.png" alt=""
							data-credit="https://www.deviantart.com/verdictionist"
							data-credit-label="Verdictionist"
							data-caption="credit appreciated but not required">
						<img src="/graphix/stamps/perrserker.png" alt="Stamp of Perrserker the cat Pokemon shown shoulders up with white hearts on a brown background."
							data-credit="https://www.deviantart.com/virus-xenon"
							data-credit-label="Virus-Xenon">
						<img src="/graphix/stamps/porygon.gif" alt="stamp of a lightly bobbing Porygon 3D model in front of a slow-moving dark pink triangular tunnel pattern."
							data-credit="https://www.deviantart.com/greenimagination/art/Porygon-Stamp-671319645"
							data-credit-label="Greenimagination">
						<img src="/graphix/stamps/skitty_tail.gif" alt=""
							data-credit="https://www.deviantart.com/dawnredd/gallery/54171410/stamps"
							data-credit-label="DawnRedd">
						<img src="/graphix/stamps/skitty_3d.gif" alt=""
							data-credit="https://www.deviantart.com/dawnredd/gallery/54171410/stamps"
							data-credit-label="DawnRedd">
					</div>
					
					<h4>mine</h4>
					<div class="gallery block-grid">
						<img src="/graphix/stamps/sunningrocks_thunderclan.png" alt="'sunning-rocks belongs to thunderclan' stamp over the map art from the original warriors books in black and white"
							data-caption="stamp by me, art taken from warriors">
						<img src="/graphix/stamps/louis_wain_orange.png" alt="Stamp of Louis Wain's painting of a happy orange tabby cat on a green background."
							data-caption="stamp by me, art by Louis Wain">
						<img src="/graphix/stamps/garf_soup.png" alt="Garfield the cartoon cat cheerfully splashing in a bowl of soup."
							data-caption="stamp by me, art by Jim Davis">
						<img src="/graphix/stamps/garf_grump.png" alt="Garfield the cartoon cat hunched up angrily with his ears back."
							data-caption="stamp by me, art by Jim Davis">
						<img src="/graphix/stamps/garf_nap_attack.png" alt="Garfield the cartoon cat collapsing face-first on the ground."
							data-caption="stamp by me, art by Jim Davis">
						<img src="/graphix/stamps/garf_sunbeam.png" alt="Garfield the cartoon cat sleeping in a sunbeam."
							data-caption="stamp by me, art by Jim Davis">
						<img src="/graphix/stamps/garf_tp.png" alt="Garfield the cartoon cat flying through the air in a tangled swirl of toilet paper."
							data-caption="stamp by me, art by Jim Davis">
						<img src="/graphix/stamps/garf_electricity.png" alt="Garfield the cartoon cat thinking 'I love static electricity' while scuffling his feet on a carpet."
							data-caption="stamp by me, art by Jim Davis">
						<img src="/graphix/stamps/garf_flying.png" alt="Garfield the cartoon cat flying rapidly through the air."
							data-caption="stamp by me, art by Jim Davis">
					</div>
				</section>
				<!-- bumper stickers -->
				<section class="section" id="bumper stickers">
					<header>
						<h3>bumper stickers</h3>
						<p>want more? try these:<br>
							<a href="https://www.internetbumperstickers.com/" target="_blank">internet bumper stickers</a>
						</p>
					</header>
					<div class="gallery block-grid">
						<?php
						$bumperstickers_arr = [
							["path"=>"can-open.gif",
								"alt"=>"\"Can open, worms everywhere\" in green 3D text on pink background.",],
							["path"=>"stress-based-life-form.gif",
								"alt"=>"\"Stress based life form\" in pink and green text on blue background.",],
							["path"=>"tested-on-animals.gif",
								"alt"=>"\"This website tested on laboratory animals\" on yellow background.",],
							["path"=>"warning-hazardous.gif",
								"alt"=>"\"Warning: may be hazardous to humans and domestic animals\" on pale yellow background.",],
							["path"=>"aroma_of_trouble.png",
								"alt"=>"\"the aroma of trouble has entered the vicinity\" in green text on purple background.",],
							["path"=>"no_electronics.png",
								"alt"=>"\"Do not operate any electronic equipment while accessing this website\" in white text on blue background.",],
							["path"=>"ignore_this.gif",
								"alt"=>"\"Ignore this\" in bold, uppercase font on dark blue background.",],
							["path"=>"all_panic_no_disco.png",
								"alt"=>"\"All panic, no disco\" in multicolored text on swirling red background.",],
							["path"=>"authorized_by_god.png",
								"alt"=>"\"This message has been authorized by God\" in glowing text on purple background.",],
							["path"=>"not_verified.png",
								"alt"=>"Warning label reading \"The information above has not been verified, but it seems right.\"",],
							["path"=>"charged_particles.gif",
								"alt"=>"\"Notice: This web site contains minute electrically charged particles moving at velocities in excess of five hundred million miles per hour.\" on yellow background.",],
							["path"=>"consult_the_oracle.webp",
								"alt"=>"\"I think it's time to consult the oracle\" on dithered magenta background.",],
							["path"=>"dolphin_safe.gif",
								"alt"=>"\"This Website is Dolphin Safe\" with the circular U.S. Department of Commerce \"dolphin safe\" label",],
							["path"=>"internet_cat.gif",
								"alt"=>"\"On the internet no one knows you're a cat\" in wobbly handwritten font with grayscale tabby cat face.",],
							["path"=>"lifes_details.gif",
								"alt"=>"\"I'm starting to think it was a poor decision to share my life's most intimate details with the entire internet\" on dark blue background.",],
							["path"=>"no_food.gif",
								"alt"=>"\"Please do not bring food or beverages into the website\" sign in black text on white background.",],
							["path"=>"panic_room.png",
								"alt"=>"\"Any room can be a panic room if I'm in it\" in poorly compressed yellow text on red background.",],
							["path"=>"share_with_5.gif",
								"alt"=>"\"Share this with 5 people\" with the subtext \"Absolutely nothing at all will happen. Try it - it works!\" on green and blue background.",],
							["path"=>"website_hum.gif",
								"alt"=>"\"If this web site begins to hum or emit smoke, leave the vicinity imediately\" in bold yellow text on black background.",],
							["path"=>"wishful_thinking.png",
								"alt"=>"\"Need things to change? Try... Wishful Thinking! It's easy!\" in curving purple text on light pink background.",],
							["path"=>"scratch_sticker.png",
								"alt"=>"\"Scratch off this sticker to reveal secret message\" in 3D white and green text on light blue background.",],
							["path"=>"one_nightmare.png",
								"alt"=>"\"Living life one nightmare at a time\" in curving white and pink text on orange background.",],
							["path"=>"exceed_expectations.gif",
								"alt"=>"\"This web site will meet or exceed your expectations\" in green block letters followed by \"...or it will not!\" in angled red cursive.",],
							["path"=>"website_restroom.gif",
								"alt"=>"\"Restroom for website customers only\" sign with black male/female bathroom symbol on blue background.",],
							["path"=>"cheer_up.gif",
								"alt"=>"\"Cheer up! Things aren't as bad as they're gonna be\" in bright yellow-green text on orange background.",],
							["path"=>"raised_by_humans.gif",
								"alt"=>"\"Raised by Humans\" in distorted pale blue text on mottled green background.",],
							["path"=>"stress_high.png",
								"alt"=>"\"High on Stress\" in warped yellow text on bright neon color splotches.",],
							["path"=>"blank.gif",
								"alt"=>"\"This space left intentionally blank\" in small black letters on white background.",],
							["path"=>"not_under_construction.gif",
								"alt"=>"\"This website is not under construction, you're looking at my best shot\" in red and black text on construction tape background.",],
							["path"=>"untamed_peeves.gif",
								"alt"=>"\"I don't have pet peeves, mine are wild and untamed peeves\" in chunky green and orange font on purple background.",],
						];
						foreach ($bumperstickers_arr as $bps) { insertImage("bumperstickers",$bps); }
						?>
					</div>
					
					<h4>extra tall</h4>
					<div class="gallery block-grid">
						<img src="/graphix/bumperstickers/worshipped_the_void.png" alt="'i worshipped the void today! and that's why your barn has been engulfed in darkness!' with an ominous black swirl hovering over a barn on a gray background"
							data-credit="https://arcanebullshit.com/"
							data-credit-label="Arcane Bullshit"
							data-caption="credit required">
						<img src="/graphix/bumperstickers/worshipped_the_sun.png" alt="'i worshipped the sun today! and that's why our corn hasn't floated into space!' with a smiling sun and corn surrounded by stars on a red background"
							data-credit="https://arcanebullshit.com/"
							data-credit-label="Arcane Bullshit"
							data-caption="credit required">
					</div>
					
					<h4>mine</h4>
					<div class="gallery block-grid">
						<img src="/graphix/bumperstickers/sunningrocks_thunderclan.png" alt="'Sunning-rocks belongs to Thunderclan' over the thunderclan symbol and map art from the original Warriors books."
							data-caption="sticker by me, art from the Warriors books">
						<img src="/graphix/bumperstickers/louis_wain_happy.png" alt="Sticker of Louis Wain's last painting. It reads 'I am happy because everyone loves me' beside a blue and red painting of a smiling cat."
							data-caption="sticker by me, art by Louis Wain">
					</div>
				</section>
			</div>
			
			<!-- blinkies -->
			<section class="section" id="blinkies">
				<header>
					<h3>blinkies</h3>
					<p>make <u class="tq">ur</u> own:<br>
						<a href="https://blinkies.cafe/" target="_blank">blinkies.cafe</a> /
						<a href="https://gerudovalley.net/blinkie_maker" target="_blank">gerudo valley</a>
					</p>
				</header>
				<button class="btn scale-btn" onclick="sectionScale2x(this);">2x</button>
				<div class="gallery block-grid">
					<!-- rainbow/multicolor -->
					<div class="img-wrapper">
						<img style="left: 0;" src="/graphix/blinkies/glitch.gif" alt="Glitched out blinkie that extends far beyond the borders.">
					</div>
					<img src="/graphix/blinkies/bad-website-design.gif" alt="'bad website design' blinkie that cycles between several classic bad fonts on rainbow background."
						data-credit="https://plasticdino.net/graphics"
						data-credit-label="plasticdino">
					<img src="/graphix/blinkies/rainbow_emoticons.webp" alt="Rainbow blinkie that cycles between different text emoticons.">
					<img src="/graphix/blinkies/sparklecat.gif" alt="'Sparklecat' blinkie with yellow cat face emojis and a yellow, green, and purple gradient background."
						data-credit="https://ixsblinkies.neocities.org"
						data-credit-label="Ix's Blinkies"
						data-caption="F2U without credit">
					<img src="/graphix/blinkies/neon-beast.gif" alt="'neon beast' blinkie with teal text on black and rainbow arcade carpet patterned background"
						data-credit="https://www.deviantart.com/hyprmobile/gallery/all"
						data-credit-label="HYPRMOBILE">
					<img src="/graphix/blinkies/scene-welcome-2-my-blog.gif" alt="'welcome 2 my blog' blinkie in leetspeak on a bright rainbow background and checkered border">
					<img src="/graphix/blinkies/ascii_rainbow.gif" alt="Abstract shifting rainbow ASCII art blinkie on black background."
						data-credit="https://lonelycoconut.net/my%20graphics"
						data-credit-label="Lonely Coconut"
						data-caption="F2U without credit">
					<img src="/graphix/blinkies/loading_rainbow.gif" alt="&quot;Loading...&quot; blinkie in rainbow text on black.">
					<img src="/graphix/blinkies/crayon_parade.gif" alt="blinkie with crayon tops arranged in rainbow order scrolling horizontally forever"
						data-credit="https://lonelycoconut.net/my%20graphics"
						data-credit-label="Lonely Coconut"
						data-caption="F2U without credit">
					<img src="/graphix/blinkies/get-silly.gif" alt="'get silly!' blinkie with rainbow text and background"
						data-credit="https://www.deviantart.com/cyberdaydream/gallery/88051798/blinkies"
						data-credit-label="CyberDaydream"
						data-caption="F2U non-commercially, credit appreciated but not required">
					<img src="/graphix/blinkies/fursuit_maker.gif" alt="'fursuit maker' blinkie with pastel rainbow paws and text on black background"
						data-credit="https://www.deviantart.com/hyprmobile/gallery/all"
						data-credit-label="HYPRMOBILE">
					<img src="/graphix/blinkies/who_needs_drugs.gif" alt="'Who needs drugs when you've got blinkies' in yellow-outlined black text on wild rainbow background."
						data-credit="https://web.archive.org/web/20030817080007/http://mywebpage.netscape.com/antikao/pinkyblinkiesindex.html"
						data-credit-label="Pinky Blinkies (archived)">
					<img src="/graphix/blinkies/unmasked_autistic.gif" alt="'Unmasked autistic adult' blinkie in rainbow bubble letters on a pastel rainbow background."
						data-credit="https://blinkees.blog/"
						data-credit-label="blinkees.blog"
						data-caption="Credit required">
					<div class="img-wrapper center">
						<img src="/graphix/blinkies/AAAAAAAAAAAA.gif" alt="Rainbow blinkie with screaming capital 'A's covering it in a curved pattern that goes outside the borders.">
					</div>
					<img src="/graphix/blinkies/i-eat-glowsticks.gif" alt="I eat glowsticks' blinkie in all caps with rainbow background."
						data-credit="https://www.deviantart.com/cyberdaydream/gallery/88051798/blinkies"
						data-credit-label="CyberDaydream"
						data-caption="F2U non-commercially, credit appreciated but not required">
					<img src="/graphix/blinkies/im-not-human-rainbow.gif" alt="'I'm not human' blinkie with purple text on rainbow background."
						data-credit="https://www.deviantart.com/cyberdaydream/gallery/88051798/blinkies"
						data-credit-label="CyberDaydream"
						data-caption="F2U non-commercially, credit appreciated but not required">
					<img src="/graphix/blinkies/im-really-a-sparkledog.gif" alt="'i'm Really A Sparkledog' blinkie with rainbow border on blue background.">
					<img src="/graphix/blinkies/nya-rainbow.gif" alt="'nya' blinkie with black hearts on flashing rainbow background.">
					<img src="/graphix/blinkies/i-love-eyestrain.gif" alt="'i love eye strain' blinkie with groovy font on rainbow background."
						data-credit="https://glamourgoblin.neocities.org/art/newblinkies"
						data-credit-label="glamour goblin">
					<img src="/graphix/blinkies/absurdist.gif" alt="'absurdist' blinkie with heart-shaped balloons and rainbow gradient background.">
					<img src="/graphix/blinkies/measure_once.webp" alt="'measure once cut also once' blinkie with text cut off on both ends and rainbow background."
						data-credit="https://fasciation-fascination.tumblr.com/post/815087223585259520"
						data-credit-label="fasciation-fascination"
						data-caption="base by <a href='https://gerudovalley.net/blinkie_maker'>gerudo valley</a>">
					<img src="/graphix/blinkies/nyan_cat.gif" alt="nyan cat blinkie with transparent background">
					<img src="/graphix/blinkies/worm-line.gif" alt="blinkie with line of rainbow fluffy worms and transparent background">
					<img src="/graphix/blinkies/sparklecat_rainbows.gif" alt="'sparklecat' blinkie with rainbow emojis on a green and purple gradient background."
						data-credit="https://ixsblinkies.neocities.org"
						data-credit-label="Ix's Blinkies"
						data-caption="F2U without credit">
					<img src="/graphix/blinkies/wonder_bread.gif" alt="wonder bread blinkie showing the classic wonder bread packaging with red text and large primary-colored dots">
					<img src="/graphix/blinkies/cd_enthusiast.gif" alt="'compact disk enthusiast' blinkie. it is poorly compressed with spinning CDs on a faded rainbow background"
						data-credit="https://www.tumblr.com/idontknowhowtoplayguitar/736985293915373568/some-blinkies"
						data-credit-label="idontknowhowtoplayguitar">
					<img src="/graphix/blinkies/get-blinked.gif" alt="'get blinked' blinkie with colorful blinking eyes on black background">
					<img src="/graphix/blinkies/chronically_ill_static.gif" alt="'chronically ill' blinkie with flashing rainbow text on black TV static background">
					<img src="/graphix/blinkies/ouroboros.gif" alt="'Ouroboros can have a little Ouroboros as a treat' blinkie"
						data-credit="https://blinkees.blog/"
						data-credit-label="blinkees.blog"
						data-caption="Credit required">
					<!-- red -->
					<img src="/graphix/blinkies/otherkin_red.gif" alt="'otherkin' blinkie with seven-pointed star on maroon background."
						data-credit="https://ixsblinkies.neocities.org"
						data-credit-label="Ix's Blinkies"
						data-caption="F2U without credit">
					<img src="/graphix/blinkies/red-bats.webp" alt="black bats on red background blinkie">
					<img src="/graphix/blinkies/i-bite-bat.gif" alt="'i bite' blinkie with bats on flashing black and red background">
					<img src="/graphix/blinkies/cant-sleep-clowns.gif" alt="'can't sleep clowns will eat me' blinkie on red background">
					<img src="/graphix/blinkies/crayon_devilish_red.gif" alt="crayon-shaped blinkie labeled 'devilish red'"
						data-credit="https://web.archive.org/web/20021202185952/http://www.devilishdolls.com:80/blinkys.html"
						data-credit-label="Devilish Dolls (archived)">
					<img src="/graphix/blinkies/beware_wiggle.gif" alt="'beware' blinkie with wiggly drawn text and moving white eyes on red background"
						data-credit="https://skelenby.neocities.org/4u"
						data-credit-label="skelenby">
					<img src="/graphix/blinkies/html_lie.gif" alt="'I hate HTML!!1!' (sic) wrapped in 'lie' tags on red background. the word 'hate' is wiggling around."
						data-credit="https://jack-dawlia.neocities.org/page/graphics"
						data-credit-label="jack-dawlia">
					<img src="/graphix/blinkies/free_blood.gif" alt="'free blood' blinkie in flashing black and red"
						data-caption="cleaned of compression artifacts by me">
					<img src="/graphix/blinkies/red-eyes.webp" alt="line of eyes with red borders on black background blinkie">
					<img src="/graphix/blinkies/void_entity.gif" alt="'void entity' blinkie with red eye emojis and white text on black background"
						data-credit="https://ixsblinkies.neocities.org"
						data-credit-label="Ix's Blinkies"
						data-caption="F2U without credit">
					<img src="/graphix/blinkies/hell_dimension.gif" alt="'trapped in the hell dimension' blinkie with smiley emoticon in red text on black background"
						data-caption="cleaned of compression artifacts by me">
					<img src="/graphix/blinkies/red-meow.webp" alt="'meow' with red cat eyes on black background blinkie"
						data-credit="http://blinkieobsession.freeservers.com/menu.html"
						data-credit-label="Whiskeyann">
					<img src="/graphix/blinkies/deadly-kitty.gif" alt="'deadly kitty' blinkie with cat head skull and crossbones"
						data-credit="http://blinkieobsession.freeservers.com/menu.html"
						data-credit-label="Whiskeyann">
					<img src="/graphix/blinkies/dont.gif" alt="blinkie with slashed circle 'no' symbols in red on black background">
					<img src="/graphix/blinkies/blood-teeth.gif" alt="bloody vampire teeth blinkie">
					<img src="/graphix/blinkies/open_24_hours.gif" alt="'Open 24 Hours' neon sign in flashing red on black background"
						data-credit="https://web.archive.org/web/20161215052244/https://kimbers.bravepages.com/blinkies/mine.html"
						data-credit-label="Kimber's Blinkies (archived)">
					<img src="/graphix/blinkies/bloodsucker.gif" alt="'bloodsucker' in red text with bat wings blinkie">
					<img src="/graphix/blinkies/brand-new-species.gif" alt="'brand new species' blinkie with red text and black background"
						data-credit="https://cardinalphlox.tumblr.com/post/758300367650947072/"
						data-credit-label="cardinalphlox">
					<img src="/graphix/blinkies/creature_shroom.gif" alt="'creature' blinkie with red mushrooms and spirals and pale yellow text on a dark brown background."
						data-credit="https://ixsblinkies.neocities.org"
						data-credit-label="Ix's Blinkies"
						data-caption="F2U without credit">
					<img src="/graphix/blinkies/eat_people.gif" alt="'I eat people' blinkie on meat background"
						data-credit="https://toyhou.se/16586814.blinkies-stamps-etc-f2u/21934560.blinkies"
						data-credit-label="GREAZYGUTS"
						data-caption="F2U without credit">
					<img src="/graphix/blinkies/meat_cannibalism.gif" alt="'cannibalism' blinkie on meat background"
						data-credit="https://toyhou.se/16586814.blinkies-stamps-etc-f2u/21934560.blinkies"
						data-credit-label="GREAZYGUTS"
						data-caption="F2U without credit">
					<img src="/graphix/blinkies/rabies_suspect.gif" alt="'rabies suspect' blinkie in red text surrounded by bite marks on pale pink background"
						data-credit="https://toyhou.se/16586814.blinkies-stamps-etc-f2u/21934560.blinkies"
						data-credit-label="GREAZYGUTS"
						data-caption="F2U without credit">
					<!-- orange -->
					<img src="/graphix/blinkies/wasp_friend.gif" alt="'wasp friend' blinkie with wasp and heart in orange text on black background"
						data-credit="https://www.deviantart.com/hyprmobile/gallery/all"
						data-credit-label="HYPRMOBILE">
					<img src="/graphix/blinkies/garf-is-genderqueer.gif" alt="'garfield is genderqueer' blinkie with nonbinary flag border">
					<img src="/graphix/blinkies/garf_lasagna.gif" alt="'do you have any lasanga' (sic) blinkie with Garfield the cat on dark orange textured background">
					<img src="/graphix/blinkies/hit_user.gif" alt="'hit any user to continue' blinkie in bright red and yellow"
						data-caption="cleaned of compression artifacts by me">
					<img src="/graphix/blinkies/figment_of_your_imagination.gif" alt="'this blinkie is a figment of your imagination' blinkie with orange background">
					<img src="/graphix/blinkies/rowr.gif" alt="'rowr' blinkie with scratching paw and orange background">
					<img src="/graphix/blinkies/garfield.gif" alt="'Garfield' blinkie with Garfield's face and flashing black and orange text on white background">
					<img src="/graphix/blinkies/cheez-its.gif" alt="'cheez-itz' blinkie with spinning cheez-it crackers"
						data-credit="https://www.tumblr.com/resourcesiero/757735681357479936"
						data-credit-label="resourcesiero">
					<!-- cream/pale yellow -->
					<img src="/graphix/blinkies/do_happy.gif" alt="'do what makes you happy' blinkie in colorful text with bird stick figures on cream background"
						data-credit="https://squirreltastrophe.tumblr.com/tagged/blinkie"
						data-credit-label="squirreltastrophe">
					<img src="/graphix/blinkies/blinkies_2_go.gif" alt="'blinkies 2 go' blinkie with colorful flashing dots on cream background">
					<img src="/graphix/blinkies/help-im-online.gif" alt="'help! i'm online & i can't get off' blinkie with red and blue border on tan background">
					<img src="/graphix/blinkies/moon-bat.gif" alt="black bat in front of huge yellow moon blinkie">
					<!-- yellow -->
					<img src="/graphix/blinkies/gay-vampire-rights.gif" alt="'gay vampire rights' blinkie with yellow text and crosses">
					<img src="/graphix/blinkies/be_cool.webp" alt="'be cool' blinkie with sunglasses emoji and yellow background">
					<img src="/graphix/blinkies/site-in-progress.gif" alt="'site in progress' blinkie with caution tape background"
						data-caption="cleaned of compression artifacts by me">
					<img src="/graphix/blinkies/no_pets_in_cars.gif" alt="'Heat kills! No pets left in cars' blinkie with orange sun on yellow background">
					<img src="/graphix/blinkies/bee_afraid.gif" alt="'Bee afraid, bee very afraid' with bumblebees on yellow background">
					<img src="/graphix/blinkies/sour_puss.gif" alt="'Sour puss' blinkie with lemon cat heads on yellow background."
						data-credit="http://blinkieobsession.freeservers.com/menu.html"
						data-credit-label="Whiskeyann">
					<img src="/graphix/blinkies/collect_clowns.gif" alt="'I collect clowns' blinkie with orange-haired clown head on yellow background">
					<img src="/graphix/blinkies/demon-core-apologist.gif" alt="'demon core apologist' blinkie on yellow background"
						data-credit="https://plasticdino.net/graphics"
						data-credit-label="plasticdino">
					<img src="/graphix/blinkies/blinkies_rule.webp" alt="'blinkies rule' blinkie with thumbs up sunglasses emoji and yellow background">
					<img src="/graphix/blinkies/crayon_dandelion.gif" alt="dandelion yellow crayon shaped blinkie">
					<img src="/graphix/blinkies/i-heart-pokemon.gif" alt="'i heart pokemon' blinkie in pokemon font with pokeball and pikachu on yellow background">
					<img src="/graphix/blinkies/splatoon-i-eat-ink.gif" alt="'i eat ink! yum' blinkie with splatoon squids on yellow and purple background">
					<!-- green -->
					<img src="/graphix/blinkies/boldly_going_nowhere.gif" alt="'boldly going nowhere' blinkie with thin black text on yellow-green background">
					<img src="/graphix/blinkies/radioactive.gif" alt="'radioactive' blinkie with flashing hazard symbols and yellow font on green background">
					<img src="/graphix/blinkies/animal_crossing.gif" alt="animal crossing blinkie with yellow text, brown background, and green border">
					<img src="/graphix/blinkies/bellionaire.gif" alt="'bellionaire' blinkie with animal crossing characters and bouncing bell bag icons">
					<img src="/graphix/blinkies/friend_to_bugs.gif" alt="'friend to bugs' blinkie with bug emojis on dark green background."
						data-credit="https://ixsblinkies.neocities.org"
						data-credit-label="Ix's Blinkies"
						data-caption="F2U without credit">
					<img src="/graphix/blinkies/bingbong.gif" alt="'bing bong' blinkie showing the plush character from Peak on green background">
					<img src="/graphix/blinkies/nepeta-rawrr.gif" alt="homestuck ':33 < rawrrr' blinkie with leo signs and dark blue border on oliveblood colored background">
					<img src="/graphix/blinkies/otherworldy-creature-space.gif" alt="'otherworldly creature' blinkie with small neon green text and nebula background">
					<img src="/graphix/blinkies/found_footage.gif" alt="'found footage' blinkie that looks like it's displayed on an early handheld digital film camera"
						data-credit="https://toyhou.se/16586814.blinkies-stamps-etc-f2u/21934560.blinkies"
						data-credit-label="GREAZYGUTS"
						data-caption="F2U without credit">
					<img src="/graphix/blinkies/cat_blink_green.gif" alt="blinking realistic green cat eyes on black background">
					<img src="/graphix/blinkies/i_think_in_html_tags.gif" alt="'i think in html tags' blinkie with green text in html tag brackets on black background">
					<img src="/graphix/blinkies/homestuck_disease.webp" alt="'homestuck disease' blinkie in bright green on black background">
					<img src="/graphix/blinkies/install-gender-virus.gif" alt="'install gender virus =>' blinkie with green text on black background">
					<img src="/graphix/blinkies/creepy_crawly.gif" alt="'creepy crawly' blinkie with black cartoon spider on neon green background">
					<img src="/graphix/blinkies/autistic_alien.gif" alt="'autistic alien' blinkie with diamond borders on neon green background"
						data-credit="https://ixsblinkies.neocities.org"
						data-credit-label="Ix's Blinkies"
						data-caption="F2U without credit">
					<img src="/graphix/blinkies/catnip.gif" alt="'Oooh... catnip!' blinkie with orange cat face on green background">
					<img src="/graphix/blinkies/buggn.gif" alt="'bugg'n' blinkie with ants on green background">
					<!-- blue-green/teal -->
					<img src="/graphix/blinkies/carnivorous_plants.gif" alt="'carnivorous plants' blinkie with potted plants on mint colored background">
					<img src="/graphix/blinkies/glitch-oh-no.gif" alt="'oh no...' blinkie that looks like it's glitching. it has distressed yellow emojis on a light green background">
					<img src="/graphix/blinkies/neon-power.gif" alt="'neon power' blinkie with blue and yellow text on striped teal background">
					<img src="/graphix/blinkies/genderless_creature.gif" alt="'genderless creature' blinkie with an alien head on a dark turquoise gradient."
						data-credit="https://ixsblinkies.neocities.org"
						data-credit-label="Ix's Blinkies"
						data-caption="F2U without credit">
					<!-- blue -->
					<img src="/graphix/blinkies/dishwasher-safe.gif" alt="'dishwasher safe' blinkie with blue text and smiley faces on black background"
						data-credit="https://www.deviantart.com/hyprmobile/gallery/all"
						data-credit-label="HYPRMOBILE">
					<img src="/graphix/blinkies/piracy_is_fun.gif" alt="'piracy is fun and free' blinkie with waving pirate flag and rippling ocean background">
					<img src="/graphix/blinkies/literally_cat.gif" alt="'literally a cat' blinkie in white bubble letters on light blue background"
						data-credit="https://blinkees.blog/"
						data-credit-label="blinkees.blog"
						data-caption="Credit required">
					<img src="/graphix/blinkies/waber.gif" alt="'Waber...' (sic) blinkie with rippling text on pixel art water background.">
					<img src="/graphix/blinkies/this_is_wet.gif" alt="Blue water texture blinkie. Tiny black text says 'this is wet' with an arrow pointing at the background."
						data-caption="by graphichorde on tumblr (account no longer exists)">
					<img src="/graphix/blinkies/giant_isopods.gif" alt="'giant isopods' blinkie with isopod in a heart and blue background">
					<img src="/graphix/blinkies/i-heart-shrimp.gif" alt="'i heart shrimp' blinkie with realistic cooked shrimp on blue background">
					<img src="/graphix/blinkies/seal_of_approval.gif" alt="'seal of approval' blinkie with a smiling spotted seal laying on a light blue background">
					<img src="/graphix/blinkies/blinkie_bug.gif" alt="'bitten by the blinkie bug' blinkie with a bite out of the corner and blue background">
					<img src="/graphix/blinkies/howdy_cyberfriends.png" alt="'howdy cyberfriends' blinkie in poorly rendered colorful comic sans font on blue background">
					<img src="/graphix/blinkies/steal-this-blinkie.gif" alt="'steal this blinkie' blinkie with yellow text and blue background">
					<!-- green and purple -->
					<img src="/graphix/blinkies/cat_napping.gif" alt="'Cat napping' blinkie with curled up black cat on light purple and mint green background"
						data-credit="https://web.archive.org/web/20030817080007/http://mywebpage.netscape.com/antikao/pinkyblinkiesindex.html"
						data-credit-label="Pinky Blinkies (archived)"
						data-caption="cleaned of compression artifacts by me">
					<img src="/graphix/blinkies/start_mischief.gif" alt="'life's short... start some mischief!' blinkie with gray fancy rats on colorful background"
						data-credit="https://web.archive.org/web/20241112164244/https://thatonefish.neocities.org/#goodies"
						data-credit-label="thatonefish (archived)">
					<img src="/graphix/blinkies/boo-forest.gif" alt="'boo' blinkie with dripping green text, skulls for the O's, and purple forest background">
					<img src="/graphix/blinkies/nerdy-weirdo.gif" alt="'nerdy weirdo' blinkie with green text and blinking eyes on purple background">
					<!-- purple -->
					<img src="/graphix/blinkies/rainbow-artist.gif" alt="'rainbow artist' blinkie with rainbow star and purple background.">
					<img src="/graphix/blinkies/sparklecat_purple.gif" alt="'sparklecat' blinkie with sparkle emoji on purple gradient."
						data-credit="https://ixsblinkies.neocities.org"
						data-credit-label="Ix's Blinkies"
						data-caption="F2U without credit">
					<img src="/graphix/blinkies/replace-my-batteries.gif" alt="'please replace my batteries' blinkie with purple border.">
					<img src="/graphix/blinkies/were_a_system.gif" alt="'We're a system' blinkie with ampersands and purple text on black background.">
					<img src="/graphix/blinkies/stargazer.gif" alt="'Stargazer' blinkie with soft glowing text over a dark purple starry sky.">
					<img src="/graphix/blinkies/giant_isopod.gif" alt="'giant isopod' blinkie featuring an isopod with a heart symbol and pale purple text on black background.">
					<img src="/graphix/blinkies/cat_person_purple.gif" alt="'I'm a cat person' blinkie with purple cat faces on black background">
					<img src="/graphix/blinkies/hehe-just-kitten.gif" alt="'hehe just kitten!! :3' blinkie with two cat faces, one calico and one brown point, on lilac background">
					<img src="/graphix/blinkies/im-the-reason-4-the-litterboxes.gif" alt="'i'm the reason 4 the litterboxes in schools' blinkie with two cat faces, one calico and one brown point, on lilac background">
					<img src="/graphix/blinkies/i-purr-for-hugs.gif" alt="'I purr for hugs' blinkie with realistic orange cat face on pale purple-pink background">
					<img src="/graphix/blinkies/strange-creature.gif" alt="'strange creature' blinkie with bold sunset-colored text">
					<!-- pink -->
					<img src="/graphix/blinkies/im_just_pixels.webp" alt="'i'm just pixels' blinkie with pink text and computer screen on black background">
					<img src="/graphix/blinkies/sleepy_clouds.webp" alt="'sleepy' blinkie with sleeping pixel clouds on pink and purple gradient."
						data-credit="https://squirreltastrophe.tumblr.com/tagged/blinkie"
						data-credit-label="squirreltastrophe">
					<img src="/graphix/blinkies/porygons.gif" alt="blinkie with line of porygon and porygon2 sprites on hot pink background">
					<img src="/graphix/blinkies/gay_love_baby.gif" alt="'it's gay love, baby!' blinkie with hearts and white text on hot pink background"
						data-caption="cleaned of compression artifacts by me">
					<img src="/graphix/blinkies/hello_lgbt_community.gif" alt="'hello lgbt community' with pastel rainbow stripes and pink background">
					<img src="/graphix/blinkies/autism_creature.gif" alt="'autism creature' blinkie with the large-eyed round-headed autism creature drawing and pink border">
					<!-- white -->
					<img src="/graphix/blinkies/oh-worm.gif" alt="'oh worm' blinkie with wiggling rainbow beanie baby worm on white background">
					<img src="/graphix/blinkies/fishie_rainbow.gif" alt="'fishie' blinkie with rainbow tropical fish on white background">
					<img src="/graphix/blinkies/possums.gif" alt="'possums' blinkie with sketch of possum on lined white paper background"
						data-credit="https://web.archive.org/web/20091024044627/http://www.geocities.com/angelsistasdollz/angels.html"
						data-credit-label="Angel Sisters Dollz (archived)">
					<img src="/graphix/blinkies/hug_a_rat.gif" alt="'have you hugged a rat today?' blinkie with pixel rat on white background">
					<img src="/graphix/blinkies/women-want-me-fish-fear-me.gif" alt="'women want me fish fear me' blinkie in black and white with glitter border">
					<!-- gray -->
					<img src="/graphix/blinkies/medical_malpractice.gif" alt="'medical malpractice' blinkie with spinning scissors on light gray background">
					<img src="/graphix/blinkies/dithering.gif" alt="'i heart dithering' blinkie with grayscale dithered gradient background">
					<img src="/graphix/blinkies/mspaint_palette.gif" alt="blinkie showing the old default microsoft paint palette">
					<img src="/graphix/blinkies/im-approaching.gif" alt="'i'm approaching' blinkie with yellow warning signs on gray background">
					<!-- black -->
					<img src="/graphix/blinkies/bw_stars.gif" alt="blinkie with small gray and white stars flashing on dark gray background">
					<img src="/graphix/blinkies/crows.gif" alt="blinkie with line of sitting crows on gray background">
					<img src="/graphix/blinkies/send-me-your-teeth.gif" alt="'send me your teeth' blinkie with white teeth and text on black background">
					<img src="/graphix/blinkies/night-owl.gif" alt="'night owl' blinkie with large white stars and black background">
					<img src="/graphix/blinkies/static_off.gif" alt="Black and white TV static blinkie. It periodically powers on and off with a retro CRT effect.">
					<!-- brown -->
					<img src="/graphix/blinkies/analog_horror.gif" alt="'Analog horror' blinkie on brown antique television background with subtle eyes blinking on the dark screen."
						data-credit="https://toyhou.se/16586814.blinkies-stamps-etc-f2u/21934560.blinkies"
						data-credit-label="GREAZYGUTS"
						data-caption="F2U without credit">
					<img src="/graphix/blinkies/therian_earthy.gif" alt="'Therian' blinkie with green blocky text on brown background"
						data-credit="https://blinkees.blog/"
						data-credit-label="blinkees.blog"
						data-caption="Credit required">
					<img src="/graphix/blinkies/must_have_catnip.gif" alt="'Must have catnip!' blinkie with flashing-eyed realistic cat and brown border">
					<img src="/graphix/blinkies/love_my_cat.gif" alt="'I love my cat' blinkie with a realistic calico cat head and orange-brown text on pale orange background"
						data-credit="https://web.archive.org/web/20091109104146/http://home.no/buflod/sider/blinkies.htm"
						data-credit-label="Kari's Blinkies (archived)">
				</div>
				<!-- pride blinkies -->
				<section>
					<header><h4>pride</h4></header>
					<div class="gallery block-grid">
						<img src="/graphix/blinkies/this-user-is-trains.gif" alt="'this user is trains' (sic) blinkie with trans flag background">
						<img src="/graphix/blinkies/terfs_on_turf.gif" alt="'no TERFs on my turf' blinkie on trans flag background">
						<img src="/graphix/blinkies/self_made.gif" alt="'self-made being' blinkie with trans flag colored gothic lettering on black background">
						<img src="/graphix/blinkies/on-testosterone.gif" alt="'on testosterone' blinkie with syringe and purple background">
						<img src="/graphix/blinkies/testosterone_kibble.webp" alt="'testosterone-infused kibble' blinkie with pastel striped background">
						<img src="/graphix/blinkies/hrt_paws.webp" alt="'hrt gave me paws' blinkie with pink paw and pastel blue, pink, and white background">
						<img src="/graphix/blinkies/aromantic-no-heart.gif" alt="'no <3' blinkie with aromantic flag background">
						<img src="/graphix/blinkies/asexual.gif" alt="'asexual' blinkie with ace flag background">
						<img src="/graphix/blinkies/catgender-meow-meow-purr-purr.gif" alt="'meow meow purr purr' blinkie with catgender flag background">
					</div>
				</section>
				<section>
					<header><h4>mine</h4></header>
					<div class="gallery block-grid">
						<img src="/graphix/blinkies/davepetasprite.gif" alt="davepetasprite blinkie"
							data-credit="https://codecreature.net" data-credit-label="codecreature"
							data-caption="credit appreciated but not required<br>art taken from homestuck">
						<img src="/graphix/blinkies/snorunt-enjoyer.gif" alt="snorunt enjoyer blinkie"
							data-credit="https://codecreature.net" data-credit-label="codecreature"
							data-caption="credit appreciated but not required<br>blinkie by me, art from pokemon. <u class='tq'>pls</u> tell me <u class='tq'>im</u> not
							the only one obsessed with snorunt?? <u class='tq' data-a='they're'>theyre</u> triangle">
						<img src="/graphix/blinkies/fruit4god.gif" alt="'Fruit 4 the Fruit God' blinkie. Tangy the orange cat from Animal Crossing looks out with an ominous red glint in her eyes over orange text on a red and lime green background"
							data-credit="https://codecreature.net" data-credit-label="codecreature"
							data-caption="credit appreciated but not required<br>made these <u class='tq'>4</u> my beloved tang.
							<br>quote from <a href='https://twitter.com/batshaped/status/1262901513267052544'>this twitter post</a>">
						<img src="/graphix/blinkies/tang4tangy.gif" alt="'Tang 4 the Tangy One' blinkie with an Animal Crossing orange and orange text on a red and lime green background."
							data-credit="https://codecreature.net" data-credit-label="codecreature"
							data-caption="credit appreciated but not required<br>part 2 of the set <u class='tq'>4</u> my beloved tang.
							<br>quote from <a href='https://twitter.com/batshaped/status/1262901513267052544'>this twitter post</a>">
					</div>
				</section>
				
				<section>
					<header>
						<h4>other collectors</h4>
					</header>
					<span>blinkie collections elsewhere on the web! click to visit</span>
					<div class="gallery block-grid">
						<a href="https://blinkie.wiki/"><img class="no-full-view" src="/graphix/blinkies/blinkiewiki.gif" alt="blinkie wiki"></a>
						<a href="https://blinkie.world/"><img class="no-full-view" src="/graphix/blinkies/blinkieworld.gif" alt="blinkie world"></a>
						<a href="https://blinkies.cafe/"><img class="no-full-view" src="/graphix/blinkies/blinkiescafe.gif" alt="blinkies cafe"></a>
						<a href="https://hyprmobile.tumblr.com/tagged/blinkies"><img class="no-full-view" src="/graphix/blinkies/hyprmobile.webp" alt="HYPRMOBILE"></a>
					</div>
				</section>
			</section>
			<!-- end of blinkies -->
			
			<section class="section" id="dividers">
				<header>
					<h3>dividers</h3>
				</header>
				<div class="gallery img-stack">
					<div class="image-divider" >
						<img src="/graphix/dividers/bouncy-smilies.gif" alt="bouncing yellow smiley faces divider"
							data-credit="https://www.tumblr.com/animatedglittergraphics-n-more/634343628904497153/webcore-dividers">
					</div>
					<div class="image-divider">
						<img src="/graphix/dividers/fire.gif" alt="orange realistic animated fire divider"></div>
					<div class="image-divider">
						<img src="/graphix/dividers/fishies.gif" alt="tiny, multicolored cartoon fish divider"></div>
					<div class="image-divider">
						<img src="/graphix/dividers/fruits.png" alt="tiny colorful fruits divider"></div>
					<div class="image-divider">
						<img src="/graphix/dividers/citrus_slices.gif" alt="pixel art citrus slices divider"></div>
					<div class="image-divider">
						<img src="/graphix/dividers/pink_teeth.gif" alt="pink pixel art teeth divider"></div>
					<div class="image-divider">
						<img src="/graphix/dividers/blood_drips.webp" alt="dripping blood divider"></div>
					<div class="image-divider">
						<img src="/graphix/dividers/oil_drips.gif" alt="dripping blue-black liquid divider"></div>
					<div class="image-divider">
						<img src="/graphix/dividers/rainbow_drips.gif" alt="dripping rainbow liquid divider"></div>
					<div class="image-divider">
						<img src="/graphix/dividers/sixpoint_stars.gif" alt="pulsing yellow six-pointed stars divider"></div>
					<div class="image-divider">
						<img src="/graphix/dividers/hanging_stars.gif" alt="small yellow pixel art stars hanging at varying heights from strings"></div>
					<div class="image-divider">
						<img src="/graphix/dividers/red_sparkles.gif" alt="glowing, animated red sparkles"></div>
					<div class="image-divider">
						<img src="/graphix/dividers/rainbow-squiggle.gif" alt="rainbow squiggle divider"></div>
					<div class="image-divider" style="max-height:35px;background-size:contain;">
						<img src="/graphix/dividers/crosses.gif" alt="bouncing rainbow X's divider"></div>
					<div class="image-divider">
						<img src="/graphix/dividers/rainbow-beat.gif" alt="rainbow heartbeat divider"
							data-credit="https://www.deviantart.com/kouenli/art/Rainbow-beat-Divider-734347515"
							data-credit-label="kouenli"></div>
					<div class="image-divider">
						<img src="/graphix/dividers/rainbow-paws.gif" alt="rainbow paws divider"
							data-credit="https://www.deviantart.com/xxalienat7elevenxx/art/F2U-RAINBOW-PAW-DIVIDER-948181924"
							data-credit-label="XxAlienAt7ElevenxX"></div>
					<div class="image-divider">
						<img src="/graphix/dividers/garfield_paws.gif" alt="garfield divider"></div>
					<div class="image-divider">
						<img src="/graphix/dividers/construction-tape.gif" alt="construction tape divider"></div>
					<div class="image-divider">
						<img src="/graphix/dividers/multicolor-lights.gif" alt="multicolor lights divider"></div>
					<div class="image-divider">
						<img src="/graphix/dividers/rainbow-warp.gif" alt="rainbow warp divider"></div>
					<div class="image-divider">
						<img src="/graphix/dividers/bright_flowers.gif" alt="brightly colored flowers and leaves divider"></div>
					<div class="image-divider">
						<img src="/graphix/dividers/square-faces.gif" alt="spinning square smilies divider"></div>
					<div class="image-divider">
						<img src="/graphix/dividers/chains.gif" alt="chains divider"></div>
					<div class="image-divider">
						<img src="/graphix/dividers/green_chain.gif" alt="green chains divider"></div>
					<div class="image-divider">
						<img src="/graphix/dividers/motherboard-1.gif" alt="sparkly motherboard divider"></div>
					<div class="image-divider">
						<img src="/graphix/dividers/motherboard-2.gif" alt="sparkly motherboard divider 2"></div>
					<div class="image-divider" style="max-height:30px;background-size:contain;">
						<img src="/graphix/dividers/blue-star-stripe.gif" alt="yellow stars on wide blue stripe divider"></div>
					<div class="image-divider">
						<img src="/graphix/dividers/dinosaurs.gif" alt="multicolored bouncing dinosaurs"
							data-credit="https://roomwithavoid.tumblr.com/post/769257134226653184"
							data-credit-label="roomwithavoid"></div>
				</div>
				
				<h4>non-tiling</h4>
				<div class="gallery img-stack">
					<img src="/graphix/dividers/cat_erpillar.png" alt="long, caterpillar-like white cat with black stripes in a cartoon style. it is smiling with its belly lifted up over an apple"
						style="max-height:62px;">
					<img src="/graphix/dividers/warioware_cat.png" alt="photorealistic orange tabby cat with extremely long body"
						data-caption="from Warioware: Don't Waste the Paste">
					<img src="/graphix/dividers/cat_vine.gif" alt="pixel art divider with tiny orange tabby cats playing between the leaves and pale green flowers of a moonvine.">
					<img src="/graphix/dividers/sprouts.png" alt="small green sprouts and grass stems pixel art divider">
					<img src="/graphix/dividers/strawberry_flowers.png" alt="strawberries with leaves and flowers divider. there is a thin white outline around the shapes.">
					<img src="/graphix/dividers/big_fire.gif" alt="bright yellow and orange realistic animated fire divider">
					<img src="/graphix/dividers/rainbow-stars.gif" alt="rainbow stars divider with animated alternating colors.">
					<img src="/graphix/dividers/bead_dots.gif" alt="rainbow dots arranged in a horizontal beading pattern.">
				</div>
			</section>
			
			<div class="section-wrapper">
				<!-- buttons -->
				<section class="section" id="buttons">
					<h3>buttons</h3>
					<button class="btn scale-btn" onclick="sectionScale2x(this);">2x</button>
					<div class="gallery block-grid">
						<img src="/graphix/buttons/palestine-ceasefire-now.gif" alt="'Ceasefire Now!' button with flowing Palestinian flag.">
						<img src="/graphix/buttons/neocities.gif" alt="'Neocities.org' button with blue text on scrolling green grid background."
							data-caption="edited to standard 88x31 button size by me">
						<img src="/graphix/buttons/neocities-web-design.gif" alt="'web design is my passion' button with the Neocities mascot behind rapidly flashing multicolored text.">
						<img src="/graphix/buttons/queercoded.png" alt="'you're telling me a queer coded this' button">
						<img src="/graphix/buttons/my-own-two-paws.png" alt="'made with my own two paws' button with purple pawprint on gray background">
						<img src="/graphix/buttons/best_viewed_with_cat.png" alt="'best viewed with a cat' button with green cat on gray background">
						<img src="/graphix/buttons/crecher.gif" alt="low quality button with a drawing of a cat labeled 'crecher' (sic)">
						<img src="/graphix/buttons/arcade-virus.gif" alt="arcade virus button">
						<img src="/graphix/buttons/nekko-scape-98.gif" alt="nekko scape 98 nyan! button">
						<img src="/graphix/buttons/nekkoscape-2020.gif" alt="nekko scape 2020 button">
						<img src="/graphix/buttons/dont-click-here.gif" alt="'Don't click here! No!' button in red and black">
						<img src="/graphix/buttons/pro-death.gif" alt="'Pro death, death positive, deathcare, death approved!' button with rainbow gradient background">
						<img src="/graphix/buttons/download-sburb.gif" alt="download sburb button">
						<img src="/graphix/buttons/encounter-alien.gif" alt="encounter an alien button">
						<img src="/graphix/buttons/internet-exploiter.gif" alt="'free microsoff internet exploiter' button"
							data-credit="https://boodlebox.neocities.org/award"
							data-credit-label="boodlebox">
						<img src="/graphix/buttons/ie_evil.gif" alt="'Internet Explorer is Evil!' button with spinning red pentagram">
						<img src="/graphix/buttons/internet_ignorer.gif" alt="'Microsoft Internet Ignorer' button with light green background">
						<img src="/graphix/buttons/ban-time-travel.png" alt="'Ban time travel 'now'' button with black background. The 'now' is red and in quotation marks.">
						<img src="/graphix/buttons/graphic-design.png" alt="graphic design is my passion meme button">
						<img src="/graphix/buttons/tangy-now.png" alt="TANGY NOW 2.0 button with tangy the orange cat from animal crossing">
						<img src="/graphix/buttons/future_corpse.webp" alt="'Future Corpse' button with color-shifting neon background">
						<img src="/graphix/buttons/get_autism.png" alt="'get autism today' button with neon green background">
						<img src="/graphix/buttons/get_gayer.png" alt="'Get gayer Now!' button with rainbow flag on gray background">
						<img src="/graphix/buttons/button_lover.gif" alt="'button lover' button that contains nested versions of itself getting smaller and smaller"
							data-credit="https://jack-dawlia.neocities.org/page/graphics"
							data-credit-label="jack-dawlia">
					</div>
				</section>
				<!-- end of buttons -->
				
				<!-- hexagon stamps -->
				<section class="section" id="hexagon-stamps">
					<header>
						<h3>hex stamps</h3>
						<p>original template and code by
							<a href="https://mooeena.neocities.org/honeycomb" target="_blank">mooeena</a>
						</p>
					</header>
					<div class="gallery">
						<div class="honeycomb hc-7">
							<div><img src="/graphix/stamps/hexagon/autism.png" alt="autism hexagon stamp with neurodiversity infinity symbol"
								data-credit="https://mooeena.neocities.org/honeycomb" data-credit-label="mooeena"></div>
							<div><img src="/graphix/stamps/hexagon/arcade_carpet_01.png" alt="colorful arcade carpet hexagon stamp"
								data-credit="https://mooeena.neocities.org/honeycomb" data-credit-label="mooeena"></div>
							<div><img src="/graphix/stamps/hexagon/arcade_carpet_02.png" alt="confetti on black background arcade carpet hexagon stamp"
								data-credit="https://mooeena.neocities.org/honeycomb" data-credit-label="mooeena"></div>
							<div><img src="/graphix/stamps/hexagon/arcade_carpet_04.png" alt="colorful arcade carpet hexagon stamp"
								data-credit="https://mooeena.neocities.org/honeycomb" data-credit-label="mooeena"></div>
							<div><img src="/graphix/stamps/hexagon/arcade_carpet_06.png" alt="colorful arcade carpet hexagon stamp"
								data-credit="https://mooeena.neocities.org/honeycomb" data-credit-label="mooeena"></div>
							<div><img src="/graphix/stamps/hexagon/arcade_carpet_07.png" alt="bright starbursts on black background arcade carpet hexagon stamp"
								data-credit="https://mooeena.neocities.org/honeycomb" data-credit-label="mooeena"></div>
							<div><img src="/graphix/stamps/hexagon/arcade_carpet_08.png" alt="colorful arcade carpet hexagon stamp"
								data-credit="https://mooeena.neocities.org/honeycomb" data-credit-label="mooeena"></div>
							<div><img src="/graphix/stamps/hexagon/too_many_cats.gif" alt=""
								data-credit="https://toyhou.se/34660252" data-credit-label="Hexmiel"
								data-caption="credit required"></div>
							<div><img src="/graphix/stamps/hexagon/clown_peek.png" alt="upside-down cartoon clown face hexagon stamp. only the upper half of its face is visible, with curly blue hair and a green and yellow polka dot party hat."
								data-credit="https://www.deviantart.com/sparkle-garden" data-credit-label="sparkle-garden"></div>
							<div><img src="/graphix/stamps/hexagon/balloons.png" alt="multicolored balloons hexagon stamp"
								data-credit="https://www.deviantart.com/sparkle-garden" data-credit-label="sparkle-garden"></div>
							<div><img src="/graphix/stamps/hexagon/catgender.png" alt="catgender flag hexagon stamp"
								data-credit="https://www.deviantart.com/sparkle-garden" data-credit-label="sparkle-garden"></div>
							<div><img src="/graphix/stamps/hexagon/candy_corn.png" alt="candy corn hexagon stamp"
								data-credit="https://linktr.ee/doutarina" data-credit-label="doutarina"></div>
							<div><img src="/graphix/stamps/hexagon/limes.png" alt=""
								data-credit="https://linktr.ee/doutarina" data-credit-label="doutarina"></div>
							<div><img src="/graphix/stamps/hexagon/oranges.png" alt=""
								data-credit="https://linktr.ee/doutarina" data-credit-label="doutarina"></div>
							<div><img src="/graphix/stamps/hexagon/corn.png" alt=""
								data-credit="https://linktr.ee/doutarina" data-credit-label="doutarina"></div>
							<div><img src="/graphix/stamps/hexagon/arcade_carpet_03.png" alt="colorful arcade carpet hexagon stamp"
								data-credit="https://mooeena.neocities.org/honeycomb" data-credit-label="mooeena"></div>
							<div><img src="/graphix/stamps/hexagon/kiki_jiji.png"
								alt="grinning Jiji the black cat from Kiki's Delivery Service hexagon stamp"
								data-credit="https://rokonshimo.neocities.org/" data-credit-label="rokonshimo"></div>
							<div><img src="/graphix/stamps/hexagon/arcade_carpet_05.png" alt="neon planets arcade carpet hexagon stamp"
								data-credit="https://mooeena.neocities.org/honeycomb" data-credit-label="mooeena"></div>
							<div><img src="/graphix/stamps/hexagon/worm.png" alt=""
								data-credit="https://linktr.ee/doutarina" data-credit-label="doutarina"></div>
							<div><img src="/graphix/stamps/hexagon/purple_stars.png" alt=""
								data-credit="https://linktr.ee/doutarina" data-credit-label="doutarina"></div>
							<div><img src="/graphix/stamps/hexagon/evil.png" alt=""
								data-credit="https://kryxyo.carrd.co/" data-credit-label="kryxyo"></div>
							<div></div>
							<div><img src="/graphix/stamps/hexagon/eww.gif" alt=""
								data-credit="https://kryxyo.carrd.co/" data-credit-label="kryxyo"></div>
							<div><img src="/graphix/stamps/hexagon/biblically_accurate.gif" alt=""
								data-credit="https://kryxyo.carrd.co/" data-credit-label="kryxyo"></div>
							<div><img src="/graphix/stamps/hexagon/jolteon.gif" alt=""
								data-caption="F2U without credit"></div>
							<div><img src="/graphix/stamps/hexagon/spiked_collar.png" alt=""
								data-credit="https://www.deviantart.com/beelzebabee" data-credit-label="beelzebabee"></div>
						</div>
					</div>
					
					<h4>mine</h4>
					<div class="gallery">
						<div class="honeycomb hc-7">
							<div><img src="/graphix/stamps/hexagon/snorunt_bounce.gif" alt="Hexagon stamp of Snorunt the yellow triangular ice Pokemon bouncing happily in the snow."
								data-credit="https://codecreature.net" data-credit-label="codecreature"
								data-caption="credit appreciated but not required"></div>
							<div><img src="/graphix/stamps/hexagon/snorunt_bounce_text.gif" alt="'Runt' hexagon stamp with Snorunt the yellow triangular ice Pokemon bouncing happily in the snow. It has black outlined text and a diagonally striped texture overlay."
								data-credit="https://codecreature.net" data-credit-label="codecreature"
								data-caption="credit appreciated but not required"></div>
							<div><img src="/graphix/stamps/hexagon/snorunt_bounce_texture.gif" alt="Hexagon stamp of Snorunt the yellow triangular ice Pokemon bouncing happily in the snow. It has a diagonally striped texture overlay."
								data-credit="https://codecreature.net" data-credit-label="codecreature"
								data-caption="credit appreciated but not required"></div>
							<div><img src="/graphix/stamps/hexagon/snorunt_sprite_blue.png" alt="Hexagon stamp of Snorunt the yellow triangular ice Pokemon in mini pixel sprite form on a blue background."
								data-credit="https://codecreature.net" data-credit-label="codecreature"
								data-caption="credit appreciated but not required"></div>
							<div><img src="/graphix/stamps/hexagon/snorunt_sprite_orange.png" alt="Hexagon stamp of Snorunt the yellow triangular ice Pokemon in mini pixel sprite form on an orange background."
								data-credit="https://codecreature.net" data-credit-label="codecreature"
								data-caption="credit appreciated but not required"></div>
							<div><img src="/graphix/stamps/hexagon/snorunt_blast.gif" alt="Hexagon stamp of Snorunt the yellow triangular ice Pokemon blasting ice crystals out of its mouth at the viewer."
								data-credit="https://codecreature.net" data-credit-label="codecreature"
								data-caption="credit appreciated but not required"></div>
						</div>
					</div>
				</section>
				<!-- end of hexagon stamps -->
			</div>
			
			<!-- backgrounds -->
			<section class="section" id="bgs">
				<header>
					<h3>bgs</h3>
					<p>want more backgrounds? try these:<br>
						<a href="https://sadgrl.online/webmastery/downloads/tiledbgs" target="_blank">sadgrl</a> /
						<a href="https://background-tiles.com/" target="_blank">background-tiles.com</a> /
						<a href="https://internetbee.neocities.org/graphics/patterns/" target="_blank">internetbee</a> /
						<a href="https://hekate2.github.io/website-tools/archive/backgrounds.html" target="_blank">hekate</a>
					</p>
				</header>
				<div class="gallery block-grid">
					<div class="bg-image"><img src="/graphix/bg/crosses.jpg" alt="scribbled white crosses on dark gray background"></div>
					<div class="bg-image"><img src="/graphix/bg/kashimiri_ripples.png" alt="dark purple and bright green dithered circular ripple design"
						data-credit="https://internetbee.neocities.org/graphics"
						data-credit-label="internetbee"></div>
					<div class="bg-image"><img src="/graphix/bg/pencil_scribble.jpg" alt="dark gray pencil scribbles"></div>
					<!-- SPACE -->
					<div class="bg-image"><img src="/graphix/bg/black-star-flash.gif" alt="Tiny realistic stars flashing in a black sky"></div>
					<div class="bg-image"><img src="/graphix/bg/cool_star_flash.gif" alt="Tiny cool-toned realistic stars flashing in a black sky"></div>
					<div class="bg-image"><img src="/graphix/bg/blue_nebula.jpg" alt="Dark blue clouds over a black night sky"></div>
					<div class="bg-image"><img src="/graphix/bg/stars_chromatic_aberration.png" alt="White 5-pointed pixel stars with RGB chromatic aberration in a black sky. The pixel art is scaled up by 400%."
						data-credit="https://internetbee.neocities.org/graphics"
						data-credit-label="internetbee"
						data-caption="<a href='https://alexibeeart.tumblr.com/post/700655496524398592'>tumblr post</a>"></div>
					<div class="bg-image"><img src="/graphix/bg/stars_spiral_galaxy.png" alt="White 5-pointed pixel stars over purple and pink spiral galaxies in a dark sky. The pixel art is scaled up by 400%."
						data-credit="https://internetbee.neocities.org/graphics"
						data-credit-label="internetbee"
						data-caption="<a href='https://alexibeeart.tumblr.com/post/700655496524398592'>tumblr post</a>"></div>
					<div class="bg-image"><img src="/graphix/bg/stars_dark_nebula.png" alt="White 5-pointed pixel stars over purple and blue nebula swirls in a dark sky. The pixel art is scaled up by 400%."
						data-credit="https://internetbee.neocities.org/graphics"
						data-credit-label="internetbee"
						data-caption="<a href='https://alexibeeart.tumblr.com/post/700655496524398592'>tumblr post</a>"></div>
					<div class="bg-image"><img src="/graphix/bg/pink_green_stars.gif" alt="Pink and green five-pointed stars on black background."></div>
					<!-- WATER -->
					<div class="bg-image"><img src="/graphix/bg/water.png" alt="Tiling water texture."
						data-credit="https://www.deviantart.com/berserkitty/art/Seamless-Cartoon-styled-Water-Texture-743787929"
						data-credit-label="Berserkitty"
						data-caption="edited for cleaner tiling and artifact removal by me"></div>
					<div class="bg-image"><img src="/graphix/bg/pool_tiles.jpg" alt=""
						data-caption="Tiling edit by me"></div>
					
					<!-- FUR & FABRIC-->
					<div class="bg-image"><img src="/graphix/bg/fauxfur_white.jpg" alt="White faux fur tiling pattern."
						data-credit="https://internetbee.neocities.org/graphics"
						data-credit-label="internetbee"
						data-caption="Uses photo by <a href='https://unsplash.com/photos/KCoCB27h15Y'>Susan Wilkinson</a>.<br>more colors <a href='https://alexibeeart.tumblr.com/post/703769503783337984/'>here</a>"></div>
					<div class="bg-image"><img src="/graphix/bg/fauxfur_orange.jpg" alt="Orange faux fur tiling pattern."
						data-credit="https://internetbee.neocities.org/graphics"
						data-credit-label="internetbee"
						data-caption="Uses photo by <a href='https://unsplash.com/photos/KCoCB27h15Y'>Susan Wilkinson</a>.<br>more colors <a href='https://alexibeeart.tumblr.com/post/703769503783337984/'>here</a>"></div>
					<div class="bg-image"><img src="/graphix/bg/fauxfur_purple.jpg" alt="Neon blue and pink faux fur tiling pattern."
						data-credit="https://internetbee.neocities.org/graphics"
						data-credit-label="internetbee"
						data-caption="Uses photo by <a href='https://unsplash.com/photos/KCoCB27h15Y'>Susan Wilkinson</a>.<br>more colors <a href='https://alexibeeart.tumblr.com/post/703769503783337984/'>here</a>"></div>
					<div class="bg-image"><img src="/graphix/bg/blanket_knits_red.png" alt="stacked, folded, red knit blankets with a dithered effect"
						data-credit="https://internetbee.neocities.org/graphics"
						data-credit-label="internetbee"
						data-caption="Uses photo by <a href='https://unsplash.com/photos/green-and-white-striped-textile-pYYSOBjg6CI'>Jordan Bigelow</a>"></div>
					<!-- ARCADE CARPETS -->
					<div class="bg-image"><img src="/graphix/bg/arcade_flash.png" alt="Arcade carpet pattern covered in misshapen colorful starbursts. The background is medium blue with small black spirals."
						data-caption="made into tiling background by me"></div>
					<div class="bg-image"><img src="/graphix/bg/arcade-circles.png" alt="arcade carpet pattern made up of overlapping colorful circle and oval outlines and confetti on a black background."></div>
					<!------------->
					<div class="bg-image"><img src="/graphix/bg/perler_smiles_green.png" alt="Green and purple perler bead smiley faces on a green checkered background."
						data-credit="https://internetbee.neocities.org/graphics"
						data-credit-label="internetbee"
						data-caption="more colors <a href='https://alexibeeart.tumblr.com/post/700017649966579712/'>here</a>"></div>
					<div class="bg-image w-50"><img src="/graphix/bg/polkadot_cats.jpg" alt="White polka dot pattern on a dark gray background. Every other row of dots has tiny cat ears and dark gray dots for eyes."
						data-credit="https://outsorcedemojis.tumblr.com/post/658172779478368256"
						data-credit-label="outsorcedemojis"></div>
					<div class="bg-image"><img src="/graphix/bg/perler_smiles_orange.png" alt="Yellow and pink perler bead smiley faces on an orange checkered background."
						data-credit="https://internetbee.neocities.org/graphics"
						data-credit-label="internetbee"
						data-caption="more colors <a href='https://alexibeeart.tumblr.com/post/700017649966579712/'>here</a>"></div>
					<!-- TECH THEME -->
					<div class="bg-image"><img src="/graphix/bg/black-binary.gif" alt="Dark gray binary numbers shifting on a black screen."></div>
					<div class="bg-image"><img src="/graphix/bg/tv-static.gif" alt="Rapidly flickering black and white TV static."
						data-credit="https://www.deviantart.com/tbh-1138/art/TV-Static-214352630"
						data-credit-label="tbh-1138"></div>
					<!-- GARF -->
					<div class="bg-image"><img src="/graphix/bg/garf_camouflage.png" alt="Tiling pattern of Garfield the cat's orange and black fur, with a Garfield camouflaged between the stripes."
						data-caption="tiling pattern by me. original art by Jim Davis (<a href='/garfield/comics/?year=1981&num=130'>May 11th, 1981</a>)"></div>
					<!-- ANIMAL CROSSING -->
					<div class="bg-image"><img src="/graphix/bg/ac_spring_2x.png" alt="Spring green triangular grass pattern from Animal Crossing"
						data-credit=""
						data-credit-label="Animal Crossing"></div>
					<div class="bg-image"><img src="/graphix/bg/ac_summer_2x.png" alt="Summer green triangular grass pattern from Animal Crossing"
						data-credit=""
						data-credit-label="Animal Crossing"></div>
					<div class="bg-image"><img src="/graphix/bg/ac_fall_2x.png" alt="Fall green triangular grass pattern from Animal Crossing"
						data-credit=""
						data-credit-label="Animal Crossing"></div>
					<div class="bg-image"><img src="/graphix/bg/orange_wall.png" alt="Oranges on green background pattern from Animal Crossing"
						data-credit=""
						data-credit-label="Animal Crossing<br>Tiling edit by me"></div>
					<!-->
					<div class="bg-image"><img src="/graphix/bg/ninacti0n_worms.png" alt="Dithered red, orange, and green fuzzy worms on a dark green background"
						data-credit="https://ninacti0n.neocities.org/graphics"
						data-credit-label="ninacti0n"></div>
					<div class="bg-image"><img src="/graphix/bg/unicorn_cats.png" alt="Sitting photorealistic kittens with bright rainbow fur, colorful wings, and unicorn horns. They are arranged randomly on a black background with brightly colored stars."
						data-caption="Original design: fabric by Timeless Treasures<br>Tiling edit by me"></div>
					<div class="bg-image"><img src="/graphix/bg/pastel_space_stickers.png" alt="Pastel space-themed stickers on a soft, colorful pastel background"></div>
					<div class="bg-image"><img src="/graphix/bg/pastel_nebula.gif" alt="Pastel colored nebula clouds with stars"></div>
					<div class="bg-image"><img src="/graphix/bg/stars_gold_green.png" alt="Gold stars design on a dark green watercolor background"></div>
					<!-- HOMESTUCK -->
					<div class="bg-image"><img src="/graphix/bg/vodka_mutini.png" alt="Pixel art tiling pattern of the head of Vodka Mutini, a black cat with four pale eyes, on a dark gray background"
						data-credit="https://cairovercoat.tumblr.com/"
						data-credit-label="cairovercoat"
						data-caption="more colors <a href='https://cairovercoat.tumblr.com/miscpatterns'>here</a>"></div>
					<div class="bg-image"><img src="/graphix/bg/sburb_sgrub.png" alt="Pixel art tiling pattern of the Sburb and Sgrub logos from Homestuck on a dark red background with vertical stripes"
						data-credit="https://cairovercoat.tumblr.com/"
						data-credit-label="cairovercoat"
						data-caption="more colors <a href='https://cairovercoat.tumblr.com/post/42528999801'>here</a>"></div>
					<div class="bg-image"><img src="/graphix/bg/black_fern_ribbon.png" alt=""
						data-caption="made by me, original ribbon image from <a href='https://www.etsy.com/listing/1840089698/embroidered-4-inch-velvet-decorative?show_sold_out_detail=1&ref=nla_listing_details'>TrimmingsByFabriHome</a> on Etsy"></div>
				</div>
			</section>
			<!-- end of backgrounds -->
			
			<!-- random images that don't fit in other categories -->
			<section class="section" id="deco">
				<header>
					<h3>decor</h3>
					<p>want more cool images? try these:<br>
						<a href="https://pixelsea.neocities.org/" target="_blank">pixelsea</a> /
						<a href="https://web.archive.org/web/19980711000616/http://www.baywell.or.jp/users/niiro/art.html" target="_blank">baywell art folders</a>
					</p>
				</header>
				<div class="gallery img-grid">
					<div class="m-item wrapper">
						<img src="/graphix/deco/smiley-spin-yellow.gif" alt="spinning yellow smiley face"
							data-credit="https://animatedglittergraphics-n-more.tumblr.com/post/732750787181199360">
						<img src="/graphix/deco/smiley-spin-green.gif" alt="spinning green smiley face"
							data-credit="https://animatedglittergraphics-n-more.tumblr.com/post/732750787181199360">
						<img src="/graphix/deco/smiley-spin-pink.gif" alt="spinning pink smiley face"
							data-credit="https://animatedglittergraphics-n-more.tumblr.com/post/732750787181199360">
					</div>
					<img class="m-item" src="/graphix/deco/new-cat.gif" alt="tuxedo cat with 'new' flashing over its head">
					<img class="m-item dark" src="/graphix/deco/tiny-cat.webp" alt="tiny low poly anthropomorphic cat">
					<img class="m-item" src="/graphix/deco/spinning-disc.gif" alt="spinning CD disc">
					<img class="m-item dark" src="/graphix/deco/tilldeath_heart.gif" alt="'till death' written on bandaged black heart"
							data-credit="https://leviathren.neocities.org"
							data-credit-label="Leviathren">
					<img class="m-item" src="/graphix/deco/checking-in-on-my-friends.gif" alt="black cat typing on a computer, captioned 'checking in on my friends'">
					<img class="m-item" src="/graphix/deco/kitty-ball.gif" alt="brown and white cat playing with a rainbow ball">
					<img class="m-item" src="/graphix/deco/green-3d-spin-star.gif" alt="spinning green 3D model of a many-pointed star">
					<img class="m-item" src="/graphix/deco/neil-tunes-pixel.gif" alt="pixel art of a rat playing a toy xylophone, based on the 'Neil banging out the tunes' meme">
					<img class="m-item" src="/graphix/deco/skater-kitty.gif" alt="spinning cartoon cat wearing overalls and rollerskates">
					<img class="m-item" src="/graphix/deco/sparkle-owo.gif" alt="glittery sparkling 'owo'">
					<img class="m-item" src="/graphix/deco/lava-lamp.gif" alt="small blue lava lamp">
					<img class="m-item" src="/graphix/deco/binary-pc-monitor.gif" alt="old IBM computer with green binary numbers scrolling on a black screen">
					<img class="m-item" src="/graphix/deco/spinning-star.gif" alt="spinning rainbow 5-point star">
					<img class="m-item" src="/graphix/deco/cat-snack.png" alt="photo of 3 stuffed cat toys: a cat food can, a light blue fish, and a fish skeleton">
					<img class="m-item" src="/graphix/deco/garf_hop.png" alt="">
					<img class="m-item" src="/graphix/deco/garf_nap.png" alt="">
					<img class="m-item" src="/graphix/deco/garf_sit.png" alt="">
					<img class="m-item" src="/graphix/deco/whitecat-walk.gif" alt="realistic white cat walking gif">
					<img class="m-item" src="/graphix/deco/3d-kitty-headflop.gif" alt="small 3d cat wobbling its head">
					<img class="m-item" src="/graphix/deco/3d-kitty-walk.gif" alt="small 3d cat walking">
					<img class="m-item" src="/graphix/deco/blue-curve-star.gif" alt="slowly spinning 3d star">
					<img class="m-item" src="/graphix/deco/gray-tabby-walk.gif" alt="realistic gray tabby cat walking with its tail up">
					<img class="m-item" src="/graphix/deco/color-earth.gif" alt="digital rainbow globe made up of horizontal scan lines">
					<img class="m-item" src="/graphix/deco/flying-fish-spin.gif" alt="spinning metallic model of a winged fish">
					<img class="m-item" src="/graphix/deco/gif.gif" alt="colorful 3d text that says 'GIFS'">
					<img class="m-item" src="/graphix/deco/neon-starry-cats.gif" alt="2 cat silhouettes in a neon green and purple starry window">
					<img class="m-item" src="/graphix/deco/mail.gif" alt="blue mailbox with envelopes flying in">
					<img class="m-item" src="/graphix/deco/new-black-paws.gif" alt="black paws holding a 'NEW' sign">
					<img class="m-item" src="/graphix/deco/metally-ill.png" alt="text in multiple colors and fonts that says 'i am not mentally ill but oh fucking boy I AM METALLY ILL'">
					<img class="m-item" src="/graphix/deco/pc-melt.gif" alt="gif of a pc monitor rapidly melting onto the keyboard">
					<img class="m-item" src="/graphix/ads/popup/place-him-on-your-site.gif"
						style="max-width: 130px;"
						alt="crayon style drawing of a very round calico cat, captioned 'place him on your site immediately'">
					<img class="m-item dark" src="/graphix/deco/maxwell.gif" alt="spinning realistic 3d model of maxwell the tuxedo cat">
					<img class="m-item" src="/graphix/deco/pikachu-under-construction.gif" alt="under construction sign over pikachu with a jackhammer">
					<img class="m-item dark" src="/graphix/deco/floppy-nonbinary.png" alt="floppy disk with nonbinary flag sticker"
						style="max-width: 120px;"
						data-credit="https://killing-machine.neocities.org/"
						data-credit-label="killing-machine">
					<img class="m-item dark" src="/graphix/deco/floppy-xenogender.png" alt="floppy disk with xenogender flag sticker"
						style="max-width: 120px;"
						data-credit="https://killing-machine.neocities.org/"
							data-credit-label="killing-machine">
					<img class="m-item dark" src="/graphix/deco/floppy-aroace.png" alt="floppy disk with aroace flag sticker"
						style="max-width: 120px;"
						data-credit="https://killing-machine.neocities.org/"
						data-credit-label="killing-machine">
					<img class="m-item" src="/graphix/deco/circus-tent.gif" alt="tiny circus tent pixel art">
					<img class="m-item" src="/graphix/deco/wizard-orb.gif" alt="a blue orb on a gold stand. inside is a bearded wizard pondering an even smaller orb while sparkles and bats fly around his head.">
					<img class="m-item" src="/graphix/deco/pokemon-browser.gif" alt="free pokemon internet browser button, featuring marill">
					<img class="m-item" src="/graphix/deco/kelpeater_isopod_rainbow.png" alt="drawing of a bright rainbow isopod"
						data-credit="https://kelpeater.neocities.org/collections/isopods.html"
						data-credit-label="kelpeater">
					<img class="m-item" src="/graphix/deco/kelpeater_isopod_trans.png" alt="drawing of a transgender-flag-patterned isopod in pink, blue, and white"
						data-credit="https://kelpeater.neocities.org/collections/isopods.html"
						data-credit-label="kelpeater">
					<img class="m-item" src="/graphix/deco/porygon-peck.gif" alt="a porygon2 pecking the ground">
					<img class="m-item" src="/graphix/deco/flesh-machine-sign.png" alt="sign reading 'Warning: This machine does not know the difference between metal and flesh, nor does it care.'">
					<img class="m-item" src="/graphix/deco/orange-drink.gif" alt="orange drink with orange slice">
					<img class="m-item" src="/graphix/deco/rainbow-eevee.gif" alt="shimmering rainbow eevee pixel art">
					<img class="m-item" src="/graphix/deco/jesus-ps2.gif" alt="'accept jesus and get a free ps2' ad with a picture of white jesus and a PS2 under a flashing 'click here!'">
					<img class="m-item" src="/graphix/deco/silly-cat.gif" alt="silly orange cat drawing spinning and waving its arms">
					<img class="m-item" src="/graphix/deco/tiny-robot.gif" alt="tiny blue toy robot">
					<img class="m-item" src="/graphix/deco/strawberries.gif" alt="realistic 3d strawberries wiggling">
					<img class="m-item" src="/graphix/deco/stag_step.gif" alt="animated realistic fallow deer stag stomping its front hoof">
					<img class="m-item" src="/graphix/deco/garfspin.gif" alt="photorealistic garfield plushie spinning rapidly">
					<img class="m-item" src="/graphix/deco/beetledance.gif" alt="a pixel art stag beetle waving its head up and down">
					<img class="m-item" src="/graphix/deco/bat-kitten.gif" alt="a realistic orange kitten with animated bat wings">
				</div>
			</section>
			<!-- end of random images -->
			
			<!-- stickers -->
			<section class="section" id="stickers">
				<header>
					<h3>stickers</h3>
					<p>want more stickers? try these:<br>
						<a href="https://transparentstickers.tumblr.com/" target="_blank">transparentstickers</a> /
						<a href="https://fairytrash.neocities.org/portal/stickers" target="_blank">fairytrash</a> /
						<a href="https://keysklubhouse.com/stickers" target="_blank">keysklubhouse</a> /
						<a href="https://lu.tiny-universes.net/stickers-sets.html" target="_blank">lu</a>
					</p>
				</header>
				<div class="gallery img-grid">
					<img class="m-item" src="/graphix/deco/sleeping-glitter-kitty-sticker.gif" alt="Glittery rainbow-striped white cat sleeping on a blue pillow."
						data-caption="design by the sandylion sticker company">
					<img class="m-item" src="/graphix/stickers/alien.png" alt="Green alien head.">
					<img class="m-item" src="/graphix/stickers/astronaut.png" alt="Glittery astronaut.">
					<img class="m-item" src="/graphix/stickers/planet.png" alt="Red planet with rings.">
					<img class="m-item" src="/graphix/stickers/rocket.png" alt="Green rocket with star.">
					<img class="m-item" src="/graphix/stickers/caterpillar.png" alt="Green caterpillar with black stripes.">
					<img class="m-item" src="/graphix/stickers/floppy-disc-rat.png" alt="Cream colored rodent carrying pastel floppy discs.">
					<img class="m-item" src="/graphix/stickers/pastel-pc-keyboard.png" alt="Pink PC keyboard with pastel green keys.">
					<img class="m-item" src="/graphix/stickers/pastel-pc-monitor.png" alt="Green and blue PC monitor. The screen displays a rainbow cat, cursor, and folder icons on a black background.">
					<img class="m-item" src="/graphix/stickers/pastel-pc-tower.png" alt="Pastel blue and purple PC tower with heart-shaped buttons.">
					<img class="m-item" src="/graphix/stickers/ghost.png" alt="Glittery green ghost with open mouth and red eyes.">
					<img class="m-item" src="/graphix/stickers/bat1.png" alt="Simple pink glittery bat with narrow white eyes."
						data-credit="https://transparentstickers.tumblr.com/post/632694275958882304/"
						data-credit-label="transparentstickers"
						data-caption="design by hallmark">
					<img class="m-item" src="/graphix/stickers/cat1.png" alt="Simple pale blue cat with small black eyes and nose.">
					<img class="m-item" src="/graphix/stickers/cat2.png" alt="Simple pale blue cat on its hind legs reaching upwards to the right.">
					<img class="m-item" src="/graphix/stickers/cat3.png" alt="Blue sparkly tuxedo cat on its hind legs facing forwards. It holds up one paw as if waving.">
					<img class="m-item" src="/graphix/stickers/cat4.png" alt="Yellow sparkly tuxedo cat on its hind legs facing left with one paw outstretched.">
					<img class="m-item" src="/graphix/stickers/cat5.png" alt="Pink sparkly tabby cat with darker purple-pink stripes lying down with its paws and tail tucked in.">
					<img class="m-item" src="/graphix/stickers/cat6.png" alt="Tiny sparkly pink tuxedo cat standing with its tail up.">
					<img class="m-item" src="/graphix/stickers/cat7.png" alt="Tiny sparkly purple tuxedo cat standing with its tail up.">
					<img class="m-item" src="/graphix/stickers/cat8.png" alt="Blue tabby cat sitting facing forwards with its paws neatly together and its tail up.">
					<img class="m-item" src="/graphix/stickers/cat9.png" alt="Purple tabby cat sitting facing forwards with its paws neatly together and its tail up.">
					<img class="m-item" src="/graphix/stickers/cat10.png" alt="Gray cat with white belly sleeping on its back with relaxed paws.">
					<img class="m-item" src="/graphix/stickers/cat11.png" alt="Sitting calico cat with its head twisted around to groom its back. Its eyes are closed and one paw is slightly raised.">
					<img class="m-item" src="/graphix/stickers/cat12.png" alt="Calico cat curled up asleep with its head up and its paws and tail tucked in.">
					<img class="m-item" src="/graphix/stickers/cat13.png" alt="Black and white tuxedo cat sleeping on its side with its front paws stretched out.">
					<img class="m-item" src="/graphix/stickers/cat14.png" alt="Simple yellow tabby cat looking upwards in a sitting pose. It has black stripes on its back, small black facial features, and green shading."
						data-caption="design by great 7 inc">
					<img class="m-item" src="/graphix/stickers/cat15.png" alt="Simple blue tabby cat looking upwards in a sitting pose. It has black stripes on its back, small black facial features, and green shading."
						data-caption="design by great 7 inc">
					<img class="m-item" src="/graphix/stickers/cat16.png" alt="Simple dark green cat looking down in a sitting pose. Its tiny black eyes look like they're squinting."
						data-caption="design by great 7 inc">
					<img class="m-item" src="/graphix/stickers/cat17.png" alt="Purple halloween cat puffed up with wide eyes. Its tail is held straight up and it is shaded around the edges in blue.">
					<img class="m-item" src="/graphix/stickers/cat18.png" alt="Simple pink fluffy cat with short legs. It is standing with its tail upright and looking at the viewer with a friendly expression.">
					<img class="m-item" src="/graphix/stickers/cat19.png" alt="Pink calico cat in a curled up sleeping pose with its front paws tucked under its face. Its markings have a camo-like pattern.">
					<img class="m-item" src="/graphix/stickers/sandylion-clown-1.png" alt="Simple stylized clown in a dancing pose. It has light skin and a large red nose, and wears a poofy one-piece outfit in green with yellow polka dots and a large frilled collar."
						data-caption="design by the sandylion sticker company">
					<img class="m-item" src="/graphix/stickers/sandylion-clown-2.png" alt="Simple stylized clown in a dancing pose. It has light skin and a large red nose, and wears a poofy one-piece outfit in rainbow stripes with a large frilled collar."
						data-caption="design by the sandylion sticker company">
					<img class="m-item" src="/graphix/stickers/sandylion-clown-3.png" alt="Simple stylized clown in a dancing pose. It has light skin and a large red nose, and wears a poofy one-piece outfit which is half pink, half red, with a large frilled collar."
						data-caption="design by the sandylion sticker company">
					<img class="m-item" src="/graphix/stickers/hedgehog.png" alt="Simple blue hedgehog with dark blue spines and a green smiling face.">
					<img class="m-item" src="/graphix/stickers/hellhound.png" alt="Grinning red hellhound wearing a spiked purple collar and angular yellow shades.">
					<img class="m-item" src="/graphix/stickers/stego-bass.png" alt="Sparkly holographic stegosaurus standing on its hind legs playing a purple flying V guitar.">
					<img class="m-item" src="/graphix/stickers/tiger1.png" alt="Simple pink tiger with blue stripes. It is standing with a lowered tail, smiling downwards.">
					<img class="m-item" src="/graphix/stickers/birdhouse.png" alt="Blue and yellow family birdhouse with three robins. It has a red door and a small grass lawn."
						data-caption="design by the sandylion sticker company">
					
					<!--sandylion insects-->
					<img class="m-item" src="/graphix/stickers/sandylion_bee.png" alt="Cartoon bee in black and white with round eyes and outstretched wings and legs."
						data-credit="https://transparentstickers.tumblr.com/post/186381910480"
						data-credit-label="transparentstickers"
						data-caption="design by the sandylion sticker company">
					<img class="m-item" src="/graphix/stickers/sandylion_dragonfly.png" alt="Cartoon dragonfly in green and white with large round eyes."
						data-credit="https://transparentstickers.tumblr.com/post/186381910480"
						data-credit-label="transparentstickers"
						data-caption="design by the sandylion sticker company">
					<img class="m-item" src="/graphix/stickers/sandylion_wasp.png" alt="Cartoon winged insect in black and white with large round eyes."
						data-credit="https://transparentstickers.tumblr.com/post/186381910480"
						data-credit-label="transparentstickers"
						data-caption="design by the sandylion sticker company">
					<img class="m-item" src="/graphix/stickers/sandylion_beetle.png" alt="Side view of a cartoon beetle in red and white."
						data-credit="https://transparentstickers.tumblr.com/post/186381910480"
						data-credit-label="transparentstickers"
						data-caption="design by the sandylion sticker company">
					<img class="m-item" src="/graphix/stickers/sandylion_spider.png" alt="cartoon spider in black and white"
						data-credit="https://transparentstickers.tumblr.com/post/186381910480"
						data-credit-label="transparentstickers"
						data-caption="design by the sandylion sticker company">
					<img class="m-item" src="/graphix/stickers/sandylion_caterpillar.png" alt="cartoon caterpillar in red, green, and white"
						data-credit="https://transparentstickers.tumblr.com/post/186381910480"
						data-credit-label="transparentstickers"
						data-caption="design by the sandylion sticker company">
					<img class="m-item" src="/graphix/stickers/sandylion_ladybug.png" alt="simple ladybug in red and white"
						data-credit="https://transparentstickers.tumblr.com/post/186381910480"
						data-credit-label="transparentstickers"
						data-caption="design by the sandylion sticker company">
					
					<!--Naisho no Princess by Mizusawa Megumi-->
					<img class="m-item" src="/graphix/stickers/naisho_cat.png" alt="smiling yellow cat head with flowers around its neck and baby blue background"
						data-credit="https://transparentstickers.tumblr.com/post/689297816607244288"
						data-credit-label="transparentstickers"
						data-caption="design by Mizusawa Megumi">
					<img class="m-item" src="/graphix/stickers/naisho_cat_basket.png" alt="smiling yellow cat sitting in a wicker basket of flowers with a checked ribbon on the handle"
						data-credit="https://transparentstickers.tumblr.com/post/689297816607244288"
						data-credit-label="transparentstickers"
						data-caption="design by Mizusawa Megumi">
					<img class="m-item" src="/graphix/stickers/naisho_daisies.png" alt="two daisies on lavender background"
						data-credit="https://transparentstickers.tumblr.com/post/689297816607244288"
						data-credit-label="transparentstickers"
						data-caption="design by Mizusawa Megumi">
					<img class="m-item" src="/graphix/stickers/naisho_roses.png" alt="red and pink roses on yellow background"
						data-credit="https://transparentstickers.tumblr.com/post/689297816607244288"
						data-credit-label="transparentstickers"
						data-caption="design by Mizusawa Megumi">
					<img class="m-item" src="/graphix/stickers/naisho_tulips.png" alt="a pair of red and pink tulips tied together with a yellow bow"
						data-credit="https://transparentstickers.tumblr.com/post/689297816607244288"
						data-credit-label="transparentstickers"
						data-caption="design by Mizusawa Megumi">
					
					<!--DBGCI cats-->
					<img class="m-item" src="/graphix/stickers/dbgci_cat_pillow.png" alt="drawing of a calico cat licking its hind paw on a yellow floral cushion"
						data-credit="https://transparentstickers.tumblr.com/post/185225809208"
						data-credit-label="transparentstickers"
						data-caption="design by DBGCI stickers">
					<img class="m-item" src="/graphix/stickers/dbgci_cats_saucer.png" alt="drawing of a brown cat and an orange cat drinking from a blue and white saucer, shown from above"
						data-credit="https://transparentstickers.tumblr.com/post/185225809208"
						data-credit-label="transparentstickers"
						data-caption="design by DBGCI stickers">
					<img class="m-item" src="/graphix/stickers/dbgci_cat_yarn.png" alt="drawing of a brown tabby cat with all four paws around a ball of green yarn"
						data-credit="https://transparentstickers.tumblr.com/post/185225809208"
						data-credit-label="transparentstickers"
						data-caption="design by DBGCI stickers">
					<img class="m-item" src="/graphix/stickers/dbgci_cat_bow.png" alt="drawing of a brown and gray tabby facing away from the viewer with a large pink bow on the back of its neck"
						data-credit="https://transparentstickers.tumblr.com/post/185225809208"
						data-credit-label="transparentstickers"
						data-caption="design by DBGCI stickers">
					<img class="m-item" src="/graphix/stickers/dbgci_cat_plush.png" alt="drawing of a tan tabby cat peeking out excitedly from behind a tall, purple-spotted cat plushie"
						data-credit="https://transparentstickers.tumblr.com/post/185225809208"
						data-credit-label="transparentstickers"
						data-caption="design by DBGCI stickers">
					<img class="m-item" src="/graphix/stickers/dbgci_cats_cuddle.png" alt="drawing of two cats napping together. the orange cat has its paws wrapped around the gray cat."
						data-credit="https://transparentstickers.tumblr.com/post/185225809208"
						data-credit-label="transparentstickers"
						data-caption="design by DBGCI stickers">
					<img class="m-item" src="/graphix/stickers/dbgci_cat_butterfly.png" alt="drawing of an orange tabby cat batting cheerfully at a pink butterfly"
						data-credit="https://transparentstickers.tumblr.com/post/185225809208"
						data-credit-label="transparentstickers"
						data-caption="design by DBGCI stickers">
					
					<!--hallmark halloween-->
					<img class="m-item" src="/graphix/stickers/hallmark_halloween_mouse.png" alt="small black mouse holding a piece of cheese"
						data-credit="https://transparentstickers.tumblr.com/post/185014581598"
						data-credit-label="transparentstickers"
						data-caption="design by Hallmark, 1982">
					<img class="m-item" src="/graphix/stickers/hallmark_halloween_frog.png" alt="green frog lounging under a black and purple starry witch hat"
						data-credit="https://transparentstickers.tumblr.com/post/185014581598"
						data-credit-label="transparentstickers"
						data-caption="design by Hallmark, 1982">
					<img class="m-item" src="/graphix/stickers/hallmark_halloween_bat_1.png" alt="cute flying black and purple bat"
						data-credit="https://transparentstickers.tumblr.com/post/185014581598"
						data-credit-label="transparentstickers"
						data-caption="design by Hallmark, 1982">
					<img class="m-item" src="/graphix/stickers/hallmark_halloween_bat_2.png" alt="cute flying black and blue bat"
						data-credit="https://transparentstickers.tumblr.com/post/185014581598"
						data-credit-label="transparentstickers"
						data-caption="design by Hallmark, 1982">
					<img class="m-item" src="/graphix/stickers/hallmark_halloween_cat_pumpkin.png" alt="mischievous black cat in a jack-o-lantern"
						data-credit="https://transparentstickers.tumblr.com/post/185014581598"
						data-credit-label="transparentstickers"
						data-caption="design by Hallmark, 1982">
					<img class="m-item" src="/graphix/stickers/hallmark_halloween_cat.png" alt="grinning black cat in an arched back pose with a short, puffed-up tail"
						data-credit="https://transparentstickers.tumblr.com/post/185014581598"
						data-credit-label="transparentstickers"
						data-caption="design by Hallmark, 1982">
					<img class="m-item" src="/graphix/stickers/hallmark_halloween_spider.png" alt="tiny black spider"
						data-credit="https://transparentstickers.tumblr.com/post/185014581598"
						data-credit-label="transparentstickers"
						data-caption="design by Hallmark, 1982">
						
					<!--sandylion ocean-->
					<img class="m-item" src="/graphix/stickers/sandylion_ocean_shark_2.png" alt="blue grinning shark"
						data-credit="https://transparentstickers.tumblr.com/post/185404486978/"
						data-credit-label="transparentstickers"
						data-caption="design by the sandylion sticker company">
					<img class="m-item" src="/graphix/stickers/sandylion_ocean_coral.png" alt="simple teal and yellow spotted corals"
						data-credit="https://transparentstickers.tumblr.com/post/185404486978/"
						data-credit-label="transparentstickers"
						data-caption="design by the sandylion sticker company">
					<img class="m-item" src="/graphix/stickers/sandylion_ocean_shark_1.png" alt="purple hammerhead shark"
						data-credit="https://transparentstickers.tumblr.com/post/185404486978/"
						data-credit-label="transparentstickers"
						data-caption="design by the sandylion sticker company">
					
					<!--small muted rainbows-->
					<img class="m-item" src="/graphix/stickers/tiny-rainbow.png" alt="tiny muted color rainbow"
						data-credit="https://transparentstickers.tumblr.com"
						data-credit-label="transparentstickers">
					<img class="m-item" src="/graphix/stickers/music-note-rainbow.png" alt="music notes over a muted rainbow"
						data-credit="https://transparentstickers.tumblr.com"
						data-credit-label="transparentstickers">
					
					<!--mrs grossman computer parts-->
					<img class="m-item" src="/graphix/stickers/mrs-grossman-monitor.png" alt="computer monitor and keyboard"
						data-credit="https://transparentstickers.tumblr.com/post/713576924804415488"
						data-credit-label="transparentstickers"
						data-caption="design by the mrs grossman sticker company">
					<img class="m-item" src="/graphix/stickers/mrs-grossman-mouse.png" alt="small gray mouse"
						data-credit="https://transparentstickers.tumblr.com/post/713576924804415488"
						data-credit-label="transparentstickers"
						data-caption="design by the mrs grossman sticker company">
					<img class="m-item" src="/graphix/stickers/mrs-grossman-floppy-blue.png" alt="blue floppy disk"
						data-credit="https://transparentstickers.tumblr.com/post/713576924804415488"
						data-credit-label="transparentstickers"
						data-caption="design by the mrs grossman sticker company">
					<img class="m-item" src="/graphix/stickers/mrs-grossman-floppy-red.png" alt="red floppy disk"
						data-credit="https://transparentstickers.tumblr.com/post/713576924804415488"
						data-credit-label="transparentstickers"
						data-caption="design by the mrs grossman sticker company">
					<img class="m-item" src="/graphix/stickers/mrs-grossman-floppy-yellow.png" alt="yellow floppy disk"
						data-credit="https://transparentstickers.tumblr.com/post/713576924804415488"
						data-credit-label="transparentstickers"
						data-caption="design by the mrs grossman sticker company">

					<!-- sandylion stars -->
					<img class="m-item" src="/graphix/stickers/sandylion-glitter-star-1.png" alt="blue glitter shooting star"
						data-caption="design by the sandylion sticker company<p>transparent png by me">
					<img class="m-item" src="/graphix/stickers/sandylion-glitter-star-2.png" alt="small gold glitter star"
						data-caption="design by the sandylion sticker company<p>transparent png by me">
					<img class="m-item" src="/graphix/stickers/sandylion-glitter-star-3.png" alt="gold glitter shooting star"
						data-caption="design by the sandylion sticker company<p>transparent png by me">
					<img class="m-item" src="/graphix/stickers/sandylion-glitter-star-4.png" alt="small silver glitter star"
						data-caption="design by the sandylion sticker company<p>transparent png by me">
					
					<!--sandylion fuzzy hats-->
					<img class="m-item" src="/graphix/stickers/sandylion-fuzzy-hat-1.png" alt="green dragon tail shaped fuzzy hat"
						data-caption="design by the sandylion sticker company<p>transparent png by me">
					<img class="m-item" src="/graphix/stickers/sandylion-fuzzy-hat-2.png" alt="fuzzy orange hat with bells and red spirals"
						data-caption="design by the sandylion sticker company<p>transparent png by me">
					<img class="m-item" src="/graphix/stickers/sandylion-fuzzy-hat-3.png" alt="rainbow fuzzy top hat"
						data-caption="design by the sandylion sticker company<p>transparent png by me">
					<img class="m-item" src="/graphix/stickers/sandylion-fuzzy-hat-4.png" alt="fuzzy green and blue striped pointy hat with a star on the end"
						data-caption="design by the sandylion sticker company<p>transparent png by me">
					<img class="m-item" src="/graphix/stickers/sandylion-fuzzy-hat-5.png" alt="fuzzy red bowler hat"
						data-caption="design by the sandylion sticker company<p>transparent png by me">
					<img class="m-item" src="/graphix/stickers/sandylion-fuzzy-hat-6.png" alt="fuzzy blue, pink, and orange jester hat with bells"
						data-caption="design by the sandylion sticker company<p>transparent png by me">
					
					<!--sandylion bubble bunnies-->
					<img class="m-item" src="/graphix/stickers/sandylion-bubble-bunny-1.png" alt="light brown bunny in a yellow jumper, using a bubble wand to blow a large pink bubble"
						data-caption="design by the sandylion sticker company<p>transparent png by me">
					<img class="m-item" src="/graphix/stickers/sandylion-bubble-bunny-2.png" alt="light brown bunny in a frilly pink dress holding a bubble wand with a large yellow bubble"
						data-caption="design by the sandylion sticker company<p>transparent png by me">
					
					<img class="m-item" src="/graphix/stickers/sandylion-kite-tiger.png" alt="smiling orange tiger standing on its hind legs holding a brightly colored starry kite"
						data-caption="design by the sandylion sticker company<p>transparent png by me">
					
					<!--american greetings halloween-->
					<img class="m-item" src="/graphix/stickers/american-greetings-halloween-worm.png" alt="stylized long purple bug with orange spots. it has many legs and its tail is curled in a spiral"
						data-credit="https://transparentstickers.tumblr.com/post/730106037298937856"
						data-credit-label="transparentstickers"
						data-caption="design by the american greetings company">
					<img class="m-item" src="/graphix/stickers/american-greetings-halloween-pumpkin.png" alt="large smiling jack-o-lantern"
						data-credit="https://transparentstickers.tumblr.com/post/730106037298937856"
						data-credit-label="transparentstickers"
						data-caption="design by the american greetings company">
					<img class="m-item" src="/graphix/stickers/american-greetings-halloween-bug.png" alt="tiny green bug with round eyes"
						data-credit="https://transparentstickers.tumblr.com/post/730106037298937856"
						data-credit-label="transparentstickers"
						data-caption="design by the american greetings company">
					<img class="m-item" src="/graphix/stickers/american-greetings-halloween-snake.png" alt="stylized green snake with jagged teeth and pink eyes"
						data-credit="https://transparentstickers.tumblr.com/post/730106037298937856"
						data-credit-label="transparentstickers"
						data-caption="design by the american greetings company">
					<img class="m-item" src="/graphix/stickers/american-greetings-halloween-spider-web.png" alt="stylized black spider with yellow eyes at the center of a small web"
						data-credit="https://transparentstickers.tumblr.com/post/730106037298937856"
						data-credit-label="transparentstickers"
						data-caption="design by the american greetings company">
					
					<!-- garfield halloween -->
					<img class="m-item" src="/graphix/stickers/garf_halloween_1.png" alt="Garfield the cartoon cat facing the viewer while happily holding a jack o’ lantern surrounded by vines."
						data-credit="https://transparentstickers.tumblr.com/post/665306280526757888"
						data-credit-label="transparentstickers">
					<img class="m-item" src="/graphix/stickers/garf_halloween_2.png" alt="Garfield the cartoon cat smiling widely and holding out a hand while wearing a simple black mask."
						data-credit="https://transparentstickers.tumblr.com/post/665306280526757888"
						data-credit-label="transparentstickers">
					<img class="m-item" src="/graphix/stickers/garf_halloween_bandit.png" alt="Garfield the cartoon cat relaxing inside a jack o’ lantern, smiling at the viewer and wearing the top of the pumpkin as a hat."
						data-credit="https://transparentstickers.tumblr.com/post/665306280526757888"
						data-credit-label="transparentstickers">
				</div>
			</section>
			<!-- end of stickers -->
		
		</div>
		
		<script>
			graphixPageInit();
		</script>
	</body>
	<!--------------END BODY------------->
</html>
