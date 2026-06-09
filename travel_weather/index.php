<?php
include 'db.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Travel Weather Information System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>Travel Weather Information System</h1>

    <a href="history.php" class="history-btn">View Search History</a>

    <form method="GET">
        <input type="text" name="city" placeholder="Enter City Name" required>
        <button type="submit">Search Weather</button>
    </form>

    <?php

    if(isset($_GET['city'])){

        $city = trim($_GET['city']);

        $apiKey = "d2ae681dde9be69d9e250992cc7d7378";

        $url = "https://api.openweathermap.org/data/2.5/weather?q="
              . urlencode($city)
              . "&appid="
              . $apiKey
              . "&units=metric";

        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

        $response = curl_exec($ch);

        if(curl_errno($ch)){
            echo "<div class='error'>";
            echo "cURL Error: " . curl_error($ch);
            echo "</div>";
        }

        curl_close($ch);

        $data = json_decode($response, true);

        if(isset($data['main'])){

            $stmt = $conn->prepare(
                "INSERT INTO searches(city) VALUES(?)"
            );

            $stmt->bind_param("s", $city);
            $stmt->execute();

            $temp = $data['main']['temp'];
            $humidity = $data['main']['humidity'];
            $weather = $data['weather'][0]['description'];
            $wind = $data['wind']['speed'];

            echo "<div class='weather-card'>";

            echo "<h2>" . htmlspecialchars($data['name']) . "</h2>";

            echo "<p><strong>Temperature:</strong> " . $temp . " °C</p>";

            echo "<p><strong>Humidity:</strong> " . $humidity . "%</p>";

            echo "<p><strong>Weather:</strong> " . ucfirst($weather) . "</p>";

            echo "<p><strong>Wind Speed:</strong> " . $wind . " m/s</p>";

            echo "<h3>Travel Recommendation</h3>";

            if($temp > 30){
                echo "<p>☀ Hot weather. Carry water and wear light clothes.</p>";
            }
            elseif($temp > 20){
                echo "<p>🌤 Great weather for sightseeing and travel.</p>";
            }
            else{
                echo "<p>🧥 Cool weather. Take a jacket.</p>";
            }

            echo "</div>";
            ?>

            <div class="map">
                <iframe
                    width="100%"
                    height="400"
                    style="border:0;"
                    loading="lazy"
                    allowfullscreen
                    src="https://www.google.com/maps?q=<?php echo urlencode($city); ?>&output=embed">
                </iframe>
            </div>

            <?php

        } else {

            echo "<div class='error'>";

            if(isset($data['message'])){
                echo "API Error: " . htmlspecialchars($data['message']);
            } else {
                echo "City not found or API unavailable.";
            }

            echo "</div>";
        }
    }

    ?>

</div>

</body>
</html>