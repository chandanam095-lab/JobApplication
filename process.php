
<?php

// Allow only POST requests
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

// Function to safely display submitted data
function clean($value) {
    return htmlspecialchars(trim($value ?? ""), ENT_QUOTES, "UTF-8");
}

// Collect form data
$fullname = trim($_POST["fullname"] ?? "");
$email = trim($_POST["email"] ?? "");
$phone = trim($_POST["phone"] ?? "");
$dob = trim($_POST["dob"] ?? "");
$gender = trim($_POST["gender"] ?? "");
$city = trim($_POST["city"] ?? "");
$address = trim($_POST["address"] ?? "");

$qualification = trim($_POST["qualification"] ?? "");
$specialization = trim($_POST["specialization"] ?? "");
$college = trim($_POST["college"] ?? "");
$graduation = trim($_POST["graduation"] ?? "");

$position = trim($_POST["position"] ?? "");
$experience = trim($_POST["experience"] ?? "");
$expected_salary = trim($_POST["expected_salary"] ?? "");
$joining = trim($_POST["joining"] ?? "");
$skills = trim($_POST["skills"] ?? "");

// Validate required fields
$requiredFields = [
    $fullname, $email, $phone, $dob, $gender,
    $city, $address, $qualification, $specialization,
    $college, $graduation, $position, $experience,
    $joining, $skills
];

foreach ($requiredFields as $field) {
    if ($field === "") {
        die("Error: Please fill in all required fields. <a href='index.php'>Go back</a>");
    }
}

// Validate email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Error: Invalid email address. <a href='index.php'>Go back</a>");
}

// Validate phone
if (!preg_match("/^[0-9]{10}$/", $phone)) {
    die("Error: Phone number must contain exactly 10 digits. <a href='index.php'>Go back</a>");
}

// Validate date of birth
$birthDate = DateTime::createFromFormat("Y-m-d", $dob);

if (!$birthDate || $birthDate->format("Y-m-d") !== $dob ||
    $birthDate >= new DateTime("today")) {
    die("Error: Please enter a valid date of birth. <a href='index.php'>Go back</a>");
}

// Validate graduation year
if (!filter_var($graduation, FILTER_VALIDATE_INT) ||
    $graduation < 1950 || $graduation > 2100) {
    die("Error: Invalid graduation year. <a href='index.php'>Go back</a>");
}

// Validate expected salary if provided
if ($expected_salary !== "" &&
    (!is_numeric($expected_salary) || $expected_salary < 0)) {
    die("Error: Invalid expected salary. <a href='index.php'>Go back</a>");
}

// Validate declaration
if (($_POST["declaration"] ?? "") !== "Accepted") {
    die("Error: Please accept the declaration. <a href='index.php'>Go back</a>");
}

// Check resume upload
if (!isset($_FILES["resume"]) ||
    $_FILES["resume"]["error"] !== UPLOAD_ERR_OK) {
    die("Error: Please upload your resume. <a href='index.php'>Go back</a>");
}

$resume = $_FILES["resume"];

$allowedExtensions = ["pdf", "doc", "docx"];
$extension = strtolower(pathinfo($resume["name"], PATHINFO_EXTENSION));

// Check file extension
if (!in_array($extension, $allowedExtensions, true)) {
    die("Error: Only PDF, DOC and DOCX files are allowed. <a href='index.php'>Go back</a>");
}

// Check file size (2 MB)
if ($resume["size"] > 2 * 1024 * 1024) {
    die("Error: Resume must be smaller than 2 MB. <a href='index.php'>Go back</a>");
}

// Check file MIME type
$finfo = new finfo(FILEINFO_MIME_TYPE);
$mimeType = $finfo->file($resume["tmp_name"]);

$allowedMimeTypes = [
    "pdf" => ["application/pdf"],
    "doc" => ["application/msword", "application/x-ole-storage"],
    "docx" => [
        "application/vnd.openxmlformats-officedocument.wordprocessingml.document",
        "application/zip"
    ]
];

if (!in_array($mimeType, $allowedMimeTypes[$extension], true)) {
    die("Error: The uploaded file type is not valid. <a href='index.php'>Go back</a>");
}

// Create uploads directory if it does not exist
$uploadDirectory = __DIR__ . "/uploads/";

if (!is_dir($uploadDirectory)) {
    mkdir($uploadDirectory, 0755, true);
}

// Generate a safe unique filename
$newFileName = bin2hex(random_bytes(16)) . "." . $extension;

$uploadPath = $uploadDirectory . $newFileName;

// Move uploaded resume
if (!move_uploaded_file($resume["tmp_name"], $uploadPath)) {
    die("Error: Resume upload failed. Please try again. <a href='index.php'>Go back</a>");
}

// Prepare resume link
$resumeLink = "uploads/" . $newFileName;

// Format salary
$salaryDisplay = $expected_salary === ""
    ? "Not specified"
    : "₹" . number_format((float)$expected_salary);

// Display submitted application
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Application Submitted | CareerConnect</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header class="header">
        <div class="header-content">
            <h2>CareerConnect</h2>
            <span>Application Result</span>
        </div>
    </header>

    <main class="result-container">

        <section class="success-card">

            <div class="success-icon">✓</div>

            <h1>Application Submitted Successfully!</h1>

            <p>
                Thank you, <?php echo clean($fullname); ?>.
                Your job application has been received.
            </p>

        </section>

        <section class="result-card">

            <h2>Application Details</h2>

            <h3>01. Personal Information</h3>

            <div class="details-grid">

                <p><strong>Full Name</strong><br>
                    <?php echo clean($fullname); ?></p>

                <p><strong>Email Address</strong><br>
                    <?php echo clean($email); ?></p>

                <p><strong>Phone Number</strong><br>
                    <?php echo clean($phone); ?></p>

                <p><strong>Date of Birth</strong><br>
                    <?php echo clean($dob); ?></p>

                <p><strong>Gender</strong><br>
                    <?php echo clean($gender); ?></p>

                <p><strong>City</strong><br>
                    <?php echo clean($city); ?></p>

            </div>

            <p><strong>Full Address</strong><br>
                <?php echo nl2br(clean($address)); ?></p>

            <h3>02. Educational Details</h3>

            <div class="details-grid">

                <p><strong>Qualification</strong><br>
                    <?php echo clean($qualification); ?></p>

                <p><strong>Specialization</strong><br>
                    <?php echo clean($specialization); ?></p>

                <p><strong>College / University</strong><br>
                    <?php echo clean($college); ?></p>

                <p><strong>Graduation Year</strong><br>
                    <?php echo clean($graduation); ?></p>

            </div>

            <h3>03. Job Preferences</h3>

            <div class="details-grid">

                <p><strong>Position Applied For</strong><br>
                    <?php echo clean($position); ?></p>

                <p><strong>Work Experience</strong><br>
                    <?php echo clean($experience); ?></p>

                <p><strong>Expected Salary</strong><br>
                    <?php echo clean($salaryDisplay); ?></p>

                <p><strong>Availability</strong><br>
                    <?php echo clean($joining); ?></p>

            </div>

            <p><strong>Technical Skills</strong><br>
                <?php echo nl2br(clean($skills)); ?></p>

            <h3>04. Resume</h3>

            <p>
                <strong>Uploaded File:</strong>
                <?php echo clean($resume["name"]); ?>
            </p>

            <a class="download-btn"
               href="<?php echo clean($resumeLink); ?>"
               target="_blank"
               rel="noopener">
                View Uploaded Resume
            </a>

        </section>

        <div class="result-actions">

            <button onclick="window.print()" class="submit-btn">
                Print Application
            </button>

            <a href="index.php" class="back-btn">
                Back to Home
            </a>

        </div>

    </main>

    <footer class="footer">
        © 2026 CareerConnect | Job Application Portal
    </footer>

</body>
</html>
