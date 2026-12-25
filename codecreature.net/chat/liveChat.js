// messages container element
var messageContainer;

$(document).ready(function(){    
	messageContainer = document.getElementById('messages');
	messageContainer.scrollTo(0, messageContainer.scrollHeight);
  loadChat();
});

Date.prototype.stdTimezoneOffset = function () {
	var jan = new Date(this.getFullYear(), 0, 1);
	var jul = new Date(this.getFullYear(), 6, 1);
	return Math.max(jan.getTimezoneOffset(), jul.getTimezoneOffset());
}

let localDate = new Date();
let timezoneOffset = localDate.getTimezoneOffset() * 60;

// returns integer id of oldest message that has been loaded on the page
function getOldestLoadedMessage() {
	let messages = document.getElementsByClassName('message');
	let oldestMsg = 1;
	if (messages.length > 0) oldestMsg = Number(messages[messages.length - 1].id.replaceAll('message-',''));
	return oldestMsg;
}

// default title of HTML page
var defaultPageTitle = document.title;
var unreadMessages = 0;
// whether an initial set of messages has already been loaded on the page
var initialLoaded = false;
// whether a new set of messages is currently being loaded
var chatIsLoading = false;
// timestamp of last edit check
var lastEditCheck = Date.now() / 1000;
// load all new messages
function loadChat(repeat){
	if ((typeof sendingMessage == 'undefined' || sendingMessage == false) && chatIsLoading == false) {
		chatIsLoading = true;
		
		// get the id of the latest loaded message
		let messages = document.getElementsByClassName('message','deleted');
		let latestMsgId = 0;
		if (messages.length > 0) latestMsgId = Number(messages[0].id.replaceAll('message-',''));
		
		// load messages newer than the latest loaded message
		let getVars = "chat_table=" + chatTableName + "&from=" + latestMsgId + "&timezone-offset=" + timezoneOffset;
		$.get("/chat/loader.php?" + getVars, function(content){
			if (content != "") {
				// add the new loaded messages
				$('#messages').prepend(content);
				// update the "load older" button
				updateLoadOlder();
				// notify user about new messages if needed
				if (initialLoaded && unreadMessages != 0) {
					window.top.postMessage(`{"type":"newMessage","unread":${unreadMessages}}`, '*');
					// if the window isn't open/focused, update title to reflect unread messages
					if (!document.hasFocus()) document.title = unreadMessages + " new message" + (unreadMessages == 1 ? "" : "s");
				}
			}
			// flag that loading is complete
			chatIsLoading = false;
			// flag that initial message set has loaded
			initialLoaded = true;
		});
		
		if (initialLoaded) {
			const xhr = new XMLHttpRequest();
			xhr.open("POST", "/chat/check-edits.php", true);
			xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
			// do stuff when request finishes
			xhr.onreadystatechange = () => {
				if (xhr.readyState === XMLHttpRequest.DONE && xhr.status === 200) {
					if (xhr.responseText != "") {
						try {
							let editedMessages = JSON.parse(xhr.responseText);
							for (let i = 0; i < editedMessages.length; i++) {
								console.log('updating message id #'+editedMessages[i]);
								refreshMessage(editedMessages[i]);
							}
						} catch (error) {
							console.error(xhr.responseText);
						}
					}
				}
			};
			// send the variables
			xhr.send(`from=${getOldestLoadedMessage()}&since=${lastEditCheck}&chat-table=${chatTableName}`);
			// log the new last edit check time
			lastEditCheck = (Date.now() / 1000) - 5; // 5 seconds of extra just in case of lag
		}
	}
	if (repeat !== false) setTimeout(loadChat, 4000);
}

// reset unread count & display
function resetUnreadCount() {
	unreadMessages = 0;
	document.title = defaultPageTitle;
}
// reset unread when window opened/focused
window.addEventListener("focus",resetUnreadCount);
// reset unread count when asked by another page
window.onmessage = function(e) {
	if (e.data == 'resetUnread') { resetUnreadCount(); }
}

function loadOlderChat(seekMessage) {
	//document.getElementById('load-older').disabled = true;
	document.getElementById('loading-older-popup').classList.remove('hidden');
	
	let oldestMsg = getOldestLoadedMessage();
	
	let query = "chat_table=" + chatTableName + "&to=" + oldestMsg + "&timezone-offset=" + timezoneOffset;
	if (typeof(seekMessage) == "number") query += "&limit=200";
	
	$.get("/chat/loader.php?" + query, function(data){
			content = data;
			$('#messages').append(content);
			//document.getElementById('loading-older-popup').classList.add('hidden')
			updateLoadOlder();
			if (typeof(seekMessage) == "number") { jumpToMessage(seekMessage); }
	});
}
function updateLoadOlder() {
	if (oldestMessageId < getOldestLoadedMessage()) {
		document.getElementById('load-older').disabled = false;
		document.getElementById('load-older').classList.remove('hidden');
	} else {
		document.getElementById('load-older').classList.add('hidden');
	}
}

function jumpToMessage(id) {
	console.log("jumping");
	window.location.hash = "";
	let elId = "message-"+id;
	console.log(elId);
	if (document.getElementById(elId)) {
		console.log("found message!");
		window.location.hash = "#"+elId;
	} else {
		console.log("loading older to find message...");
		loadOlderChat(id);
	}
}