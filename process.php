
<?php

// Accept only form submissions
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

// Function to safely display submitted information
function clean($value) {
    return htmlspecialchars(trim($value), ENT_QUOTES, "UTF-8");
}

// Collect form details
$fullname = trim($_POST["fullname"] ?? "");
$dob = trim($_POST["dob"] ?? "");
$email = trim($_POST["email"] ?? "");
$phone = trim($_POST["phone"] ?? "");
$gender = trim($_POST["gender"] ?? "");
$city = trim($_POST["city"] ?? "");
$address = trim($_POST["address"] ?? "");
$qualification = trim($_POST["qualification"] ?? "");
$percentage = trim($_POST["percentage"] ?? "");
$institution = trim($_POST["institution"] ?? "");
$course = trim($_POST["course"] ?? "");
$mode = trim($_POST["mode"] ?? "");
$terms = $_POST["terms"] ?? "";

// Validate required fields
$errors = [];

$required = [
    "Full Name" => $fullname,
    "Date of Birth" => $dob,
    "Email" => $email,
    "Phone" => $phone,
    "Gender" => $gender,
    "City" => $city,
    "Address" => $address,
    "Qualification" => $qualification,
    "Percentage" => $percentage,
    "Institution" => $institution,
    "Course" => $course,
    "Study Mode" => $mode
];

foreach ($required as $field => $value) {
    if ($value === "") {
        $errors[] = $field . " is required.";
    }
}

// Additional validation
if ($fullname !== "" &&
    !preg_match("/^[a-zA-Z ]{2,60}$/", $fullname)) {
    $errors[] = "Enter a valid full name.";
}

if ($email !== "" && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Enter a valid email address.";
}

if ($phone !== "" && !preg_match("/^[6-9][0-9]{9}$/", $phone)) {
    $errors[] = "Enter a valid 10-digit Indian mobile number.";
}

if ($dob !== "") {
    $date = DateTime::createFromFormat("Y-m-d", $dob);

    if (!$date || $date->format("Y-m-d") !== $dob ||
        $dob > date("Y-m-d")) {
        $errors[] = "Enter a valid date of birth.";
    }
}

if ($percentage !== "" &&
    (!is_numeric($percentage) ||
     $percentage < 0 || $percentage > 100)) {
    $errors[] = "Percentage or CGPA must be between 0 and 100.";
}

if (strlen($address) > 250) {
    $errors[] = "Address is too long.";
}

if ($terms !== "Accepted") {
    $errors[] = "Please accept the declaration.";
}

// Display errors if any
if (!empty($errors)) {
    http_response_code(400);
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Application Error</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <main class="form-section">
            <div class="form-card">
                <h2 style="color:#c43d55;">Please correct these errors</h2>
                <?php foreach ($errors as $error): ?>
                    <p><?php echo clean($error); ?></p>
                <?php endforeach; ?>
                <br>
                <a href="index.php" class="hero-btn">Go Back</a>
            </div>
        </main>
    </body>
    </html>
    <?php
    exit;
}

// Format and display submitted details
$details = [
    "Full Name" => $fullname,
    "Date of Birth" => $dob,
    "Email Address" => $email,
    "Phone Number" => $phone,
    "Gender" => $gender,
    "City" => $city,
    "Residential Address" => $address,
    "Last Qualification" => $qualification,
    "Percentage / CGPA" => $percentage,
    "Previous Institution" => $institution,
    "Selected Course" => $course,
    "Study Mode" => $mode
];

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Application Submitted | ApplyNow</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<header class="navbar">
    <div class="logo">Apply<span>Now.</span></div>
    <nav>
        <a href="index.php">Home</a>
        <a href="index.php#application">New Application</a>
    </nav>
</header>

<main class="form-section">

    <div class="section-heading">
        <span class="tag">APPLICATION STATUS</span>
        <h2>Application Submitted!</h2>
        <p>Your information has been successfully received.</p>
    </div>

    <div class="form-card result-card">

        <div style="text-align:center; padding:15px;">
            <div style="font-size:55px;">✅</div>
            <h2 style="color:#7651bd;">Congratulations!</h2>
            <p style="color:#77718b;">
                Thank you for completing your online registration.
            </p>
        </div>

        <h3 style="margin:20px 0; color:#392d60;">
            Submitted Application Details
        </h3>

        <div class="result-table">

            <?php foreach ($details as $label => $value): ?>

                <div class="result-row">
                    <div class="result-label">
                        <?php echo clean($label); ?>
                    </div>

                    <div class="result-value">
                        <?php echo clean($value); ?>
                    </div>
                </div>

            <?php endforeach; ?>

        </div>

        <div style="margin-top:25px; text-align:center;">
            <a href="index.php" class="hero-btn">
                ← Back to Home
            </a>
        </div>

    </div>

</main>

<footer>
    <div class="logo">Apply<span>Now.</span></div>
    <p>© 2026 ApplyNow. Student Registration Portal.</p>
    <p>Application submission confirmation.</p>
</footer>

</body>
</html>
