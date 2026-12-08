<?php
// Login form handler
// receives the email posted from the login form on register.html and shows it

$pageTitle = "Login";
include("header.php");

// the page only works when the form was submitted with POST
if ($_SERVER["REQUEST_METHOD"] != "POST" || !isset($_POST["login_email"])) {
    print("<div class='alert alert-warning'>No data received. Please use the <a href='register.html' class='alert-link'>login form</a>.</div>");
    include("footer.php");
    exit();
}

// htmlspecialchars stops any HTML or script typed by the user from running
$email = htmlspecialchars(trim($_POST["login_email"]));

// the password is NOT shown on this page
$remember = isset($_POST["remember_me"]) ? "Yes" : "No";
?>

<h1 class="display-5 fw-bold">Login received</h1>
<p class="lead mb-4">You tried to log in with the following account:</p>

<div class="card shadow-sm mb-4">
    <div class="card-body p-4">
        <table class="table table-striped table-bordered align-middle caption-top mb-0">
            <caption>Login form data</caption>
            <thead class="table-dark">
                <tr><th>Field</th><th>Value</th></tr>
            </thead>
            <tbody>
                <tr><th scope="row">Email</th><td><?php echo $email; ?></td></tr>
                <tr><th scope="row">Keep me logged in</th><td><?php echo $remember; ?></td></tr>
            </tbody>
        </table>
    </div>
</div>

<a href="dashboard.html" class="btn btn-danger me-2">Go to Dashboard</a>
<a href="register.html" class="btn btn-outline-secondary">Back</a>

<?php include("footer.php"); ?>
