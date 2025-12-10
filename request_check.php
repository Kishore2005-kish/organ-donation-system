<?php 
include 'db_connection.php';  

if ($_SERVER["REQUEST_METHOD"] == "POST") {     
    $organ = strtolower(trim($_POST['organ']));     
    $blood_group = strtoupper(trim($_POST['blood_group']));     
    $city = strtolower(trim($_POST['city']));      

    $compatible_groups = [         
        "A+" => ["A+", "O+"],         
        "B+" => ["B+", "O+"],         
        "AB+" => ["A+", "B+", "AB+", "O+"],         
        "O+" => ["O+"],         
        "A-" => ["A-", "O-"],         
        "B-" => ["B-", "O-"],         
        "AB-" => ["A-", "B-", "AB-", "O-"],         
        "O-" => ["O-"]     
    ];      

    $accepted_groups = isset($compatible_groups[$blood_group]) ? $compatible_groups[$blood_group] : [$blood_group];     
    $placeholders = implode(',', array_fill(0, count($accepted_groups), '?'));      

    $params = array_merge([$organ, $city], $accepted_groups);      

    $sql = "SELECT * FROM donors             
            WHERE LOWER(organ) = ? AND LOWER(city) = ? AND UPPER(blood_group) IN ($placeholders)";      

    $stmt = $conn->prepare($sql);     
    $types = str_repeat("s", count($params));     
    $stmt->bind_param($types, ...$params);     
    $stmt->execute();     
    $result = $stmt->get_result();     
?> 

<!DOCTYPE html> 
<html lang="en"> 
<head>   
    <meta charset="UTF-8">   
    <title>Search Results - LifeLink</title>   
    <style>     
        body {       
            font-family: 'Segoe UI', sans-serif;       
            background: url("images/i3.jpg") no-repeat center center fixed;       
            background-size: cover;       
            margin: 0;       
            padding: 20px;     
        }      

        h2 {       
            text-align:center;       
            color: rgb(104, 9, 9);       
            margin-bottom: 20px;     
        }      

        table {       
           max-width: 100px;    
            margin:auto; 
            border-collapse: collapse;       
            background-color: #ffffff;       
            box-shadow: 0 0 10px rgba(151, 203, 216, 0.1);       
            border-radius: 20px;   
        }      

        th, td {       
            padding: 12px 15px;       
            border: 1px solid #ccc;       
            text-align:center;     
        }      

        th {       
            background-color: rgb(170, 13, 34);       
            color: white;     
        }      

        tr:nth-child(even) {       
            background-color: #f2f2f2;     
        }      

        p.message {       
            text-align: center;       
            color: #d8000c;       
            background-color: #ffbaba;       
            padding: 10px 20px;       
            width: fit-content;       
            margin: 30px auto;       
            border-radius: 5px;       
            box-shadow: 0 0 5px rgba(0,0,0,0.1);     
        }      

        .back-btn {       
            display: block;       
            text-align: center;       
            margin-top: 30px;     
        }      

        .back-btn a {       
            text-decoration: none;       
            color: white;       
            background-color: rgb(10, 53, 53);       
            padding: 10px 20px;       
            border-radius: 5px;       
            transition: 0.3s;     
        }      

        .back-btn a:hover {       
            background-color: #004f4f;     
        }   
    </style> 
</head> 
<body>  

<h2>Search Results</h2>  

<?php     
    if ($result->num_rows > 0) {         
        echo "<table>                 
                <tr>                     
                    <th>Name</th>                     
                    <th>Age</th>                     
                    <th>Gender</th>                     
                    <th>Blood Group</th>                     
                    <th>Organ</th>                     
                    <th>City</th>                     
                    <th>Email</th>                     
                    <th>Contact</th>                     
                    <th>Document</th> 
                </tr>";         
        while ($row = $result->fetch_assoc()) {             
            echo "<tr>                     
                    <td>{$row['name']}</td>                     
                    <td>{$row['age']}</td>                     
                    <td>{$row['gender']}</td>                     
                    <td>{$row['blood_group']}</td>                     
                    <td>{$row['organ']}</td>                     
                    <td>" . ucfirst($row['city']) . "</td>                     
                    <td>{$row['email']}</td>                     
                    <td>{$row['contact']}</td>";  
            
            // Display document link if available
            if (!empty($row['document_path'])) {
                $document_path = $row['document_path'];

                // Ensure the file is accessible (this assumes the path is relative)
                if (file_exists($document_path)) {
                    echo "<td><a href='$document_path' target='_blank'>View Document</a></td>";
                } else {
                    echo "<td>Document not found</td>";
                }
            } else {
                echo "<td>No Document</td>";
            }
            echo "</tr>";         
        }         
        echo "</table>";     
    } else {         
        echo "<p class='message'>No compatible donor found in <strong>" . ucfirst($city) . "</strong>. Please try again later.</p>";     
    }      

    echo "<div class='back-btn'><a href='request.html'>Back to Search</a></div>";      

    $stmt->close();     
    $conn->close(); 
} 
?> 
</body> 
</html>
