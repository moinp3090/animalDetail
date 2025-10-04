<?php
session_start();
require_once "database.php";

$uploadDirectory = __DIR__ . "/uploads";
if (!is_dir($uploadDirectory)) {
    mkdir($uploadDirectory, 0755, true);
}

if (!isset($_SESSION["captchaNumberOne"]) || !isset($_SESSION["captchaNumberTwo"])) {
    $_SESSION["captchaNumberOne"] = rand(1, 9);
    $_SESSION["captchaNumberTwo"] = rand(1, 9);
}

$errorMessages = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $captchaAnswer = $_POST["captcha"] ?? "";
    $expectedAnswer = $_SESSION["captchaNumberOne"] + $_SESSION["captchaNumberTwo"];
    if ((int)$captchaAnswer !== $expectedAnswer) {
        $errorMessages[] = "Captcha is incorrect.";
    }

    $animalName = trim($_POST["name"] ?? "");
    $animalCategory = $_POST["category"] ?? "";
    $animalDescription = trim($_POST["description"] ?? "");
    $animalLifeExpectancy = $_POST["life_expectancy"] ?? "";

    if ($animalName === "") $errorMessages[] = "Animal name is required.";
    if (!in_array($animalCategory, ["herbivores","omnivores","carnivores"])) $errorMessages[] = "Category is invalid.";
    if (!in_array($animalLifeExpectancy, ["0-1 year","1-5 years","5-10 years","10+ years"])) $errorMessages[] = "Life expectancy is invalid.";

    $animalImageName = null;
    if (!empty($_FILES["image"]["name"])) {
        if ($_FILES["image"]["error"] === UPLOAD_ERR_OK) {
            $fileExtension = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
            $animalImageName = time() . "_" . uniqid() . "." . $fileExtension;
            move_uploaded_file($_FILES["image"]["tmp_name"], $uploadDirectory . "/" . $animalImageName);
        } else {
            $errorMessages[] = "Image upload failed.";
        }
    }

    if (empty($errorMessages)) {
        $statement = $databaseConnection->prepare(
            "INSERT INTO animals (name, category, image, description, life_expectancy) VALUES (?, ?, ?, ?, ?)"
        );
        $statement->bind_param("sssss", $animalName, $animalCategory, $animalImageName, $animalDescription, $animalLifeExpectancy);
        $statement->execute();
        header("Location: index.php");
        exit;
    }

    $_SESSION["captchaNumberOne"] = rand(1, 9);
    $_SESSION["captchaNumberTwo"] = rand(1, 9);
}
?>
<!DOCTYPE html>
<html>
<head><title>Add Animal</title></head>
<body>
<h1>Add Animal</h1>

<?php if ($errorMessages): ?>
    <ul>
        <?php foreach ($errorMessages as $message): ?>
            <li><?php echo htmlspecialchars($message); ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="post" enctype="multipart/form-data">
    <p>
        <label>Animal Name: <input type="text" name="name"></label>
    </p>
    <p>
        <label>Category:</label><br>
        <input type="radio" name="category" value="herbivores"> Herbivores
        <input type="radio" name="category" value="omnivores"> Omnivores
        <input type="radio" name="category" value="carnivores"> Carnivores
    </p>
    <p>
        <label>Image: <input type="file" name="image"></label>
    </p>
    <p>
        <label>Description:<br>
        <textarea name="description"></textarea></label>
    </p>
    <p>
        <label>Life Expectancy:
            <select name="life_expectancy">
                <option value="0-1 year">0-1 year</option>
                <option value="1-5 years">1-5 years</option>
                <option value="5-10 years">5-10 years</option>
                <option value="10+ years">10+ years</option>
            </select>
        </label>
    </p>
    <p>
        <label>Captcha: <?php echo $_SESSION["captchaNumberOne"] . " + " . $_SESSION["captchaNumberTwo"]; ?> =
        <input type="text" name="captcha"></label>
    </p>
    <p>
        <button type="submit">Save</button>
        <a href="index.php">Back</a>
    </p>
</form>
</body>
</html>