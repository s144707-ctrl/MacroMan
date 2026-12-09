<?php

// Contact form handler
// receives the message posted from contact.html and shows it in an XHTML table

$pageTitle = "Message Sent";
include("header.php");

// read a text value from the form safely (empty text when the field is missing)
function getValue($fieldName) {

    if (isset($_POST[$fieldName]))
        return htmlspecialchars(trim($_POST[$fieldName]));
    return "";

}

// readable names for the topic dropdown codes
$topicNames = array(
    "missing_food" => "Suggest a missing food",
    "wrong_macros" => "Report wrong macro values",
    "account"      => "Account or login help",
    "feedback"     => "General feedback"
);

// the page only works when the form was submitted with POST
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    print("<div class='alert alert-warning'>No data received. Please fill in the <a href='contact.html' class='alert-link'>Contact form</a> first.</div>");
    include("footer.php");
    exit();
}

$fullName = getValue("contact_name");
$email = getValue("contact_email");
$phone = getValue("contact_phone");
$topic = getValue("contact_topic");
$message = getValue("contact_message");

$topicText = isset($topicNames[$topic]) ? $topicNames[$topic] : $topic;
?>

<h1 class="display-5 fw-bold">Thank You, <?php echo $fullName; ?>!</h1>
<p class="lead mb-4">Your message was received by Team Prospects. Here is a summary of what you sent:</p>

<div class="card shadow-sm mb-4">
    <div class="card-body p-4">
        <table class="table table-striped table-hover table-bordered align-middle caption-top mb-0">
            <caption>Contact form submission</caption>
            <thead class="table-dark">
                <tr><th>Field</th><th>Value</th></tr>
            </thead>
            <tbody>
                <tr><th scope="row">Full name</th><td><?php echo $fullName; ?></td></tr>
                <tr><th scope="row">Email</th><td><?php echo $email; ?></td></tr>
                <tr><th scope="row">Phone</th><td><?php echo ($phone == "") ? "Not provided" : $phone; ?></td></tr>
                <tr><th scope="row">Topic</th><td><?php echo $topicText; ?></td></tr>
                <tr><th scope="row">Message</th><td><?php echo nl2br($message); ?></td></tr>
            </tbody>
        </table>
    </div>
</div>

<a href="index.html" class="btn btn-danger me-2">Back to Home</a>
<a href="contact.html" class="btn btn-outline-secondary">Send another message</a>

<?php include("footer.php"); ?>