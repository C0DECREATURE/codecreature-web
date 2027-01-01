/* widget code
<div id="transring">
<script type="text/javascript" src="https://transring.neocities.org/onionring-variables.js"></script>
<script type="text/javascript" src="https://transring.neocities.org/onionring-widget.js"></script>
<script type="text/javascript" src="/links/webrings/transring-catgender.js"></script>
</div>
*/
(()=>{
	// all images in the transing the web widget
	var transringImgs = document.querySelector('#transring').querySelectorAll('img');
	// replace images
	for ( let i = 0; i < transringImgs.length; i++ ) {
		var im = transringImgs[i];
		if ( im.src.endsWith("button.png") ) im.src = '/links/webrings/transring/catgender.png';
		else if ( im.src.endsWith("left.png") ) im.src = '/links/webrings/transring/catgender_left.png';
		else if ( im.src.endsWith("right.png") ) im.src = '/links/webrings/transring/catgender_right.png';
	}
})();