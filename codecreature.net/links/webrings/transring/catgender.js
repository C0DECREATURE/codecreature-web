// self-contained image replacement for transring
(()=>{
	var transRing = document.getElementById('transring');
	// if the transring element exists
	if (transRing) {
		// get all images in the transing the web widget
		let transringImgs = transRing.getElementsByTagName('img');
		// base image source for replacements
		let path = "/links/webrings/transring/";
		// replace images
		for ( let i = 0; i < transringImgs.length; i++ ) {
			let im = transringImgs[i];
			if ( im.src.endsWith("button.png") ) im.src = path + "catgender.png";
			else if ( im.src.endsWith("left.png") ) im.src = path + "catgender_left.png";
			else if ( im.src.endsWith("right.png") ) im.src =  path + "catgender_right.png";
		}
	}
})();