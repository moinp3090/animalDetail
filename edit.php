<?php
require_once "database.php";

$uploadDirectory = __DIR__ . "/uploads";
$animalId = intval($_GET["id"] ?? 0);

$statement = $databaseConnection->prepare("SELECT * FROM animals WHERE id=?");
$statement->bind_param("i", $animalId);
$statement->execute();
$result = $statement->get_result();
$animal = $result->fetch_assoc();

if (!$animal) {
    header("Location: index.php");
    exit;
}

$errorMessages = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $animalName = trim($_POST["name"] ?? "");
    $animalCategory = $_POST["category"] ?? "";
    $animalDescription = trim($_POST["description"] ?? "");
    $animalLifeExpectancy = $_POST["life_expectancy"] ?? "";
    $animalImageName = $animal["image"];

    if (!empty($_FILES["image"]["name"])) {
        $fileExtension = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
        $newImageName = time() . "_" . uniqid() . "." . $fileExtension;
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $uploadDirectory . "/" . $newImageName)) {
            if ($animal["image"] && file_exists($uploadDirectory . "/" . $animal["image"])) {
                unlink($uploadDirectory . "/" . $animal["image"]);
            }
            $animalImageName = $newImageName;
        }
    }

    $statement = $databaseConnection->prepare("UPDATE animals SET name=?, category=?, image=?, description=?, life_expectancy=? WHERE id=?");
    $statement->bind_param("sssssi", $animalName, $animalCategory, $animalImageName, $animalDescription, $animalLifeExpectancy, $animalId);
    $statement->execute();
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head><title>Edit Animal Information</title></head>
<body>
<h1>Edit Animal Information</h1>
<form method="post" enctype="multipart/form-data">
    <p>Name: <input type="text" name="name" value="<?php echo ($animal["name"]); ?>"></p>
    <p>Category:
        <input type="radio" name="category" value="herbivores" <?php if ($animal["category"]==="herbivores") echo "checked"; ?>> Herbivores
        <input type="radio" name="category" value="omnivores" <?php if ($animal["category"]==="omnivores") echo "checked"; ?>> Omnivores
        <input type="radio" name="category" value="carnivores" <?php if ($animal["category"]==="carnivores") echo "checked"; ?>> Carnivores
    </p>
    <p>Description:<br>
        <textarea name="description"><?php echo ($animal["description"]); ?></textarea>
    </p>
    <p>Life Expectancy:
        <select name="life_expectancy">
            <option value="0-1 year" <?php if ($animal["life_expectancy"]==="0-1 year") echo "selected"; ?>>0-1 year</option>
            <option value="1-5 years" <?php if ($animal["life_expectancy"]==="1-5 years") echo "selected"; ?>>1-5 years</option>
            <option value="5-10 years" <?php if ($animal["life_expectancy"]==="5-10 years") echo "selected"; ?>>5-10 years</option>
            <option value="10+ years" <?php if ($animal["life_expectancy"]==="10+ years") echo "selected"; ?>>10+ years</option>
        </select>
    </p>
    <p>Image: <input type="file" name="image"></p>
    <?php if ($animal["image"]): ?>
        <p>Current: <img src="uploads/<?php echo ($animal["image"]); ?>" width="100"></p>
    <?php endif; ?>
    <p><button type="submit">Update</button></p>
</form>
</body>
</html>