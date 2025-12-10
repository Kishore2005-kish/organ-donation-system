<?php
include 'db_connection.php';

if (isset($_GET['id'])) {
    $donor_id = $_GET['id'];
    $sql = "SELECT * FROM donors WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $donor_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $donor = $result->fetch_assoc();
    } else {
        echo "Donor not found!";
        exit;
    }
} else {
    echo "No donor ID provided!";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $blood_group = $_POST['blood_group'];
    $organ = $_POST['organ'];
    $city = $_POST['city'];
    $email = $_POST['email'];
    $contact = $_POST['contact'];
    $document_path = $_POST['document_path'];

    if ($_FILES['document']['error'] == 0) {
        $upload_dir = 'documents/';
        $document_path = $upload_dir . basename($_FILES['document']['name']);

        // Check if the directory is writable
        if (is_writable($upload_dir)) {
            if (!move_uploaded_file($_FILES['document']['tmp_name'], $document_path)) {
                echo "<div class='error-msg'>Failed to upload document. Please check folder permissions.</div>";
            }
        } else {
            echo "<div class='error-msg'>Upload directory is not writable.</div>";
        }
    }

    $sql = "UPDATE donors SET name=?, age=?, gender=?, blood_group=?, organ=?, city=?, email=?, contact=?, document_path=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('sisssssssi', $name, $age, $gender, $blood_group, $organ, $city, $email, $contact, $document_path, $donor_id);

    if ($stmt->execute()) {
        echo "<div class='success-msg'>Donor details updated successfully!</div>";
    } else {
        echo "<div class='error-msg'>Error updating donor details!</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Donor</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f1f5f9;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            background: #fff;
            margin: 50px auto;
            padding: 30px 40px;
            box-shadow: 0 8px 16px rgba(0,0,0,0.1);
            border-radius: 12px;
        }
        h2 {
            text-align: center;
            color: #0f172a;
        }
        label {
            display: block;
            margin-bottom: 6px;
            color: #334155;
        }
        input, select {
            width: 100%;
            padding: 10px 12px;
            margin-bottom: 18px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 16px;
        }
        input[type="submit"] {
            background-color: #0ea5e9;
            color: white;
            cursor: pointer;
            font-weight: bold;
            border: none;
            transition: background-color 0.3s ease;
        }
        input[type="submit"]:hover {
            background-color: #0284c7;
        }
        .success-msg, .error-msg {
            text-align: center;
            font-weight: bold;
            margin: 10px auto 0;
            padding: 10px;
            width: 90%;
            border-radius: 8px;
        }
        .success-msg {
            color: #166534;
            background-color: #dcfce7;
        }
        .error-msg {
            color: #991b1b;
            background-color: #fee2e2;
        }
        .back-btn {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background-color: #28a745;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
        }
        .back-btn:hover {
            background-color: #218838;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Edit Donor Details</h2>

    <form action="edit_donor.php?id=<?php echo $donor_id; ?>" method="post" enctype="multipart/form-data">
        <label for="name">Name:</label>
        <input type="text" id="name" name="name" value="<?php echo $donor['name']; ?>" required>

        <label for="age">Age:</label>
        <input type="number" id="age" name="age" value="<?php echo $donor['age']; ?>" required>

        <label for="gender">Gender:</label>
        <select id="gender" name="gender" required>
            <option value="Male" <?php if ($donor['gender'] == 'Male') echo 'selected'; ?>>Male</option>
            <option value="Female" <?php if ($donor['gender'] == 'Female') echo 'selected'; ?>>Female</option>
        </select>

        <label for="blood_group">Blood Group:</label>
        <input type="text" id="blood_group" name="blood_group" value="<?php echo $donor['blood_group']; ?>" required>

        <label for="organ">Organ:</label>
        <input type="text" id="organ" name="organ" value="<?php echo $donor['organ']; ?>" required>

        <label for="city">City:</label>
        <input type="text" id="city" name="city" value="<?php echo $donor['city']; ?>" required>

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" value="<?php echo $donor['email']; ?>" required>

        <label for="contact">Contact:</label>
        <input type="text" id="contact" name="contact" value="<?php echo $donor['contact']; ?>" required>

        <label for="document">Upload New Document (optional):</label>
        <input type="file" id="document" name="document">

        <!-- Hidden input to preserve existing document path if no new file uploaded -->
        <input type="hidden" name="document_path" value="<?php echo $donor['document_path']; ?>">

        <input type="submit" value="Update Donor">
    </form>

    <!-- Back to Home Button -->
    <a href="index.html" class="back-btn">Back to Home</a>
</div>

</body>
</html>
