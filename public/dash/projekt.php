<?php
include("../templates/header.php");
require_once("../../connection.php");
require_once("../../functions.php");

if (!isset($_GET["id"])) {
    echo "<p style='color:red;'>ID saknas</p>";
    include("../templates/footer.php");
    exit;
}

$id = intval($_GET["id"]);


if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["delete"])) {
    deleteRelationsByProject($id, $conn);
    $stmt = $conn->prepare("DELETE FROM project WHERE project_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: index.php?deleted=1");
    exit;
}

$project = getProjectInfo($id, $conn);
if (!$project) {
    echo "<p style='color:red;'>Projektet kunde inte hittas.</p>";
    include("../templates/footer.php");
    exit;
}

$allCats = getCategories($conn);
$projectCats = array_map(fn($c) => $c['cat_id'], $project['categories'] ?? []);

$updated = false;
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["update"])) {
    $name = $_POST['name'] ?? '';
    $info = $_POST['info'] ?? '';
    $link = $_POST['link'] ?? '';
    $selectedCats = $_POST['categories'] ?? [];

    $stmt = $conn->prepare("UPDATE project SET namn = ?, info = ?, external_link = ? WHERE project_id = ?");
    $stmt->bind_param("sssi", $name, $info, $link, $id);
    $stmt->execute();
    $stmt->close();

    deleteRelationsByProject($id, $conn);
    foreach ($selectedCats as $catId) {
        addCategoryRelation($id, intval($catId), $conn);
    }

    $project['namn'] = $name;
    $project['info'] = $info;
    $project['external_link'] = $link;
    $projectCats = array_map('intval', $selectedCats);

    $updated = true;
}


$images = $project['images'] ?? [];
?>

<h1>Redigera projekt: <?= htmlspecialchars($project["namn"]) ?></h1>

<?php if ($updated): ?>
    <p style="color: green;">Projektet uppdaterades!</p>
<?php endif; ?>


<h3>Bilder</h3>
<div style="display:flex; flex-wrap:wrap; gap:10px;">
<?php if ($images): ?>
    <?php foreach ($images as $img): ?>
        <img src="../uploads/projects/<?= htmlspecialchars($img['url']); ?>" 
             style="max-width:300px; height:auto; border:1px solid #ccc;">
    <?php endforeach; ?>
<?php else: ?>
    <p>Inga bilder uppladdade för detta projekt.</p>
<?php endif; ?>
</div>


<form method="POST">
    <input type="hidden" name="update" value="1">

    <h3>Kategorier:</h3>
    <?php foreach ($allCats as $cat): 
        $catId = $cat['cat_id'] ?? 0;
        $checked = in_array($catId, $projectCats) ? 'checked' : '';
        $catName = htmlspecialchars($cat['name'] ?? '');
        $idAttr = "cat_" . $catId;
    ?>
        <div>
            <input type="checkbox" id="<?= $idAttr ?>" name="categories[]" value="<?= $catId ?>" <?= $checked ?>>
            <label for="<?= $idAttr ?>"><?= $catName ?></label>
        </div>
    <?php endforeach; ?>

    <br>
    <label>Namn:</label><br>
    <input type="text" name="name" value="<?= htmlspecialchars($project['namn']) ?>" required><br><br>

    <label>Info:</label><br>
    <textarea name="info" required><?= htmlspecialchars($project['info']) ?></textarea><br><br>

    <label>Extern länk:</label><br>
    <input type="text" name="link" value="<?= htmlspecialchars($project['external_link']) ?>"><br><br>

    <button type="submit">Spara ändringar</button>
    <a href="index.php"><button type="button">Tillbaka till dashboard</button></a>
</form>


<form method="POST" onsubmit="return confirm('Är du säker på att du vill ta bort projektet?');" style="margin-top:20px;">
    <input type="hidden" name="delete" value="1">
    <button type="submit" style="background-color:red; color:white;">Ta bort projekt</button>
</form>

<?php include("../templates/footer.php"); ?>
