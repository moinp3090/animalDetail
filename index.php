<?php
require_once "database.php";


$counterFile = "counter.txt";
if (!file_exists($counterFile)) file_put_contents($counterFile, "0");
$visitorCount = (int)file_get_contents($counterFile) + 1;
file_put_contents($counterFile, $visitorCount);


$filterCategory = $_GET["category"] ?? "";
$filterLife = $_GET["life"] ?? "";
$sortOrder = $_GET["sort"] ?? "date_desc";

$query = "SELECT * FROM animals";
$conditions = [];
$parameters = [];
$types = "";

if ($filterCategory && in_array($filterCategory, ["herbivores","omnivores","carnivores"])) {
    $conditions[] = "category = ?";
    $parameters[] = $filterCategory;
    $types .= "s";
}

if ($filterLife && in_array($filterLife, ["0-1 year","1-5 years","5-10 years","10+ years"])) {
    $conditions[] = "life_expectancy = ?";
    $parameters[] = $filterLife;
    $types .= "s";
}

if ($conditions) {
    $query .= " WHERE " . implode(" AND ", $conditions);
}

if ($sortOrder === "date_asc") $query .= " ORDER BY created_at ASC";
elseif ($sortOrder === "name_asc") $query .= " ORDER BY name ASC";
elseif ($sortOrder === "name_desc") $query .= " ORDER BY name DESC";
else $query .= " ORDER BY created_at DESC";

$statement = $databaseConnection->prepare($query);
if ($types) $statement->bind_param($types, ...$parameters);
$statement->execute();
$result = $statement->get_result();
?>
<!DOCTYPE html>
<html>
<head><title>Animal List</title></head>
<body>
<h1 style="text-align: center;">All Animal List</h1>
<div>
    <div>
        <p>Visitor Count: <?php echo $visitorCount; ?></p>
    </div>
    <div style="text-align: right;">
        <button><a href="submission.php">Add New Animal</a></button>
    </div>
</div>

<form method="get">
    Category:
    <select name="category">
        <option value="">All</option>
        <option value="herbivores" <?php if ($filterCategory==="herbivores") echo "selected"; ?>>Herbivores</option>
        <option value="omnivores" <?php if ($filterCategory==="omnivores") echo "selected"; ?>>Omnivores</option>
        <option value="carnivores" <?php if ($filterCategory==="carnivores") echo "selected"; ?>>Carnivores</option>
    </select>
    &nbsp;
    Life:
    <select name="life">
        <option value="">All</option>
        <option value="0-1 year" <?php if ($filterLife==="0-1 year") echo "selected"; ?>>0-1 year</option>
        <option value="1-5 years" <?php if ($filterLife==="1-5 years") echo "selected"; ?>>1-5 years</option>
        <option value="5-10 years" <?php if ($filterLife==="5-10 years") echo "selected"; ?>>5-10 years</option>
        <option value="10+ years" <?php if ($filterLife==="10+ years") echo "selected"; ?>>10+ years</option>
    </select>
    &nbsp;
    Sort:
    <select name="sort">
        <option value="date_desc">Date New-Old</option>
        <option value="date_asc">Date Old-New</option>
        <option value="name_asc">Name A-Z</option>
        <option value="name_desc">Name Z-A</option>
    </select>
    &nbsp;
    <button type="submit">Filter</button>
</form>
<br>
<table style="border: 1px solid black; border-collapse: collapse;">
<tr style="border: 1px solid black;">
    <th>ID</th>
    <th>Name</th>
    <th>Category</th>
    <th>Life Expectancy</th>
    <th>Description</th>
    <th>Image</th>
    <th>Actions</th>
</tr>
<?php while ($row = $result->fetch_assoc()): ?>
<tr>
    <td><?php echo $row["id"]; ?></td>
    <td><?php echo ($row["name"]); ?></td>
    <td><?php echo ($row["category"]); ?></td>
    <td><?php echo ($row["life_expectancy"]); ?></td>
    <td><?php echo ($row["description"]); ?></td>
    <td>
        <?php if ($row["image"]): ?>
            <img src="uploads/<?php echo ($row["image"]); ?>" width="100">
        <?php endif; ?>
    </td>
    <td>
        <a href="edit.php?id=<?php echo $row["id"]; ?>">Edit</a> | 
        <a href="delete.php?id=<?php echo $row["id"]; ?>" onclick="return confirm('Delete this animal Information?');">Delete</a>
    </td>
</tr>
<?php endwhile; ?>
</table>
</body>
</html>