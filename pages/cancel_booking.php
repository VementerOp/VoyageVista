<?php
include 'db_config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['booking_reference']) && isset($_POST['table_name'])) {
        $booking_reference = $conn->real_escape_string($_POST['booking_reference']);
        $table_name = $conn->real_escape_string($_POST['table_name']);

        // Validate allowed table names
        $allowed_tables = ['flight_bookings', 'train_bookings', 'hotel_bookings', 'guide_bookings', 'tour_bookings', 'fli_book_demo'];
        if (!in_array($table_name, $allowed_tables)) {
            die("Invalid table name");
        }

        // Check if booking reference exists in the correct table
        $checkBooking = "SELECT * FROM $table_name WHERE booking_reference = '$booking_reference'";
        $result = $conn->query($checkBooking);

        if ($result->num_rows == 0) {
            die("Error: Booking reference not found in $table_name.");
        }

        // Start transaction
        $conn->begin_transaction();

        try {
            // If deleting from train_bookings, delete related train_passengers first
            if ($table_name == 'train_bookings') {
                $deletePassengers = "DELETE FROM train_passengers WHERE booking_id = '$booking_reference'";
                $conn->query($deletePassengers);
            }

            // Now delete the main booking record
            $deleteBooking = "DELETE FROM $table_name WHERE booking_reference = '$booking_reference'";
            $conn->query($deleteBooking);

            // Commit transaction
            $conn->commit();

            echo "success";
        } catch (Exception $e) {
            // Rollback transaction if there's an error
            $conn->rollback();
            echo "Error: " . $e->getMessage();
        }
    } else {
        echo "Missing parameters";
    }
} else {
    echo "Invalid request";
}
?>
