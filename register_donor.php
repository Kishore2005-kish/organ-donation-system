<?php
include 'db_connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name        = $_POST['name'];
    $age         = $_POST['age'];
    $gender      = $_POST['gender'];
    $blood_group = $_POST['blood_group'];
    $organ       = $_POST['organ'];
    $city        = $_POST['city'];
    $email       = $_POST['email'];
    $contact     = $_POST['contact'];

    // Handle file upload
    $target_dir = "uploads/";
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0755, true);
    }

    $document_path = "";
    if (isset($_FILES["document"]) && $_FILES["document"]["error"] == 0) {
        $filename = basename($_FILES["document"]["name"]);
        $document_path = $target_dir . time() . "_" . $filename;

        if (!move_uploaded_file($_FILES["document"]["tmp_name"], $document_path)) {
            die("Error uploading file.");
        }
    }

    $sql = "INSERT INTO donors (name, age, gender, blood_group, organ, city, email, contact, document_path)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("sisssssss", $name, $age, $gender, $blood_group, $organ, $city, $email, $contact, $document_path);

    if ($stmt->execute()) {
        echo "<h3 style='text-align:center;color:green;'>Donor registered successfully.</h3>";
    } else {
        echo "<h3 style='text-align:center;color:red;'>Error: " . $stmt->error . "</h3>";
    }

    $stmt->close();
    $conn->close();
}
?>
