<?php
// Feedback form handler
// receives the feedback posted from questionnaire.html and shows it in an XHTML table

$pageTitle = "Feedback Received";
include("header.php");

// read a text value from the form safely (empty text when the field is missing)
function getValue($fieldName) {
    if (isset($_POST[$fieldName]))
        return htmlspecialchars(trim($_POST[$fieldName]));
    return "";
}

// readable names for the role dropdown codes
$roleNames = array(
    "student" => "SQU Student",
    "faculty" => "SQU Faculty / Staff",
    "visitor" => "External Visitor"
);

// the page only works when the form was submitted with POST
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    print("<div class='alert alert-warning'>No data received. Please fill in the <a href='questionnaire.html' class='alert-link'>Feedback form</a> first.</div>");
    include("footer.php");
    exit();
}

$fullName = getValue("fb_name");
$email = getValue("fb_email");
$phone = getValue("fb_phone");
$role = getValue("fb_role");
$satisfaction = getValue("satisfaction");
$comments = getValue("fb_comments");

$roleText = isset($roleNames[$role]) ? $roleNames[$role] : $role;

// features come as an array because the checkboxes are named features[]
$featuresText = "None selected";
if (isset($_POST["features"]) && is_array($_POST["features"])) {
    $cleanFeatures = array();
    foreach ($_POST["features"] as $feat) {
        $cleanFeatures[] = htmlspecialchars(trim($feat));
    }
    $featuresText = implode(", ", $cleanFeatures);
}
?>

<h1 class="display-5 fw-bold">Thank You for Your Feedback!</h1>
<p class="lead mb-4">Your response helps us improve MacrOman. Here are the details you submitted:</p>

<div class="card shadow-sm mb-4">
    <div class="card-body p-4">
        <table class="table table-striped table-hover table-bordered align-middle caption-top mb-0">
            <caption>Feedback questionnaire data</caption>
            <thead class="table-dark">
                <tr><th>Field</th><th>Value</th></tr>
            </thead>
            <tbody>
                <tr><th scope="row">Full Name</th><td><?php echo $fullName; ?></td></tr>
                <tr><th scope="row">SQU Email</th><td><?php echo $email; ?></td></tr>
                <tr><th scope="row">Omani Phone</th><td><?php echo $phone; ?></td></tr>
                <tr><th scope="row">Role</th><td><?php echo $roleText; ?></td></tr>
                <tr><th scope="row">Satisfaction Rating</th><td><?php echo $satisfaction; ?></td></tr>
                <tr><th scope="row">Favorite Features</th><td><?php echo $featuresText; ?></td></tr>
                <tr><th scope="row">Suggestions / Comments</th><td><?php echo nl2br($comments); ?></td></tr>
            </tbody>
        </table>
    </div>
</div>

<a href="food-database.php" class="btn btn-danger me-2">Browse Food Database</a>
<a href="questionnaire.html" class="btn btn-outline-secondary">Back to Feedback</a>

<?php include("footer.php"); ?>