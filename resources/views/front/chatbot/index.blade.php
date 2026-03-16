<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>ChatBot Integration</title>
	<style>
		body {
			font-family: Arial, sans-serif;
			margin: 0;
			padding: 0;
			height: 100vh;
			display: flex;
			flex-direction: column;
		}

		.content {
			padding: 20px;
			flex: 1;
		}

		h1 {
			color: #333;
			margin-top: 0;
		}

		.chatbot-container {
			position: fixed;
			bottom: 20px;
			right: 20px;
			width: 380px;
			height: 600px;
			z-index: 1000;
			box-shadow: 0 4px 20px rgba(0,0,0,0.15);
			border-radius: 12px;
			overflow: hidden;
			transition: all 0.3s ease;
		}

		@media (max-width: 768px) {
			.chatbot-container {
				width: 100%;
				height: 70vh;
				bottom: 0;
				right: 0;
				border-radius: 12px 12px 0 0;
			}
		}
	</style>
</head>
<body>
<div class="content">
	<h1>Welcome to Our Support Page</h1>
	<p>Our AI assistant is ready to help you.</p>
</div>

<script>
	(function(){if(!window.chatbase||window.chatbase("getState")!=="initialized"){window.chatbase=(...arguments)=>{if(!window.chatbase.q){window.chatbase.q=[]}window.chatbase.q.push(arguments)};window.chatbase=new Proxy(window.chatbase,{get(target,prop){if(prop==="q"){return target.q}return(...args)=>target(prop,...args)}})}const onLoad=function(){const script=document.createElement("script");script.src="https://www.chatbase.co/embed.min.js";script.id="vUlAMXHZwwJ7mF7KJFN-M";script.domain="www.chatbase.co";document.body.appendChild(script)};if(document.readyState==="complete"){onLoad()}else{window.addEventListener("load",onLoad)}})();

	{{--const userName = @json($name);--}}
	{{--const initialMessage = @json($message);--}}

	const user_id = {!! json_encode($user_id ?? '') !!};
	const user_hash = {!! json_encode($userHash ?? '') !!};
	const userName = {!! json_encode($name ?? '') !!};
	const initialMessage = {!! json_encode($message ?? '') !!};
	window.chatbaseUserConfig = {
		user_id: user_id,
			user_hash: user_hash,
			user_metadata: {
		    "name":userName
	    }
	}

	window.chatbase.setInitialMessages([
		userName ? `Hi ${userName}! 👋` : "Hi there! 👋",
		initialMessage || "How can I assist you today?"
	]);
	
	window.chatbase.open();

</script>
</body>
</html>
