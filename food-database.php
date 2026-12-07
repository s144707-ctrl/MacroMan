<?php

include("db.php");

// class that represents one record of the foods table
class Food {
    private $id;
    private $name;
    private $category;
    private $portion;
    private $calories;
    private $protein;
    private $carbs;
    private $fat;

    function __construct($id, $name, $category, $portion, $calories, $protein, $carbs, $fat) {
        $this->id = $id;
        $this->name = $name;
        $this->category = $category;
        $this->portion = $portion;
        $this->calories = $calories;
        $this->protein = $protein;
        $this->carbs = $carbs;
        $this->fat = $fat;
    }

    // get methods
    function get_id() { return $this->id; }
    function get_name() { return $this->name; }
    function get_category() { return $this->category; }
    function get_portion() { return $this->portion; }
    function get_calories() { return $this->calories; }
    function get_protein() { return $this->protein; }
    function get_carbs() { return $this->carbs; }
    function get_fat() { return $this->fat; }

    // set methods
    function set_name($name) { $this->name = $name; }
    function set_category($category) { $this->category = $category; }
    function set_portion($portion) { $this->portion = $portion; }
    function set_calories($calories) { $this->calories = $calories; }
    function set_protein($protein) { $this->protein = $protein; }
    function set_carbs($carbs) { $this->carbs = $carbs; }
    function set_fat($fat) { $this->fat = $fat; }

    // other method: true when the food has 30g of protein or more
    function isHighProtein() {
        return $this->protein >= 30;
    }
}

// function that loops over the array of objects and prints the whole XHTML table
function displayFoods($foods) {
    print("<table class='table table-striped table-hover table-bordered align-middle caption-top'>");
    print("<caption>Macro details per standard portion (approximate values)</caption>");
    print("<thead class='table-dark'>");
    print("<tr><th rowspan='2' class='align-middle'>Dish Name</th>");
    print("<th rowspan='2' class='align-middle'>Category</th>");
    print("<th rowspan='2' class='align-middle'>Portion Size</th>");
    print("<th colspan='4' class='text-center'>Nutrition per Portion</th>");
    print("<th rowspan='2' class='align-middle'>Action</th></tr>");
    print("<tr><th class='text-end'>Calories (kcal)</th><th class='text-end'>Protein (g)</th>");
    print("<th class='text-end'>Carbs (g)</th><th class='text-end'>Fat (g)</th></tr>");
    print("</thead>");
    print("<tbody>");

    if (count($foods) == 0) {
        print("<tr><td colspan='8' class='text-center text-muted py-3'>No foods match your search.</td></tr>");
    }

    foreach ($foods as $f) {
        print("<tr>");
        print("<td>" . htmlspecialchars($f->get_name()));

        // high protein foods get a green badge
        if ($f->isHighProtein())
            print(" <span class='badge text-bg-success ms-1'>High protein</span>");

        print("</td>");
        print("<td>" . htmlspecialchars($f->get_category()) . "</td>");
        print("<td>" . htmlspecialchars($f->get_portion()) . "</td>");
        print("<td class='text-end'>" . number_format($f->get_calories()) . "</td>");
        print("<td class='text-end'>" . $f->get_protein() . "</td>");
        print("<td class='text-end'>" . $f->get_carbs() . "</td>");
        print("<td class='text-end'>" . $f->get_fat() . "</td>");

        // delete button: sends the food id to delete_food.php
        print("<td><form method='post' action='delete_food.php' onsubmit=\"return confirm('Delete this food?');\">");
        print("<input type='hidden' name='food_id' value='" . $f->get_id() . "'>");
        print("<button type='submit' class='btn btn-sm btn-outline-danger'>Delete</button>");
        print("</form></td>");
        print("</tr>");
    }

    print("</tbody>");
    print("</table>");
}

// values from the search form (empty when the page is first opened)
$searchName = "";
$searchCategory = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $searchName = trim($_POST["name"]);
    $searchCategory = $_POST["category"];
}

// build the search query
$safeName = mysqli_real_escape_string($conn, $searchName);
$safeCategory = mysqli_real_escape_string($conn, $searchCategory);

$sql = "SELECT * FROM foods WHERE name LIKE '%$safeName%'";

if ($searchCategory != "")
    $sql .= " AND category = '$safeCategory'";

// fill the array of objects from the result
$foods = array();
$result = mysqli_query($conn, $sql);

while ($row = mysqli_fetch_assoc($result)) {
    $foods[] = new Food($row["food_id"], $row["name"], $row["category"], $row["portion"],
                        $row["calories"], $row["protein"], $row["carbs"], $row["fat"]);
}

// total number of foods in the table
$result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM foods");
$row = mysqli_fetch_assoc($result);
$totalFoods = $row["total"];

mysqli_close($conn);

$categories = array("Traditional Omani", "Gulf Specialties", "Beverages", "Dates & Sweets");

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>MacrOman | Food Database</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body class="d-flex flex-column min-vh-100">

    <!-- Responsive Bootstrap navbar: full menu on large screens, hamburger on small screens -->
    <nav class="navbar navbar-expand-xl navbar-dark bg-dark">
        <div class="container-fluid px-lg-4">
            <a class="navbar-brand d-flex align-items-center" href="index.html">
                <img src="images/Logo.png" alt="MacrOman logo" width="40" class="me-2" />
                MacrOman
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
                    aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto align-items-xl-center">
                    <li class="nav-item"><a class="nav-link text-nowrap" href="index.html">Home</a></li>
                    <li class="nav-item"><a class="nav-link text-nowrap" href="dashboard.html">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link text-nowrap" href="log-food.php">Log Food</a></li>
                    <li class="nav-item"><a class="nav-link text-nowrap active" aria-current="page" href="food-database.php">Food Database</a></li>
                    <li class="nav-item"><a class="nav-link text-nowrap" href="progress.php">Progress</a></li>
                    <li class="nav-item"><a class="nav-link text-nowrap" href="goals.html">Goals &amp; Profile</a></li>
                    <li class="nav-item"><a class="nav-link text-nowrap" href="calculate.html">Calculator</a></li>
                    <li class="nav-item"><a class="nav-link text-nowrap" href="questionnaire.html">Feedback</a></li>
                    <li class="nav-item"><a class="nav-link text-nowrap" href="funpage.html">Fun</a></li>
                    <li class="nav-item"><a class="nav-link text-nowrap" href="about.html">About Us</a></li>
                    <li class="nav-item"><a class="nav-link text-nowrap" href="contact.html">Contact</a></li>
                    <li class="nav-item"><a class="btn btn-danger btn-sm ms-xl-2" href="register.html">Login</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container my-4 flex-grow-1">
        <h1 class="display-5 fw-bold">Omani &amp; Gulf Food Database</h1>
        <p class="lead">
            Search nutritional values for local Omani dishes, Gulf specialties, and everyday foods &mdash; or add a dish that is missing.
        </p>

        <div class="row g-4 mb-4">
            <!-- Search (filter) form -->
            <div class="col-lg-7">
                <div class="card h-100 shadow-sm">
                    <div class="card-header bg-dark text-white fw-semibold">Search &amp; Filter Database</div>
                    <div class="card-body">
                        <form id="searchForm" method="post" action="food-database.php">
                            <div class="row g-3">
                                <div class="col-md-7">
                                    <label for="searchQuery" class="form-label">Food name</label>
                                    <input type="text" class="form-control" id="searchQuery" name="name" value="<?php echo htmlspecialchars($searchName); ?>" placeholder="e.g. Shuwa, Harees, Majboos..." />
                                </div>
                                <div class="col-md-5">
                                    <label for="categoryFilter" class="form-label">Category</label>
                                    <select class="form-select" id="categoryFilter" name="category">
                                        <option value="">All Categories</option>
                                        <?php
                                        foreach ($categories as $c) {
                                            if ($c == $searchCategory)
                                                print("<option value=\"" . htmlspecialchars($c) . "\" selected>" . htmlspecialchars($c) . "</option>");
                                            else
                                                print("<option value=\"" . htmlspecialchars($c) . "\">" . htmlspecialchars($c) . "</option>");
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="d-flex gap-2 mt-3">
                                <button type="submit" class="btn btn-danger">Search</button>
                                <a href="food-database.php" class="btn btn-outline-secondary">Show all</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!-- Featured image -->
            <div class="col-lg-5">
                <img src="images/Omani-food.png" alt="Traditional Omani dishes" class="img-fluid rounded shadow-sm w-100" />
            </div>
        </div>

        <!-- table filled by the PHP function displayFoods() from the foods array -->
        <div class="d-flex flex-wrap justify-content-between align-items-end mb-2">
            <h2 class="h3 mb-0">Nutritional Values Table</h2>
            <span class="badge text-bg-dark">Showing <?php echo count($foods); ?> of <?php echo $totalFoods; ?> foods</span>
        </div>
        <div class="table-responsive mb-4">
            <?php displayFoods($foods); ?>
        </div>

        <!-- Add Food form: sends the data to add_food.php which inserts it into MySQL -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-danger text-white fw-semibold">Add a Food</div>
            <div class="card-body">
                <form id="addFoodForm" method="post" action="add_food.php" class="needs-validation" novalidate>
                    <div class="row g-3">
                        <div class="col-md-6 col-lg-4">
                            <label for="foodName" class="form-label">Dish name</label>
                            <input type="text" class="form-control" id="foodName" name="name" required />
                            <div class="invalid-feedback">Please enter the dish name.</div>
                        </div>
                        <div class="col-md-6 col-lg-4">
                            <label for="foodCategory" class="form-label">Category</label>
                            <select class="form-select" id="foodCategory" name="category" required>
                                <option value="">Choose...</option>
                                <option value="Traditional Omani">Traditional Omani</option>
                                <option value="Gulf Specialties">Gulf Specialties</option>
                                <option value="Beverages">Beverages</option>
                                <option value="Dates &amp; Sweets">Dates &amp; Sweets</option>
                            </select>
                            <div class="invalid-feedback">Please choose a category.</div>
                        </div>
                        <div class="col-md-12 col-lg-4">
                            <label for="foodPortion" class="form-label">Portion size</label>
                            <input type="text" class="form-control" id="foodPortion" name="portion" placeholder="e.g. 1 plate" required />
                            <div class="invalid-feedback">Please enter the portion size.</div>
                        </div>
                        <div class="col-6 col-md-3">
                            <label for="foodCalories" class="form-label">Calories (kcal)</label>
                            <input type="number" class="form-control" id="foodCalories" name="calories" min="0" max="3000" required />
                            <div class="invalid-feedback">0 &ndash; 3000</div>
                        </div>
                        <div class="col-6 col-md-3">
                            <label for="foodProtein" class="form-label">Protein (g)</label>
                            <input type="number" class="form-control" id="foodProtein" name="protein" min="0" max="300" required />
                            <div class="invalid-feedback">0 &ndash; 300</div>
                        </div>
                        <div class="col-6 col-md-3">
                            <label for="foodCarbs" class="form-label">Carbs (g)</label>
                            <input type="number" class="form-control" id="foodCarbs" name="carbs" min="0" max="500" required />
                            <div class="invalid-feedback">0 &ndash; 500</div>
                        </div>
                        <div class="col-6 col-md-3">
                            <label for="foodFat" class="form-label">Fat (g)</label>
                            <input type="number" class="form-control" id="foodFat" name="fat" min="0" max="300" required />
                            <div class="invalid-feedback">0 &ndash; 300</div>
                        </div>
                    </div>
                    <div class="d-flex gap-2 mt-3">
                        <button type="submit" class="btn btn-danger">Add Food</button>
                        <button type="reset" class="btn btn-outline-secondary">Clear</button>
                    </div>
                </form>
            </div>
        </div>

        <p class="text-muted">
            Missing a traditional dish? <a href="contact.html" class="link-danger">Suggest a missing food</a> to help us improve our database!
        </p>
    </main>

    <footer class="bg-dark text-white text-center py-3">
        &copy; 2026 MacrOman &mdash; Team Prospects | COMP3700, Sultan Qaboos University
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Bootstrap validation: stop the form from being sent if a field is invalid
        var addForm = document.getElementById("addFoodForm");

        addForm.addEventListener("submit", function (event) {
            if (!addForm.checkValidity()) {
                event.preventDefault();
            }
            addForm.classList.add("was-validated");
        });
    </script>
</body>
</html>
