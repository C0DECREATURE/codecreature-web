<?php

// Initialize the session if not already started
if(session_id() == '' || !isset($_SESSION) || session_status() === PHP_SESSION_NONE) { session_start(); }

// Include chat database connection file
require_once $_SERVER['DOCUMENT_ROOT']."/chat/connect.php";
// Include chat functions file
require_once $_SERVER['DOCUMENT_ROOT']."/chat/chat-functions.php";
// Include user database functions
require_once $_SERVER['DOCUMENT_ROOT']."/user/database.php";

$logged_in = isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true;
$user_id = isset($_SESSION["id"]) ? $_SESSION["id"] : '0';
$user_IP = $_SERVER['REMOTE_ADDR'];
$username = getUsername($user_id);
$user_icon = getIcon($user_id);
$user_auth = getAuthorization($user_id);

?>
<!DOCTYPE html>
<html lang="en"><head>
    <meta charset="UTF-8">
    <meta name="viewport" content="widateh=device-widateh, initial-scale=1.0">
    <title><?php echo $chatroom_name; ?> chat</title>
		<meta name="description" content=
			"<?php echo empty($meta_description) ? "Chat room on codecreature.net." : $meta_description; ?>">
		<meta name="keywords" content=
			"<?php echo empty($meta_keywords) ? "" : $meta_keywords.", "; ?>chat, forum, discussion, message">
		<meta name="author" content="codecreature">
		
		<!-- universal base javascript -->
		<script src="/codefiles/required.js?fileversion=20260928"></script>
		<!-- universal base css -->
		<link href="/codefiles/required.css?fileversion=20260928" rel="stylesheet" type="text/css"></link>
		
		<!-- page settings -->
		<script src="/codefiles/page-settings.min.js?fileversion=20260928"></script>
		<!-- typing quirk alt text -->
		<script src="/codefiles/typing-quirks.min.js?fileversion=20260928"></script>
		
		<!-- fonts -->
		<script>fonts.load('Yet R','Super Comic')</script>
		
		<!-- svg icons -->
		<script src="/graphix/svg-icons/svg-icons.js?fileversion=20260928" id="svg-icons-js"></script>
		
		<!--base stylesheet-->
		<link href="/style.css?fileversion=20260928" rel="stylesheet" type="text/css" media="all">
		<!--bbcode stylesheet-->
		<link href="/chat/bbcode.css?fileversion=20261130" rel="stylesheet" type="text/css" media="all">
		<!--chat stylesheet-->
		<link href="/chat/chat.css?fileversion=202611192" rel="stylesheet" type="text/css" media="all">
		
		<?php if ($chat_table == "garf_chat") { ?>
			<link href="/shrines/garfield/palette.css?fileversion=20261225" rel="stylesheet" type="text/css" media="all">
			<link href="/shrines/garfield/chat.css?fileversion=20261225" rel="stylesheet" type="text/css" media="all">
		<?php } ?>
		
		<!-- jQuery -->
		<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <!-- chat code -->
		<script>
			<?php
				echo 'const chatTableName = "'.$chat_table.'";';
				echo 'const chatroomName = "'.$chatroom_name.'";';
				echo 'const userAuth = "'. getAuthorization($user_id) .'";';
				echo 'const oldestMessageId = '. getOldestMessageId($chat_table) .';';
			?>
			window.top.postMessage(`{"type":"newChatroom","name":"${chatroomName}"}`, '*');
		</script>
    <script src="/chat/liveChat.js?fileversion=20261128"></script>
    <script src="/chat/chatFunctions.js?fileversion=20261128"></script>
		
		<base target="_top">
</head>
<body>
	<main class="chatbox">
		<header>
			<a href="/chat" target="_self">menu</a>
			<div class="wrapper">
				<button onclick="
					let user = document.getElementById('user');
					user.classList.toggle('hidden');
					if (user.classList.contains('hidden')) {
						this.innerHTML = this.dataset.label;
					} else {
						user.focus();
						this.innerHTML = 'return to chat';
					}
				" data-label="<?php echo $logged_in ? $username : 'log in'; ?>">
					<?php echo $logged_in ? $username : 'log in'; ?>
				</button>
				<button id="page-settings-button" class="open-page-settings" aria-label="page settings">
					<i class="svg-icon svg-icon-solid" data-icon="gear-solid" alt="">
						<svg viewBox="0 0 132.29201 132.29201" xmlns="http://www.w3.org/2000/svg">
							<path style="stroke-linejoin:round;stroke-linecap:butt;" d="M 58.475469,8.2100704 V 25.772997 A 41.184249,41.184253 0 0 0 35.106834,39.084493 L 20.308319,30.540394 12.64347,43.816052 27.439039,52.358188 a 41.184249,41.184253 0 0 0 -2.48311,13.787695 41.184249,41.184253 0 0 0 2.392781,13.545669 l -14.70524,8.490098 7.155267,13.56973 15.138236,-8.739987 a 41.184249,41.184253 0 0 0 23.538496,13.507377 v 16.9748 l 15.329698,0.58813 V 106.51877 A 41.184249,41.184253 0 0 0 97.497322,92.806186 l 15.493668,8.945194 7.15527,-13.56973 -15.124,-8.732125 A 41.184249,41.184253 0 0 0 107.3247,66.145883 41.184249,41.184253 0 0 0 105.01048,52.554559 L 120.14626,43.816052 112.4819,30.540394 97.340717,39.282337 A 41.184249,41.184253 0 0 0 73.805167,25.688558 V 8.2100704 Z m 7.664849,31.9490626 a 25.987005,25.986999 0 0 1 25.98724,25.98675 25.987005,25.986999 0 0 1 -25.98724,25.987241 25.987005,25.986999 0 0 1 -25.98675,-25.987241 25.987005,25.986999 0 0 1 25.98675,-25.98675 z" />
						</svg>
					</i>
				</button>
				<div id="page-settings-contents" class="page-settings-contents hidden" ariaLabel="page settings"></div>
			</div>
		</header>
		
		<iframe id="user" class="hidden" src="/user"></iframe>
		<script>
			// whether the user is logged in
			<?php $bool = $logged_in ? "true" : "false"; echo 'var loggedIn = '. $bool .';'; ?>
			// when the user iframe loads a new page, check if user login status should change
			document.getElementById('user').addEventListener('load',()=>{
				let loc = user.contentWindow.location.pathname;
				if (loggedIn && loc.includes('/user/login')) {
					console.log('user logged out!');
					loggedIn = false;
					location.reload();
				} else if (!loggedIn && loc.includes('/user/details')) {
					console.log('user logged in!');
					loggedIn = true;
					location.reload();
				}
			});
		</script>
		
		<section class="messages" id="messages">
			<!--load older messages button-->
			<button id="load-older" class="hidden" onclick="loadOlderChat();">load older messages</button>
			
			<!--right click message edit menu-->
			<div id="right-click-menu" class="right-click-menu hidden">
				<!--reply-->
				<button id="right-click-reply" 
				onclick="replyToMessage(this.parentNode.dataset.messageId);">
					Reply
				</button>
				<!--quote-->
				<button id="right-click-quote" 
				onclick="quoteReplyMessage(this.parentNode.dataset.messageId);">
					Quote Reply
				</button>
				<!--copy-->
				<button id="right-click-copy" 
				onclick="copyMessage(this.parentNode.dataset.messageId);">
					Copy Message
				</button>
				<!--copy-->
				<button id="right-click-copy" 
				onclick="copyMessageBbcode(this.parentNode.dataset.messageId);">
					Copy BBCode
				</button>
				<!--report-->
				<button id="right-click-report" class="txt-red" onclick="reportMessage(this.parentNode.dataset.messageId);">Report</button>
				<!--ban-->
				<button id="right-click-ban" class="txt-red" onclick="openBanMenu(this.parentNode.dataset.messageId);">Ban User</button>
				<!--edit-->
				<button id="right-click-edit" 
				onclick="openMessageEditor(this.parentNode.dataset.messageId);">
					Edit
				</button>
				<!--delete-->
				<button id="right-click-delete" class="txt-red" onclick="deleteMessage(this.parentNode.dataset.messageId);">Delete</button>
			</div>
			<!--right click link menu-->
			<div id="right-click-menu-link" class="right-click-menu hidden">
				<!--open in new tab-->
				<a id="right-click-link-newTab" target="_blank">Open Link in New Tab</a>
				<!--copy address-->
				<button id="right-click-link-copy" onclick="writeClipboardText(this.parentNode.dataset.url)">
					Copy Link Address
				</button>
				<!--copy inner text-->
				<button id="right-click-link-copyText" onclick="writeClipboardText(this.parentNode.dataset.text)">
					Copy Link Text
				</button>
			</div>
			<script>document.addEventListener("click",hideRightClickMenus);</script>
			
			<?php if ($logged_in) { ?>
				<!--message edit popup-->
				<form popover id="edit-message" class="popup-menu">
					<header><h3>Edit Message</h3></header>
					<div class="content">
						<textarea id="edit-message-new-text" name="new-message" maxlength="<?php echo $max_message_length; ?>" autocomplete="off"></textarea>
						<div class="bottom-buttons">
							<button class="cancel" type="button" onclick="this.closest('form').hidePopover();">cancel</button>
							<button class="submit" id="edit-message-submit" type="submit">update</button>
						</div>
					</div>
				</form>
				<script>
					function openMessageEditor(messageId) {
						let msgEl = document.getElementById('message-' + messageId);
						let form = document.getElementById('edit-message');
						let textArea = document.getElementById('edit-message-new-text');
						
						form.showPopover();
						form.dataset.messageId = messageId;
						
						// put message contents in editor text area
						textArea.value = decodeURI(msgEl.dataset.rawBbcode.replaceAll("[br]","\n"));
						
						textArea.focus();
					}
					
					(()=>{
						let form = document.getElementById('edit-message');
						
						// send on enter key
						// don't send if shift+enter
						document.getElementById("edit-message-new-text").addEventListener("keypress", (e)=>{
							if (e.key === "Enter" && !e.shiftKey) {
								e.preventDefault();
								document.getElementById("edit-message-submit").click();
							}
						});
						
						// submit form without refreshing page
						form.addEventListener("submit", function(e){
							e.preventDefault();
							let formProps = Object.fromEntries(new FormData(form));
							editMessage(form.dataset.messageId,formProps['new-message']);
							form.hidePopover();
						});
					})();
				</script>
			<?php } ?>
			
			<?php
			// only load banning option if user is a mod or admin
			if ($user_auth == "moderator" || $user_auth == "admin") { ?>
			<!--ban user popup-->
			<form popover id="ban-user" class="popup-menu">
				<header><h3>Banning User: <span class="name"></span></h3></header>
				<div class="content">
					<div class="form-section">
						Reason:
						<input type="text" id="ban-reason" name="ban-reason" maxlength="100" placeholder="Type a short explanation"></input>
					</div>
					<div class="form-section" id="ban-IP-section">
						<input type="checkbox" id="ban-IP" name="include-IP"></input>
						<label for="ban-IP">Include IP address in ban</label>
						<script>
							(()=>{
								let input = document.getElementById("ban-IP");
								input.addEventListener("change",(e)=>{
									if (!input.checked) document.getElementById("ban-new-account").checked = false;
								});
							})();
						</script>
					</div>
					<div class="form-section" id="ban-anon-only-section">
						<input type="checkbox" id="ban-anon-only" name="not-ban-anon-only"></input>
						<label for="ban-anon-only">Ban logged in users from this address</label>
						<script>
							(()=>{
								let input = document.getElementById("ban-anon-only");
								input.addEventListener("change",(e)=>{
									if (input.checked) document.getElementById("ban-IP").checked = true;
								});
							})();
						</script>
					</div>
					<div class="form-section">
						Include in ban:
						<div>
							<input type="checkbox" name="ban-chat" id="ban-chat" checked></input>
							<label for="ban-chat">Chat messages</label>
						</div>
						<div>
							<input type="checkbox" name="ban-custom-content" id="ban-custom-content"></input>
							<label for="ban-custom-content">Custom content (e.g. profiles)</label>
						</div>
						<div>
							<input type="checkbox" name="ban-games" id="ban-multiplayer"></input>
							<label for="ban-multiplayer">Multiplayer gameplay</label>
						</div>
						<div>
							<input type="checkbox" name="ban-new-account" id="ban-new-account"></input>
							<label for="ban-new-account">Making new accounts</label>
							<script>
								(()=>{
									let input = document.getElementById("ban-new-account");
									input.addEventListener("change",(e)=>{
										if (input.checked) document.getElementById("ban-IP").checked = true;
									});
								})();
							</script>
						</div>
					</div>
					<div class="form-section">
						Ban Duration:
						<div>
							<input type="radio" name="ban-duration" value="1d" id="duration-1"></input>
							<label for="duration-1">1 day</label>
						</div>
						<div>
							<input type="radio" name="ban-duration" value="7d" id="duration-7"></input>
							<label for="duration-7">7 days</label>
						</div>
						<div>
							<input type="radio" name="ban-duration" value="30d" id="duration-30"></input>
							<label for="duration-30">30 days</label>
						</div>
						<div>
							<input type="radio" name="ban-duration" value="" id="duration-forever" checked></input>
							<label for="duration-forever">Forever</label>
						</div>
					</div>
					<div class="bottom-buttons">
						<button type="button" class="cancel" onclick="this.closest('form').hidePopover();">cancel</button>
						<button class="submit" id="ban-user-submit" type="submit">ban</button>
					</div>
				</div>
			</form>
			<script>
				function openBanMenu(messageId) {
					let msgEl = document.getElementById('message-' + messageId);
					let form = document.getElementById('ban-user');
					
					form.showPopover();
					form.dataset.messageId = messageId;
					if (msgEl.dataset.uid == "0") {
						document.getElementById('ban-IP-section').classList.add('hidden');
					} else {
						document.getElementById('ban-IP-section').classList.remove('hidden');
					}
					form.reset();
					// put username in menu
					form.querySelector('.name').innerHTML = msgEl.querySelector(".username").innerHTML;
					
					form.focus();
				}
				
				(()=>{
					let form = document.getElementById('ban-user');
					
					// submit form without refreshing page
					form.addEventListener("submit", function(e){
						e.preventDefault();
						let formProps = Object.fromEntries(new FormData(form));
						formProps["message-id"] = form.dataset.messageId;
						banMessageAuthor(formProps);
						form.hidePopover();
					});
				})();
			</script>
			<?php } ?>
			
		</section>
		
		<form id="new-message" method="POST" action="/chat/send-message.php">
			<input type="hidden" name="chat-table" value="<?php echo $chat_table; ?>"></input>
			<textarea id="message-input" name="message" minlength="1" maxlength="<?php echo $max_message_length; ?>" autocomplete="off" placeholder="type a message..."></textarea>
			<button id="new-message-submit" type="submit" name="submit"><span>send</span></button>
		</form>
		<script>
			(()=>{
				let form = document.getElementById('new-message');
				
				// send on enter key
				// don't send if shift+enter
				document.getElementById("message-input").addEventListener("keypress", (e)=>{
					if (e.key === "Enter" && !e.shiftKey) {
						if (!sendingMessage) {
							e.preventDefault();
							document.getElementById('new-message-submit').click();
						}
					}
				});
				
				// submit form without refreshing page
				form.addEventListener("submit", function(e){
					if (!sendingMessage) {
						document.getElementById('new-message-submit').disabled = true;
						e.preventDefault();
						let formProps = Object.fromEntries(new FormData(form));
						sendMessage(formProps['message']);
					}
				});
			})();
		</script>
		
		<div class="hidden" id="loading-older-popup">
			Loading messages<span class="dots"></span>
		</div>
	</main>
		
</body></html>