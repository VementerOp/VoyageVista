<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flight Search</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            padding: 20px;
            background-color: #f4f4f4;
        }
        .container {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px 0px rgba(0,0,0,0.1);
        }
        input, button {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
        }
        button {
            background-color: #007bff;
            color: white;
            border: none;
            cursor: pointer;
        }
        button:hover {
            background-color: #0056b3;
        }
        .result {
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Search Flights</h2>
        <form method="POST">
            <input type="text" name="dep_iata" placeholder="Departure IATA Code" required>
            <input type="text" name="arr_iata" placeholder="Arrival IATA Code" required>
            <input type="date" name="flight_date" required>
            <button type="submit" name="search">Search</button>
        </form>
        <div class="result">
            <?php
            function fetchFlights($url) {
                $ch = curl_init();
                curl_setopt($ch, CURLOPT_URL, $url);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
                
                $response = curl_exec($ch);
                
                if (curl_errno($ch)) {
                    echo "<p>Error: " . curl_error($ch) . "</p>";
                }
                
                curl_close($ch);
                return $response;
            }

            if(isset($_POST['search'])) {
                $api_key = "67cc36b76a4484b47350f06f";
                $dep_iata = htmlspecialchars($_POST['dep_iata']);
                $arr_iata = htmlspecialchars($_POST['arr_iata']);
                $flight_date = htmlspecialchars($_POST['flight_date']);
                
                $url = "https://api.flightapi.io/onewaytrip/$api_key/$dep_iata/$arr_iata/$flight_date/1/0/0/First/INR";
                $response = fetchFlights($url);
                $data = json_decode($response, true);
                
                if(isset($data['itineraries']) && !empty($data['itineraries'])) {
                    echo "<h3>Flight Results:</h3>";
                    foreach ($data['itineraries'] as $itinerary) {
                        $leg_id = $itinerary['leg_ids'][0] ?? '';
                        $leg = null;
                        foreach ($data['legs'] as $l) {
                            if ($l['id'] == $leg_id) {
                                $leg = $l;
                                break;
                            }
                        }
                        if ($leg) {
                            echo "<p><strong>Departure:</strong> " . ($leg['departure'] ?? 'N/A') . "</p>";
                            echo "<p><strong>Arrival:</strong> " . ($leg['arrival'] ?? 'N/A') . "</p>";
                            echo "<p><strong>Duration:</strong> " . ($leg['duration'] ?? 'N/A') . " minutes</p>";
                            
                            $price = $itinerary['pricing_options'][0]['price']['amount'] ?? 'N/A';
                            echo "<p><strong>Price:</strong> INR $price</p>";
                            echo "<hr>";
                        }
                    }
                } else {
                    echo "<p>No flights found or API access restricted.</p>";
                }
            }
            ?>
        </div>
    </div>
</body>
</html>
