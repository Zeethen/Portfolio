<?php


if (!function_exists('getProjectImages')) {
    function getProjectImages(int $project_id, mysqli $conn): array {
        $stmt = $conn->prepare("SELECT url FROM images WHERE project_id = ?");
        if (!$stmt) return [];
        $stmt->bind_param("i", $project_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $images = $result->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $images;
    }
}


if (!function_exists('addCategory')) {
    function addCategory(string $name, mysqli $conn): bool {
        $stmt = $conn->prepare("INSERT INTO categories (name) VALUES (?)");
        if (!$stmt) return false;
        $stmt->bind_param("s", $name);
        $res = $stmt->execute();
        $stmt->close();
        return $res;
    }
}

if (!function_exists('getCategories')) {
    function getCategories(mysqli $conn): array {
        $sql = "SELECT * FROM categories ORDER BY name ASC";
        $result = $conn->query($sql);
        if (!$result) return [];
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}

if (!function_exists('deleteCategory')) {
    function deleteCategory(int $id, mysqli $conn): bool {
        $stmt = $conn->prepare("DELETE FROM cat_relations WHERE cat_id = ?");
        if ($stmt) {
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $stmt->close();
        }
        $stmt2 = $conn->prepare("DELETE FROM categories WHERE cat_id = ?");
        if (!$stmt2) return false;
        $stmt2->bind_param("i", $id);
        $res = $stmt2->execute();
        $stmt2->close();
        return $res;
    }
}

if (!function_exists('addCategoryRelation')) {
    function addCategoryRelation(int $project_id, int $cat_id, mysqli $conn): bool {
        $stmt = $conn->prepare("INSERT INTO cat_relations (project_id, cat_id) VALUES (?, ?)");
        if (!$stmt) return false;
        $stmt->bind_param("ii", $project_id, $cat_id);
        $res = $stmt->execute();
        $stmt->close();
        return $res;
    }
}

if (!function_exists('deleteRelationsByProject')) {
    function deleteRelationsByProject(int $project_id, mysqli $conn): bool {
        $stmt = $conn->prepare("DELETE FROM cat_relations WHERE project_id = ?");
        if (!$stmt) return false;
        $stmt->bind_param("i", $project_id);
        $res = $stmt->execute();
        $stmt->close();
        return $res;
    }
}

if (!function_exists('getProjectCategories')) {
    function getProjectCategories(int $project_id, mysqli $conn): array {
        $stmt = $conn->prepare("SELECT cat_id FROM cat_relations WHERE project_id = ?");
        if (!$stmt) return [];
        $stmt->bind_param("i", $project_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $rows = $result->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return array_map('intval', array_column($rows, 'cat_id'));
    }
}

if (!function_exists('getProjectInfo')) {
    function getProjectInfo(int $id, mysqli $conn): array|false {
        $stmt = $conn->prepare("SELECT * FROM project WHERE project_id = ? LIMIT 1");
        if (!$stmt) return false;
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows === 0) return false;

        $project = $result->fetch_assoc();

        $stmtCats = $conn->prepare("
            SELECT c.cat_id, c.name
            FROM cat_relations cr
            JOIN categories c ON cr.cat_id = c.cat_id
            WHERE cr.project_id = ?
        ");
        if ($stmtCats) {
            $stmtCats->bind_param("i", $id);
            $stmtCats->execute();
            $resultCats = $stmtCats->get_result();
            $categories = [];
            while ($row = $resultCats->fetch_assoc()) {
                $categories[] = $row;
            }
            $project['categories'] = $categories;
        } else {
            $project['categories'] = [];
        }

        $project['images'] = getProjectImages($id, $conn);

        return $project;
    }
}

?>
