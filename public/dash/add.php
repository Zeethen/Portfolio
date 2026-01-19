<?php
include("../templates/header.php");
require_once __DIR__ . "/../../connection.php";
require_once __DIR__ . "/../../functions.php";

$categories = getCategories($conn);

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = $_POST["name"] ?? '';
    $info = $_POST["info"] ?? '';
    $link = $_POST["link"] ?? '';
    $selectedCats = $_POST["categories"] ?? [];

    $uploadDir = __DIR__ . "/../uploads/projects/";
    $uploadedFiles = [];

    foreach ($_FILES["files"]["tmp_name"] as $i => $tmp) {
        if ($_FILES["files"]["error"][$i] === 0) {
            $ext = pathinfo($_FILES["files"]["name"][$i], PATHINFO_EXTENSION);
            $fileName = uniqid() . "." . $ext;
            move_uploaded_file($tmp, $uploadDir . $fileName);
            $uploadedFiles[] = $fileName;
        }
    }

    $thumbnail = null;
    if (!empty($uploadedFiles)) {
        $sourcePath = $uploadDir . $uploadedFiles[0];
        $img = imagecreatefromjpeg($sourcePath);

        $width = imagesx($img);
        $height = imagesy($img);

        $thumbSize = 600;

        if ($width > $height) {
            $newHeight = $thumbSize;
            $newWidth = intval($width * ($thumbSize / $height));
        } else {
            $newWidth = $thumbSize;
            $newHeight = intval($height * ($thumbSize / $width));
        }

        $resized = imagecreatetruecolor($newWidth, $newHeight);
        imagecopyresampled($resized, $img, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

        $cropX = intval(($newWidth - $thumbSize) / 2);
        $cropY = intval(($newHeight - $thumbSize) / 2);

        $crop = imagecrop($resized, [
            'x' => $cropX,
            'y' => $cropY,
            'width' => $thumbSize,
            'height' => $thumbSize
        ]);

        $thumbnail = "thumb_" . $uploadedFiles[0];
        imagejpeg($crop, $uploadDir . $thumbnail);

        imagedestroy($img);
        imagedestroy($resized);
        imagedestroy($crop);
    }

    $stmt = $conn->prepare("INSERT INTO project (namn, info, external_link, thumbnail) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $info, $link, $thumbnail);
    $stmt->execute();
    $project_id = $conn->insert_id;

    foreach ($selectedCats as $catId) {
        addCategoryRelation($project_id, intval($catId), $conn);
    }

    $imgStmt = $conn->prepare("INSERT INTO images (project_id, url) VALUES (?, ?)");
    foreach ($uploadedFiles as $img) {
        $imgStmt->bind_param("is", $project_id, $img);
        $imgStmt->execute();
    }

    header("Location: index.php");
    exit;
}
?>

<h1>Lägg till nytt projekt</h1>

<form method="POST" enctype="multipart/form-data">

    <label>Namn:</label><br>
    <input type="text" name="name" required><br><br>

    <label>Info:</label><br>
    <textarea name="info" required></textarea><br><br>

    <label>Extern länk:</label><br>
    <input type="text" name="link"><br><br>

    <label>Bilder:</label><br>
    <input type="file" name="files[]" multiple required><br><br>

    <h3>Kategorier:</h3>
    <?php foreach ($categories as $cat): ?>
        <div>
            <input type="checkbox" name="categories[]" value="<?= $cat['cat_id'] ?>">
            <?= htmlspecialchars($cat['name']); ?>
        </div>
    <?php endforeach; ?>

    <br>
    <button type="submit">Spara</button>
</form>

<?php include("../templates/footer.php"); ?>
