<?php
// Include database configuration
include 'db_config.php';

// Fetch popular tour packages
$query = "SELECT id, name, image_url FROM tour_packages WHERE popular = 1";
$result = $conn->query($query);

// Check if any rows were returned
if ($result->num_rows > 0):
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Popular Destinations</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
  <style>
    /* Carousel Container */
    .carousel-container {
      width: 80%;
      margin: 40px auto;
      border-radius: 15px;
      overflow: hidden;
      box-shadow: 0px 8px 16px rgba(0, 0, 0, 0.2);
    }

    /* Carousel Images */
    .carousel-item img {
      width: 100%;
      height: 400px;
      object-fit: cover;
      border-radius: 15px;
    }

    /* Overlay Text */
    .carousel-caption {
      background: rgba(0, 0, 0, 0.5);
      padding: 10px 15px;
      border-radius: 8px;
    }

    /* Carousel Controls */
    .carousel-control-prev, .carousel-control-next {
      filter: invert(100%);
    }

    /* Responsive Design */
    @media (max-width: 768px) {
      .carousel-container {
        width: 95%;
      }
      .carousel-item img {
        height: 300px;
      }
    }
  </style>
</head>
<body>

<div class="carousel-container">
  <div id="popularDestinationsCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="3000">
    <div class="carousel-inner">
      <?php
      $active = "active";
      while ($row = $result->fetch_assoc()):
        $id = isset($row['id']) ? $row['id'] : 0;
        $name = isset($row['name']) ? htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8') : "Unknown Package";
        $image_url = isset($row['image_url']) ? $row['image_url'] : "default.jpg";
      ?>
      <div class="carousel-item <?= $active ?>">
        <a href="package_details.php?id=<?= $id ?>" style="text-decoration: none; color: inherit;">
          <img src="<?= $image_url ?>" class="d-block w-100" alt="<?= $name ?>">
          <div class="carousel-caption">
            <h5><?= $name ?></h5>
          </div>
        </a>
      </div>
      <?php
        $active = ""; // Only first image should be active
      endwhile;
      ?>
    </div>
    <!-- Carousel Controls -->
    <button class="carousel-control-prev" type="button" data-bs-target="#popularDestinationsCarousel" data-bs-slide="prev">
      <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#popularDestinationsCarousel" data-bs-slide="next">
      <span class="carousel-control-next-icon"></span>
    </button>
  </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
<script>
  document.addEventListener('DOMContentLoaded', function() {
      var myCarousel = document.querySelector('#popularDestinationsCarousel');
      if (myCarousel) {
          new bootstrap.Carousel(myCarousel, {
              interval: 3000,
              ride: 'carousel'
          });
      }
  });
</script>
</body>
</html>
<?php
else:
  echo "<p style='text-align: center; font-size: 18px; color: gray;'>No popular destinations available.</p>";
endif;
$conn->close();
?>
