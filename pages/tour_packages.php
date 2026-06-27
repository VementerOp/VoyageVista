<?php
include 'db_config.php';
include 'navbar_travel.php';
// Check if filters are set in the query string
$destination = isset($_GET['destination']) ? $_GET['destination'] : '';
$source = isset($_GET['source']) ? $_GET['source'] : '';
$budget = isset($_GET['budget']) ? $_GET['budget'] : '';
$duration = isset($_GET['duration']) ? $_GET['duration'] : '';

// Start building the SQL query
$query = "SELECT * FROM tour_packages WHERE 1=1";

// Add condition to filter by destination
if ($destination) {
    $destination = $conn->real_escape_string($destination);
    $query .= " AND destination LIKE '%$destination%'";
}

// Add condition to filter by source
if ($source) {
    $source = $conn->real_escape_string($source);
    $query .= " AND source LIKE '%$source%'";
}

// Add condition to filter by budget
if ($budget) {
    $budget = (int)$budget;
    $query .= " AND price <= $budget";
}

// Add condition to filter by duration
if ($duration) {
    $duration = $conn->real_escape_string($duration);
    if ($duration === '1-3') {
        $query .= " AND CAST(SUBSTRING_INDEX(duration, ' ', 1) AS UNSIGNED) BETWEEN 1 AND 3";
    } elseif ($duration === '4-7') {
        $query .= " AND CAST(SUBSTRING_INDEX(duration, ' ', 1) AS UNSIGNED) BETWEEN 4 AND 7";
    } elseif ($duration === '8+') {
        $query .= " AND CAST(SUBSTRING_INDEX(duration, ' ', 1) AS UNSIGNED) >= 8";
    }
}

// Execute the query
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tour Packages | VoyageVista</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        /* General Reset */
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            background: url("bk1.jpg") no-repeat center center fixed;
            background-size: cover;
        }

        /* Filters Section */
        .filters {
            background: rgba(255, 255, 255, 0.7);
            padding: 20px;
            border-top: 2px solid #333;
            backdrop-filter: blur(10px);
        }

        .filters form {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .filters .filter-group {
            flex: 1;
            min-width: 200px;
        }

        .filters label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .filters input, .filters select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            background-color: rgba(255, 255, 255, 0.8);
        }

        .filters select {
            background-color: rgba(255, 255, 255, 0.8);
        }

        .filters input:focus, .filters select:focus {
            border-color: #0056b3;
            outline: none;
        }

        .filters .btn {
            background: #333;
            color: #fff;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            transition: background 0.3s;
        }

        .filters .btn:hover {
            background: #575757;
        }

        /* Packages Section */
        .packages {
            padding: 20px;
            text-align: center;
        }

        .packages h2 {
            font-size: 2em;
            margin-bottom: 20px;
        }

        .package-list {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
        }

        .package-card {
            border: 1px solid #ccc;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            text-align: left;
            background: #fff;
        }

        .package-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .package-card h3 {
            margin: 10px;
            font-size: 1.5em;
            color: #333;
        }

        .package-card p {
            margin: 10px;
            font-size: 1em;
            color: #555;
        }

        .package-card .btn {
            display: block;
            background: #333;
            color: #fff;
            text-align: center;
            text-decoration: none;
            padding: 10px;
            margin: 10px;
            border-radius: 5px;
            transition: background 0.3s;
        }

        .package-card .btn:hover {
            background: #575757;
        }

        /* Footer */
        footer {
            background: #333;
            color: #fff;
            text-align: center;
            padding: 10px 20px;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <!-- Filters Section -->
    <section class="filters">
        <form action="tour_packages.php" method="GET">
            <div class="filter-group">
                <label for="source">Source:</label>
                <input type="text" id="source" name="source" placeholder="Enter source city" value="<?= htmlspecialchars($source) ?>">
            </div>

            <div class="filter-group">
                <label for="destination">Destination:</label>
                <input type="text" id="destination" name="destination" placeholder="Enter destination city" value="<?= htmlspecialchars($destination) ?>">
            </div>

            <div class="filter-group">
                <label for="duration">Duration:</label>
                <select id="duration" name="duration">
                    <option value="">Any</option>
                    <option value="1-3" <?= $duration === '1-3' ? 'selected' : '' ?>>1-3 Days</option>
                    <option value="4-7" <?= $duration === '4-7' ? 'selected' : '' ?>>4-7 Days</option>
                    <option value="8+" <?= $duration === '8+' ? 'selected' : '' ?>>8+ Days</option>
                </select>
            </div>

            <div class="filter-group">
                <label for="budget">Budget:</label>
                <input type="number" id="budget" name="budget" placeholder="Max budget" value="<?= htmlspecialchars($budget) ?>">
            </div>

            <button type="submit" class="btn">Search</button>
        </form>
    </section>

    <!-- Tour Packages Section -->
    <section class="packages">
        <h2>Available Tour Packages</h2>
        <div class="package-list">
            <?php
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<div class='package-card'>
                            <img src='" . $row['image_url'] . "' alt='" . $row['name'] . "'>
                            <h3>" . $row['name'] . "</h3>
                            <p>Destination: " . $row['destination'] . "</p>
                            <p>Duration: " . $row['duration'] . "</p>
                            <p>Price: Rs." . $row['price'] . "</p>
                            <a href='package_details.php?id=" . $row['id'] . "' class='btn'>View Details</a>
                        </div>";
                    }
                } else {
                    echo "<p>No packages found. Try adjusting your search filters.</p>";
                }
            ?>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <p>&copy; 2025 VoyageVista. All Rights Reserved.</p>
    </footer>
</body>
</html>
