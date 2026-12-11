// runs when all images have loaded
window.addEventListener('load', ()=>{
	Promise.all(Array.from(document.images).filter(img => !img.complete).map(img => new Promise(resolve => { img.onload = img.onerror = resolve; }))).then(() => {
		// show loaded elements
		let loadEls = document.getElementsByClassName('open-on-load');
		let length = loadEls.length;
		for (let i = 0; i < length; i++) { loadEls[0].classList.remove('open-on-load'); }
		// hide load screen
		document.getElementById('load-screen').classList.add('hidden');
		// execute magnifier function
		if (typeof magnify != "undefined") magnify("shadow-box-img", 2);
	});
});