<?php
// book.php

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Get and sanitize inputs
    $name = htmlspecialchars(trim($_POST["name"]));
    $email = filter_var(trim($_POST["email"]), FILTER_VALIDATE_EMAIL);
    $checkin = $_POST["checkin"];
    $checkout = $_POST["checkout"];
    $guests = $_POST["guests"];

    // Error array
    $errors = [];

    // Validate name
    if (!preg_match("/^[A-Za-z ]+$/", $name)) {
        $errors[] = "Invalid name.";
    }

    // Validate email
    if (!$email) {
        $errors[] = "Invalid email address.";
    }

    // Validate dates
    $today = date("Y-m-d");
    if ($checkin < $today) {
        $errors[] = "Check-in must be today or later.";
    }

    if ($checkout <= $checkin) {
        $errors[] = "Check-out must be after check-in.";
    }

    // Validate guests
    if (empty($guests)) {
        $errors[] = "Please select number of guests.";
    }

    // If errors, show them
    if (!empty($errors)) {
        echo "<h2>Booking Error</h2><ul>";
        foreach ($errors as $error) {
            echo "<li>" . htmlspecialchars($error) . "</li>";
        }
        echo "</ul><a href='index.html'>Go Back</a>";
        exit;
    }

    // If valid, save to text file
    $entry = "Name: $name\nEmail: $email\nCheck-in: $checkin\nCheck-out: $checkout\nGuests: $guests\n---\n";
    file_put_contents("bookings.txt", $entry, FILE_APPEND);

    // Display confirmation
    echo "<h2>Booking Confirmed</h2>";
    echo "<p>Thank you, <strong>" . htmlspecialchars($name) . "</strong>. Your reservation has been received.</p>";
    echo "<a href='index.html'>Return to Homepage</a>";

} else {
    // Reject non-POST requests
    echo "Invalid request.";
}
?>
