<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>

<?php include("templates/header.php"); ?>
<?php
require_once __DIR__ . "/../connection.php";
require_once __DIR__ . "/../functions.php";



$sql = "SELECT project_id, namn, info FROM project ORDER BY project_id DESC";
$result = $conn->query($sql);
?>

<h1>Portfolio</h1>

<?php if ($result->num_rows === 0): ?>
    <p>Inga projekt ännu.</p>
<?php else: ?>

<div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(300px,1fr)); gap:30px;">

<?php while ($project = $result->fetch_assoc()): ?>

    <?php
        $stmtImg = $conn->prepare("
            SELECT url 
            FROM images 
            WHERE project_id = ?
            LIMIT 1
        ");
        $stmtImg->bind_param("i", $project['project_id']);
        $stmtImg->execute();
        $imgRes = $stmtImg->get_result();
        $img = $imgRes->fetch_assoc();
        $stmtImg->close();

        if ($img) {
            $imgPath = "../uploads/projects/" . $img['url'];
        } else {
            $imgPath = null;
        }
    ?>

    <div style="border:1px solid #ddd; padding:15px;">

        <?php if ($imgPath): ?>
            <a href="projekt.php?id=<?= $project['project_id']; ?>">
                <img 
                    src="<?= htmlspecialchars($imgPath); ?>"
                    style="width:100%; height:auto; display:block; margin-bottom:10px;"
                    alt=""
                >
            </a>
        <?php endif; ?>

        <h2><?= htmlspecialchars($project['namn']); ?></h2>

        <?php if (!empty($project['info'])): ?>
            <p>
                <?= nl2br(htmlspecialchars(mb_strimwidth($project['info'], 0, 200, '…'))); ?>
            </p>
        <?php endif; ?>

        <a href="project.php?id=<?= $project['project_id']; ?>">
            Läs mer
        </a>

    </div>

<?php endwhile; ?>

</div>

<?php endif; ?>

<?php include("templates/footer.php"); ?>
