<?php include("templates/header.php"); ?>
<?php
require_once __DIR__ . "/../connection.php";
require_once __DIR__ . "/../functions.php";


if (!isset($_GET["id"])) {
    echo "<p>ID saknas.</p>";
    include __DIR__ . "/../templates/footer.php";
    exit;
}

$id = intval($_GET["id"]);

$project = getProjectInfo($id, $conn);
if (!$project) {
    echo "<p>Projektet hittades inte.</p>";
    include __DIR__ . "/../templates/footer.php";
    exit;
}

$stmt = $conn->prepare("
    SELECT url 
    FROM images 
    WHERE project_id = ?
");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
$images = $res->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>

<h1><?= htmlspecialchars($project["namn"]) ?></h1>

<?php if (!empty($project["info"])): ?>
    <p><?= nl2br(htmlspecialchars($project["info"])) ?></p>
<?php endif; ?>

<?php if (!empty($project["external_link"])): ?>
    <p>
        <a href="<?= htmlspecialchars($project["external_link"]) ?>" target="_blank">
            Besök extern länk
        </a>
    </p>
<?php endif; ?>

<?php if (!empty($project["categories"])): ?>
    <h3>Kategorier</h3>
    <ul>
        <?php foreach ($project["categories"] as $cat): ?>
            <li><?= htmlspecialchars($cat["name"]) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<h3>Bilder</h3>

<?php if ($images): ?>
    <div style="display:flex; flex-wrap:wrap; gap:15px;">
        <?php foreach ($images as $img): ?>
            <img
                src="../uploads/projects/<?= htmlspecialchars($img["url"]) ?>"
                style="max-width:500px; height:auto; border:1px solid #ccc;"
                alt=""
            >
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <p>Inga bilder uppladdade.</p>
<?php endif; ?>

<br>
<a href="index.php">Tillbaka till alla projekt</a>

<?php include("templates/footer.php"); ?>
