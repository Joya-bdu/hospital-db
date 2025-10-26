<?php
// Database connection details
$servername = "localhost"; // Replace with your database host
$username = "root"; // Replace with your database username
$password = ""; // Replace with your database password
$dbname = "hospital"; // Replace with your database name

// Create a connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check the connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Query to fetch data from the ward table
$sql = "SELECT WardId, WardName, Description FROM ward";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ward Details</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
        }
        h1 {
            text-align: center;
            color: #333;
        }
        .button {
            background-color: #1E90FF;
            color: white;
            padding: 15px 30px;
            border-radius: 5px;
            display: inline-block;
            font-size: 18px;
            margin: 15px;
            text-decoration: none;
        }
        .button:hover {
            background-color: #4682B4;
        }
        .ward-table {
            width: 80%;
            margin: 0 auto;
            border-collapse: collapse;
        }
        .ward-table th, .ward-table td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: left;
        }
        .ward-table th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>

    <h1>Ward Details</h1>

    <!-- Ward Details Table -->
    <?php if ($result->num_rows > 0): ?>
        <table class="ward-table">
            <thead>
                <tr>
                    <th>Ward ID</th>
                    <th>Ward Name</th>
                    <th>Description</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['WardId']; ?></td>
                        <td><?php echo $row['WardName']; ?></td>
                        <td><?php echo $row['Description']; ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No ward data available.</p>
    <?php endif; ?>

    <!-- Back Button -->
    <div style="text-align: center;">
        <a href="index.html" class="button">Back to Home</a>
    </div>

</body>
</html>

<?php
// Close connection
$conn->close();
?>