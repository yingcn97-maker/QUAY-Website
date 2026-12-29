<?php

date_default_timezone_set("Asia/Kuala_Lumpur");

// Only accept POST submissions
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit("Invalid request.");
}

// Get customer information
$fields = [
    "name",
    "company",
    "email",
    "phone",
    "service",
    "origin",
    "destination",
    "message"
];

$data = [date("d/m/Y h:i:s A")];

foreach ($fields as $field) {

    $value = $_POST[$field] ?? "";

    if (!is_string($value)) {
        exit("Invalid form information.");
    }

    $value = trim($value);

    if ($value === "") {
        exit("Please complete all required fields.");
    }

    // Prevent Excel formula injection
    if (preg_match('/^[=+\-@\t\r\n]/', $value)) {
        $value = "'" . $value;
    }

    $data[] = $value;
}

// Validate email
if (!filter_var($_POST["email"], FILTER_VALIDATE_EMAIL)) {
    exit("Please enter a valid email address.");
}

// Save outside public website folder
$directory = "C:/xampp/quay-private";

if (!is_dir($directory)) {
    if (!mkdir($directory, 0700, true)) {
        exit("Unable to create storage folder.");
    }
}

$file = $directory . "/enquiries.csv";

// Open CSV file
$handle = fopen($file, "a+");

if (!$handle) {
    exit("Unable to open enquiry file.");
}

// Lock file while writing
if (!flock($handle, LOCK_EX)) {
    fclose($handle);
    exit("Unable to save enquiry.");
}

// Add headings for first submission
if (fstat($handle)["size"] === 0) {

    fwrite($handle, "\xEF\xBB\xBF");

    fputcsv($handle, [
        "Date & Time",
        "Name",
        "Company",
        "Email",
        "Phone",
        "Service Interest",
        "Origin",
        "Destination",
        "Message"
    ]);
}

// Save customer information
$saved = fputcsv($handle, $data);

fflush($handle);

flock($handle, LOCK_UN);
fclose($handle);

if ($saved === false) {
    exit("Unable to save enquiry.");
}

// Success message
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Enquiry Submitted</title>
</head>
<body style="font-family:Arial;text-align:center;padding:80px;">

    <h1 style="color:#1B2852;">
        Thank You!
    </h1>

    <p>Your enquiry has been submitted successfully.</p>

    <p>Our QUAY team will get back to you shortly.</p>

    <a href="contact.html">
        Return to Contact Us
    </a>

</body>
</html>
