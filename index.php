<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "backend_lab";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM users";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>EXPERIMENT 11 - PHP Database Display</title>
    <link rel="stylesheet" href="style.css">   <!-- LINKED CSS -->
</head>
<body>

<div class="container">
    <h2>EXPERIMENT 11 – Users Data</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
        </tr>

        <?php
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>".$row["id"]."</td>
                        <td>".$row["name"]."</td>
                        <td>".$row["email"]."</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='3'>No records found</td></tr>";
        }

        $conn->close();
        ?>
    </table>
</div>

</body>
</html>
