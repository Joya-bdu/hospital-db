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

// Query to fetch data from the room table
$sql = "SELECT RoomId, WardId, RoomNumber FROM room";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Room Details</title>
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
        .room-table {
            width: 80%;
            margin: 0 auto;
            border-collapse: collapse;
        }
        .room-table th, .room-table td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: left;
        }
        .room-table th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>

    <h1>Room Details:</h1>

    <!-- Room Details Table -->
    <?php if ($result->num_rows > 0): ?>
        <table class="room-table">
            <thead>
                <tr>
                    <th>Room ID</th>
                    <th>Ward ID</th>
                    <th>Room Number</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['RoomId']; ?></td>
                        <td><?php echo $row['WardId']; ?></td>
                        <td><?php echo $row['RoomNumber']; ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No room data available.</p>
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