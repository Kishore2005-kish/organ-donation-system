<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}
include 'db_connection.php';

$result = mysqli_query($conn, "SELECT * FROM donors");
echo "<h2 style='text-align:center;'>Registered Donors</h2>";
echo "<table border='1' style='margin:auto; width:90%; text-align:center;'>";
echo "<tr>
        <th>ID</th><th>Name</th><th>Age</th><th>Gender</th><th>Blood Group</th><th>Organ</th><th>City</th><th>Email</th><th>Contact</th><th>Actions</th>
      </tr>";
while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>
            <td>{$row['id']}</td><td>{$row['name']}</td><td>{$row['age']}</td><td>{$row['gender']}</td><td>{$row['blood_group']}</td><td>{$row['organ']}</td><td>{$row['city']}</td><td>{$row['email']}</td><td>{$row['contact']}</td>
            <td>
              <a href='edit_donor.php?id={$row['id']}'>Edit</a> | 
              <a href='delete_donor.php?id={$row['id']}' onclick='return confirm(\"Are you sure?\")'>Delete</a>
            </td>
          </tr>";
}
echo "</table>";
mysqli_close($conn);
?>