<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

include 'db_connection.php';

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM donors WHERE id = $id");
    header("Location: admin_dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <style>
        body { font-family: Arial; background: #f3f3f3; padding: 20px; }
        table {
            width: 95%;
            margin: auto;
            border-collapse: collapse;
            background: white;
        }
        th, td {
            padding: 10px;
            border: 1px solid #ccc;
        }
        th { background-color: teal; color: white; }
        a.button {
            padding: 6px 12px;
            background-color: #c00;
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }
        .edit {
            background-color:rgb(126, 11, 11);
        }
        h2 {
            text-align: center;
            color:rgb(102, 9, 9);
        }
    </style>
</head>
<body>
    <h2>Admin Dashboard - Donor Management</h2>
    <table>
        <tr>
            <th>ID</th><th>Name</th><th>Age</th><th>Gender</th><th>Blood Group</th>
            <th>Organ</th><th>City</th><th>Email</th><th>Contact</th><th>Actions</th>
        </tr>
        <?php
        $result = mysqli_query($conn, "SELECT * FROM donors");
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['name']}</td>
                <td>{$row['age']}</td>
                <td>{$row['gender']}</td>
                <td>{$row['blood_group']}</td>
                <td>{$row['organ']}</td>
                <td>{$row['city']}</td>
                <td>{$row['email']}</td>
                <td>{$row['contact']}</td>
                <td>
                    <a class='button edit' href='edit_donor.php?id={$row['id']}'>Edit</a>
                    <a class='button' href='admin_dashboard.php?delete={$row['id']}' onclick=\"return confirm('Delete this donor?');\">Delete</a>
                </td>
            </tr>";
        }
        ?>
    </table>
</body>
</html>