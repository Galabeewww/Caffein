let currentPos = 0;
const content = document.getElementsByClassName("game-card");
const page = content.length;
const canvas = document.getElementById("mobile");

function drawMobile(){
	let prev = document.getElementById("prv");
	let next = document.getElementById("nxt");
	canvas.innerHTML = content[currentPos].innerHTML;
	if(currentPos==0){
		prev.style.visibility = "hidden";
	} else if (currentPos == content.length-1) {
		next.style.visibility = "hidden";
	} else {
		prev.style.visibility = "visible";
		next.style.visibility = "visible";
	}
}


function nextSlide(){
	currentPos = currentPos+1;
	drawMobile();
}

function prevSlide(){
	currentPos = currentPos-1;
	drawMobile();
}
drawMobile()