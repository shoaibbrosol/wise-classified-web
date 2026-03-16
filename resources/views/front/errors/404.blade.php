<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<title>404 Not Found</title>
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<style>
		body {
			margin: 0;
			background: #f4f6f9;
			font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
			color: #333;
		}
		.container {
			height: 100vh;
			display: flex;
			align-items: center;
			justify-content: center;
			flex-direction: column;
			text-align: center;
		}
		h1 {
			font-size: 8rem;
			color: #ff6b6b;
			margin: 0;
		}
		h2 {
			font-size: 2rem;
			margin-bottom: 20px;
		}
		p {
			margin: 10px 0;
			font-size: 1rem;
			color: #777;
		}
		a {
			text-decoration: none;
			color: #3490dc;
			font-weight: bold;
			margin-top: 20px;
			display: inline-block;
		}
		a:hover {
			text-decoration: underline;
		}
	</style>
</head>
<body>
<div class="container">
	<h1>404</h1>
	<h2>Page Not Found</h2>
	<p>Sorry, the page you are looking for could not be found.</p>
	<a href="{{ url('/') }}">← Go back to Home</a>
</div>
</body>
</html>
