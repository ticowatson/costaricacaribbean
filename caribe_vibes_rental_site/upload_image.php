<?php
include '../connect.php';
if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "DB connection failed."]));
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_FILES["image"]) && isset($_POST["item_id"])) {
    $itemID = intval($_POST["item_id"]);
    $targetDir = "img/";

    $result = $conn->query("SELECT ImageURL FROM items WHERE ItemID = $itemID");
    $row = $result->fetch_assoc();
    $oldImage = basename($row["ImageURL"]);
    $oldImagePath = $targetDir . $oldImage;

    $fileName = time() . "_" . basename($_FILES["image"]["name"]);
    $targetFile = $targetDir . $fileName;

    if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
        // ✅ Delete old image if it exists
        if (!empty($oldImage) && file_exists($oldImagePath) && $oldImage !== $fileName) {
            unlink($oldImagePath);
        }

        // ✅ Save just the filename
        $stmt = $conn->prepare("UPDATE items SET ImageURL=? WHERE ItemID=?");
        $stmt->bind_param("si", $fileName, $itemID);
        $stmt->execute();
        $stmt->close();

        echo json_encode(["status" => "success", "filename" => $fileName]);
    } else {
        echo json_encode(["status" => "error", "message" => "Failed to upload image."]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request."]);
}
?>

