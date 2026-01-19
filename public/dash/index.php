<?php
include("../templates/header.php");
require_once __DIR__ . "/../../connection.php";
require_once __DIR__ . "/../../functions.php";

if ($_SERVER["REQUEST_METHOD"] === "POST" && !empty($_POST["category_name"])) {
    addCategory($_POST["category_name"], $conn);
    header("Location: index.php");
    exit;
}

if (isset($_GET["delete"])) {
    $id = intval($_GET["delete"]);
    deleteCategory($id, $conn);
    header("Location: index.php");
    exit;
}

$sql = "SELECT project_id, namn, thumbnail FROM project";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>

<h1>Projektlista</h1>
<a href="add.php">Lägg till nytt projekt</a>
<br><br>

<?php while($row = $result->fetch_assoc()): ?>
    <div style="margin-bottom:20px;">
        <a href="projekt.php?id=<?php echo $row["project_id"]; ?>">
            <?php echo htmlspecialchars($row["namn"]); ?>
        </a><br>
        <?php if (!empty($row["thumbnail"])): ?>
            <img src="../uploads/projects/<?php echo htmlspecialchars($row["thumbnail"]); ?>" 
                 style="width:150px; height:150px; object-fit:cover; border:1px solid #ccc;">
        <?php endif; ?>
    </div>
<?php endwhile; ?>

<h2>Skapa ny kategori</h2>
<form method="POST" action="index.php">
    <input type="text" name="category_name" placeholder="Kategori-namn" required>
    <button type="submit">Skapa</button>
</form>

<h2>Befintliga kategorier</h2>
<ul>
<?php
$categories = getCategories($conn);
foreach ($categories as $cat) {
    echo "<li>";
    echo htmlspecialchars($cat['name']);
    echo " <a href='index.php?delete=" . $cat['cat_id'] . "'>Ta bort</a>";
    echo "</li>";
}
?>
</ul>

</body>
</html>
