<!DOCTYPE html>
<html>
	<head>
		<title>Title</title>
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<style>
			body {
				color: black;
				letter-spacing: 1px;
				background-color: lightgrey;
				margin:0;
			}

			div{
				margin: 10px;
				display: inline-block;
			}
			
			p {
				max-width: 270px;
				word-break: break-all;
				height: auto;
			}

			img,
			video {
				/*image-rendering: auto;
  				image-rendering: crisp-edges;
  				image-rendering: pixelated;*/
				max-width: 100%;
				height: auto;
				max-height: 480px;
			}
		</style>
	</head>
	<body>
		<h1>Title</h1>
		<?php require_once "fileloader.php"; ?>
	</body>
</html>