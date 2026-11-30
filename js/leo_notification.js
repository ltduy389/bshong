function playSound(filename){ 
	document.getElementById("notification_sound").innerHTML='<audio autoplay="autoplay"><source src="' + filename + '.mp3" type="audio/mpeg" /><source src="' + filename + '.ogg" type="audio/ogg" /><embed hidden="true" autostart="true" loop="false" src="' + filename +'.mp3" /></audio>';
}
function notifyMe() {
	// Let's check if the browser supports notifications
	if (!("Notification" in window)) {
		alert("This browser does not support desktop notification");
	}
	// Let's check whether notification permissions have already been granted
	else if (Notification.permission === "granted") {
		// If it's okay let's create a notification
		var notification = new Notification("Hi there!");
	}
	// Otherwise, we need to ask the user for permission
	else if (Notification.permission !== 'denied') {
		Notification.requestPermission(function (permission) {
			// If the user accepts, let's create a notification
			if (permission === "granted") {
				var notification = new Notification("Hi there!");
			}
		});
	}
	// At last, if the user has denied notifications, and you 
	// want to be respectful there is no need to bother them any more.
}

Notification.requestPermission().then(function(result) {
	console.log(result);
});



function link_Notification(theBody = "", theTitle = "", link = "") {
	if(theBody == "") theBody = "N/A";
	if(theTitle == "") theTitle = "Thông báo";
	var options = {
		body: theBody,
		icon: '../notification/icon.png'
	}
	var n = new Notification(theTitle,options);
	if(link != ""){
		n.onclick = function(event) {
			event.preventDefault();
			window.open(link, '_blank');
		}
	}
	playSound("../notification/notification");
	setTimeout(n.close.bind(n), 5000);
}

function drugDuyetThuoc_Notification(theBody = "", theTitle = "", search) {
	if(theBody == "") theBody = "N/A";
	if(theTitle == "") theTitle = "Thông báo";

	var options = {
		body: theBody,
		icon: '../notification/icon.png'
	}
	var n = new Notification(theTitle, options);
	if(search != ""){
		n.onclick = function(event) {
			event.preventDefault();
			$('#s_sophieu').val(search);
			LayDanhSachPhieu();
		}

	}
	playSound("../notification/notification");
	setTimeout(n.close.bind(n), 5000);
}