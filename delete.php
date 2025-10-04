<?php
require_once "database.php";

$animalId = intval($_GET["id"] ?? 0);

$statement = $databaseConnection->prepare("SELECT image FROM animals WHERE id=?");
$statement->bind_param("i", $animalId);
$statement->execute();
$result = $statement->get_result();
$animal = $result->fetch_assoc();

if ($animal) {
    if ($animal["image"] && file_exists("uploads/" . $animal["image"])) {
        unlink("uploads/" . $animal["image"]);
    }
    $statement = $databaseConnection->prepare("DELETE FROM animals WHERE id=?");
    $statement->bind_param("i", $animalId);
    $statement->execute();
}

header("Location: index.php");
exit;