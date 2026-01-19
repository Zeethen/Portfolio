<?php
include("../templates/header.php");
require_once("../../functions.php");

if (!isset($_GET["id"])) {
    die("ID saknas");
}

$id = intval($_GET["id"]);


$stmt = $conn->prepare("SELECT * FROM project WHERE project_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$project = $stmt->get_result()->fetch_assoc();
$stmt->close();


$projectCats = getProjectCategories($id, $conn);


$allCats = getCategories($conn);


if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = $_POST["name"];
    $info = $_POST["info"];
    $link = $_POST["link"];
    $selectedCats = $_POST["categories"] ?? [];


    $sql = "UPDATE project SET namn = ?, info = ?, external_link = ? WHERE project_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssi", $name, $info, $link, $id);
    $stmt->execute();
    $stmt->close();

    deleteRelationsByProject($id, $conn);

    foreach ($selectedCats as $catId) {
        addCategoryRelation($id, intval($catId), $conn);
    }

    header("Location: projekt.php?id=" . $id . "&updated=1");
    exit;
}
?>

<h1>Uppdatera projekt</h1>

<form method="POST">

    <h3>Kategorier:</h3>

    <?php foreach ($allCats as $cat): 
        $checked = in_array($cat["cat_id"], $projectCats) ? "checked" : "";
        $idAttr = "cat_" . $cat["cat_id"];
    ?>
        <div>
            <input type="checkbox" id="<?= $idAttr ?>" name="categories[]" value="<?= $cat["cat_id"] ?>" <?= $checked ?>>
            <label for="<?= $idAttr ?>"><?= htmlspecialchars($cat["name"]) ?></label>
        </div>
    <?php endforeach; ?>

    <label>Namn:</label><br>
    <input type="text" name="name" value="<?= htmlspecialchars($project['namn']) ?>" required><br><br>

    <label>Info:</label><br>
    <textarea name="info" required><?= htmlspecialchars($project['info']) ?></textarea><br><br>

    <label>Extern länk:</label><br>
    <input type="text" name="link" value="<?= htmlspecialchars($project['external_link']) ?>"><br><br>


    <br>
    <button type="submit">Spara ändringar</button>
</form>

</body>
</html>