<!DOCTYPE html> 
<html lang="it"> 
	<head><meta http-equiv="Content-Type" content="text/html; charset=utf-8">
	<title>Meteo Bike</title>
		<style> 
			body {
				background-color:#f4f4f4;
				color: black;
				padding: 20px;
				margin: 20px;
			}
			p {
				font-size: 2em;
				text-align: center;
				padding: 20px;
				background-color: #fefefe;
				border-radius: 15px;
			}

		</style>
	</head>
<body>
<p>
<?php

$json = file_get_contents('https://api.open-meteo.com/v1/forecast?latitude=43.8405&longitude=13.0167&hourly=precipitation_probability,rain,wind_direction_10m,wind_speed_10m&forecast_days=1');
$data=json_decode($json, true);
$openmeteo=0;
$wttr=0;

$mattino=($data['hourly']['precipitation_probability'][7] + $data['hourly']['precipitation_probability'][8]) / 2;
$pranzo=($data['hourly']['precipitation_probability'][14] + $data['hourly']['precipitation_probability'][15]) / 2;

$mmmattino=($data['hourly']['rain'][7] + $data['hourly']['rain'][8]) / 2;
$mmpranzo=($data['hourly']['rain'][14] + $data['hourly']['rain'][15]) / 2;

$ventomattino=($data['hourly']['wind_direction_10m'][7]) + $data['wind_direction_10m']['8'] /2;
$ventopranzo=($data['hourly']['wind_direction_10m'][14]) + $data['wind_direction_10m']['15'] /2;

$speedmattino=($data['hourly']['wind_speed_10m'][7]) + $data['wind_speed_10m']['8'] /2;
$speedpranzo=($data['hourly']['wind_speed_10m'][14]) + $data['wind_speed_10m']['15'] /2;

echo "Meteo bike<br /><br />\n";
echo "Mattino: 💧"
    . $mattino . "% - "
    . $mmmattino . " mm 💨"
    . $ventomattino . "° - "
    . "<img src=\"vento.png\" alt=\"vento\" style=\"transform:rotate(" . $ventomattino . "deg);\" />"
    . $speedmattino . " m/s<br />\n";
echo "Pranzo:  💧"
    . $pranzo . "% - "
    . $mmpranzo . " mm 💨"
    . $ventopranzo . "° - "
    . "<img src=\"vento.png\" alt=\"vento\" style=\"transform:rotate(" . $ventopranzo . "deg);\" />"
    . $speedpranzo . " m/s<br /><br />\n";

if($mattino < 25 && $pranzo < 25){
	echo "☀️ Vai tranquillo. Oggi non piove. Puoi andare in bici.🚴\n";
}else if($mattino < 50 && $pranzo < 50){
	echo "☁️ Forse dovresti farcela ad andare in bici.🚴\n";
}else if($mattino < 75 && $pranzo < 75){
	echo "🌦 Oggi è piuttosto rischioso. Decidi tu.☂️\n";
}else{
	echo "⛈ Vai in macchina, va la.🚗\n";
}


?>
</p>
</body>
</html>
