<?php
// Register form handler
// receives the data posted from register.html and shows it in an XHTML table

$pageTitle = "Registration Details";
include("header.php");

// read a text value from the form safely (empty text when the field is missing)
// htmlspecialchars stops any HTML or script typed by the user from running
function getValue($fieldName) {
    if (isset($_POST[$fieldName]))
        return htmlspecialchars(trim($_POST[$fieldName]));
    return "";
}

// turns the interest codes into readable words
function interestName($code) {
    if ($code == "weight_loss")
        return "Losing weight";
    else if ($code == "muscle_gain")
        return "Building muscle";
    else if ($code == "healthy_eating")
        return "Eating healthier";
    return htmlspecialchars($code);
}

// the page only works when the form was submitted with POST
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    print("<div class='alert alert-warning'>No data received. Please fill in the <a href='register.html' class='alert-link'>registration form</a> first.</div>");
    include("footer.php");
    exit();
}

$fullName = getValue("full_name");
$email = getValue("email");
$birthDate = getValue("birth_date");
$gender = ucfirst(getValue("gender"));

// the password is never shown: print one * for every character
$password = isset($_POST["password"]) ? $_POST["password"] : "";
$maskedPassword = str_repeat("*", strlen($password));

// interests come as an array because the checkboxes are named interest[]
$interests = "None selected";
if (isset($_POST["interest"]) && is_array($_POST["interest"])) {
    $names = array();
    foreach ($_POST["interest"] as $code)
        $names[] = interestName($code);
    $interests = implode(", ", $names);
}

// age in years worked out from the date of birth
$age = "";
if ($birthDate != "") {
    $birth = new DateTime($birthDate);
    $today = new DateTime("today");
    $age = $birth->diff($today)->y;
}

$terms = (getValue("accept_terms") == "yes") ? "Accepted" : "Not accepted";
?>

<h1 class="display-5 fw-bold">Welcome, <?php echo $fullName; ?>!</h1>
<p class="lead mb-4">Your account was created. These are the details you sent:</p>

<div class="card shadow-sm mb-4">
    <div class="card-body p-4">
        <table class="table table-striped table-hover table-bordered align-middle caption-top mb-0">
            <caption>Registration form data</caption>
            <thead class="table-dark">
                <tr><th>Field</th><th>Value</th></tr>
            </thead>
            <tbody>
                <tr><th scope="row">Full name</th><td><?php echo $fullName; ?></td></tr>
                <tr><th scope="row">Email</th><td><?php echo $email; ?></td></tr>
                <tr><th scope="row">Password</th><td><?php echo $maskedPassword; ?> <span class="text-muted small">(hidden for security)</span></td></tr>
                <tr><th scope="row">Date of birth</th><td><?php echo $birthDate; ?></td></tr>
                <tr><th scope="row">Age</th><td><?php echo $age; ?> years</td></tr>
                <tr><th scope="row">Gender</th><td><?php echo $gender; ?></td></tr>
                <tr><th scope="row">Interests</th><td><?php echo $interests; ?></td></tr>
                <tr><th scope="row">Terms of use</th><td><?php echo $terms; ?></td></tr>
            </tbody>
        </table>
    </div>
</div>

<a href="goals.html" class="btn btn-danger me-2">Set your goals</a>
<a href="register.html" class="btn btn-outline-secondary">Back to Login / Register</a>

<?php include("footer.php"); ?>
