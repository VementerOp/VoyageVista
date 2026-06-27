<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Train API Test</title>
    <style>
        body { font-family: Arial, sans-serif; text-align: center; margin: 20px; }
        input { padding: 10px; margin: 10px; }
        button { padding: 10px; cursor: pointer; }
        table { margin: 20px auto; border-collapse: collapse; width: 80%; }
        th, td { border: 1px solid black; padding: 10px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h2>Train Lookup</h2>
    
    <h3>Get Train Schedule</h3>
    <form method="POST">
        <input type="text" name="trainNumber" placeholder="Enter Train Number" required>
        <button type="submit" name="getSchedule">Get Schedule</button>
    </form>
    
    <h3>Get Coach Position</h3>
    <form method="POST">
        <input type="text" name="trainNumber" placeholder="Enter Train Number" required>
        <button type="submit" name="getCoach">Get Coach Position</button>
    </form>
    
    <?php
    $apiKey = "f59d952f274cb1e0a93f1ede0fb0e7d9";
    
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['getSchedule'])) {
        $trainNumber = $_POST['trainNumber'];
        
        // Fetch Train Schedule
        $scheduleUrl = "http://indianrailapi.com/api/v2/TrainSchedule/apikey/$apiKey/TrainNumber/$trainNumber/";
        $scheduleResponse = file_get_contents($scheduleUrl);
        $scheduleData = json_decode($scheduleResponse, true);
        
        if ($scheduleData['ResponseCode'] === "200") {
            echo "<h3>Train Schedule</h3><table>
                <tr>
                    <th>Serial No</th>
                    <th>Station Code</th>
                    <th>Station Name</th>
                    <th>Arrival Time</th>
                    <th>Departure Time</th>
                    <th>Distance (km)</th>
                </tr>";
            foreach ($scheduleData['Route'] as $station) {
                echo "<tr>
                    <td>{$station['SerialNo']}</td>
                    <td>{$station['StationCode']}</td>
                    <td>{$station['StationName']}</td>
                    <td>{$station['ArrivalTime']}</td>
                    <td>{$station['DepartureTime']}</td>
                    <td>{$station['Distance']}</td>
                </tr>";
            }
            echo "</table>";
        } else {
            echo "<p>Error fetching train schedule data</p>";
        }
    }
    
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['getCoach'])) {
        $trainNumber = $_POST['trainNumber'];
        
        // Fetch Coach Position
        $coachUrl = "http://indianrailapi.com/api/v2/CoachPosition/apikey/$apiKey/TrainNumber/$trainNumber/";
        $coachResponse = file_get_contents($coachUrl);
        $coachData = json_decode($coachResponse, true);
        
        if ($coachData['ResponseCode'] === "200") {
            echo "<h3>Coach Position</h3><table>
                <tr>
                    <th>Serial No</th>
                    <th>Code</th>
                    <th>Name</th>
                    <th>Number</th>
                </tr>";
            foreach ($coachData['Coaches'] as $coach) {
                echo "<tr>
                    <td>{$coach['SerialNo']}</td>
                    <td>{$coach['Code']}</td>
                    <td>{$coach['Name']}</td>
                    <td>{$coach['Number']}</td>
                </tr>";
            }
            echo "</table>";
        } else {
            echo "<p>Error fetching coach position data</p>";
        }
    }
    ?>
</body>
</html>
