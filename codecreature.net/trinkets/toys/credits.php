<?php
$illustrations = [
];

$objects = [
	[
		"img"=>"rough_snailfish.png",
		"name"=>"Snailfish bottlecap figurine",
		"description"=>"from Kaiyodo's Deep Sea Odyssey toy line, featuring an unspecified <a href='https://en.wikipedia.org/wiki/Careproctus'>Careproctus</a> snailfish species",
		"footer"=>"found on <a href='https://ebay.io/m/gjdarF'>eBay</a>",
	],
	[
		"img"=>"beads_meow.png",
		"name"=>"Alphabet beads",
		"credit"=>"from <a href='https://www.tumblr.com/777polaris/804345126909509632?source=share'>777polaris</a>"
	],
	[
		"img"=>"capsule_machine/main.png",
		"name"=>"Capsule machine toy",
		"credit"=>"sold by <a href='https://www.amazon.com/dp/B0DPWMZ662?th=1'>Skirfy</a>"
	],
];

$backgrounds = [
	[
		"img"=>"/graphix/bg/perler_smiles_green.png",
		"name"=>"Perler bead smiley faces",
		"credit"=>" by <a href='https://internetbee.neocities.org/graphics/patterns#beady-faces'>internetbee</a>"
	],
	[
		"img"=>"/graphix/bg/fauxfur_white.jpg",
		"name"=>"Faux fur",
		"credit"=>" by <a href='https://internetbee.neocities.org/graphics'>internetbee</a>"
	],
	[
		"img"=>"/graphix/bg/water.png",
		"name"=>"Water texture",
		"credit"=>" by <a href='https://www.deviantart.com/berserkitty/art/Seamless-Cartoon-styled-Water-Texture-743787929'>Berserkitty</a>"
	],
];

$misc = [
];

$mine = [
];
/* TEMPLATE
	[
		"img"=>"",
		"name"=>"",
		"description"=>"",
		"credit"=>"",
		"footer"=>"",
	],
*/

$credSections = [
	["Objects",$objects],
	["Backgrounds",$backgrounds],
	//["Miscellaneous",$misc],
	//["My Images",$mine,"Photos I took myself, mostly of objects I own. Free to use for non-commercial purposes. Credit appreciated but not required."],
];

// insert a section with name $title
// and $arr array of credit image info
function insertSection($title,$arr,$description=null) { ?>
	<section id="<?php echo getSectionHash($title); ?>" class="credit-section">
		<header><h3><?php echo $title; ?></h3></header>
		<?php
			if (!empty($description)) { echo "<p class='section-description'>$description</p>"; }
			foreach ($arr as $cred) { insertCreditLine($cred); }
		?>
	</section>
<?php
}

function getInfoArr($keys,$arr) {
	$output = [];
	foreach ($keys as $key) {
		if (array_key_exists($key,$arr)) $output[] = "<span class='$key'>".$arr[$key]."</span>";
	}
	return $output;
}
// insert a line with the image and description/credit
function insertCreditLine($i) { 
	$src = (substr($i["img"], 0, 1) == "/" ? "" : "images/").$i["img"];
	?>
	<div class="credit-line">
		<a class="img-wrapper" href="<?php echo $src; ?>" target="_blank">
			<img src="<?php echo $src; ?>" alt="">
		</a>
		<p><?php
			$strings = getInfoArr(["name","description","credit","footer"],$i);
			echo implode("<br>",$strings);
		?></p>
	</div>
<?php
}

function getSectionHash($str) {
	$hash = strtolower(str_replace(["&","  "," "],[""," ","-"],$str));
	return $hash;
}
?>

<div popover id="credits" class="framed"><div class="wrapper">
	<h2>Credits</h2>
	
	<section class="toc">
		<header><h3>Table of Contents</h3></header>
		<ol>
			<li><a href="#blogs" target="_self">Blog Sources</a></li>
			<?php
			foreach ($credSections as $s) {
				$name = $s[0];
				$hash = getSectionHash($name);
				echo "<li><a href='#$hash' target='_self'>$name</a></li>";
			}
			?>
		</ol>
	</section>
	
	<section class="credit-section">
		<p>Credit provided for anything I've been able to trace to its original source.</p>
		<p>Most images have been edited and downsized from their original resolutions. If you would like a copy of any original full-resolution transparent files, feel free to send a <a href="/chat/general">chat message</a> or <a href="mailto:admin@codecreature.net">email</a><i>!</i></p>
	</section>
	
	<section id="blogs" class="credit-section">
		<header><h3>Code Snippets</h3></header>
		Code and image edits for the aquarium and capsule machine are my own work. You're welcome to reference them for your own projects!
	</section>
	
	<?php foreach ($credSections as $s) {
		$desc = empty($s[2]) ? "" : $s[2];
		insertSection($s[0],$s[1],$desc); 
	}?>
	
	<br><button class="close" popovertarget="credits">Close</button>
</div></div>