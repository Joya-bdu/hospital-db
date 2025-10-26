<?php
// Database connection
$servername = "127.0.0.1";
$username = "root";
$password = "";
$dbname = "hospital";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Variables for output
$prescriptions = [];
$history = [];
$message = "";

// Handle POST request for prescriptions
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['view_prescriptions'])) {
    $sql = "SELECT * FROM perscription";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $prescriptions[] = $row;
        }
    } else {
        $message = "No prescription records found.";
    }
}

// Handle POST request for prescription history
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['view_history'])) {
    $sql = "SELECT ph.*, p.Name 
            FROM perscriptionhistory ph 
            LEFT JOIN perscription p 
            ON ph.PerscriptionId = p.PerscriptionId";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $history[] = $row;
        }
    } else {
        $message = "No prescription history records found.";
    }
}

// Search for prescriptions
if ($_SERVER["REQUEST_METHOD"] === "GET" && isset($_GET['search'])) {
    $name = $conn->real_escape_string($_GET['name']);
    $sql = "SELECT * FROM perscription WHERE Name LIKE '%$name%'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $prescriptions[] = $row;
        }
    } else {
        $message = "No results found for '$name'.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prescription Management</title>
    <style>
        body {
            background-color: #f4f4f4;
            font-family: Arial, sans-serif;
            text-align: center;
            padding: 20px;
        }

        h1 {
            color: #333;
        }

        .container {
            margin-top: 30px;
        }

        .button {
            background-color: #1E90FF;
            color: white;
            padding: 15px 30px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            margin: 10px;
        }

        .button:hover {
            background-color: #4682B4;
        }

        .back-home {
            background-color: #FF6347;
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            margin: 15px;
            display: inline-block;
        }

        table {
            border-collapse: collapse;
            width: 90%;
            margin: 20px auto;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: left;
        }

        th {
            background-color: #f4f4f4;
        }
    </style>
</head>
<body>
    <h1>Prescription Management</h1>
    <div class="container">
        <!-- Buttons to view prescriptions and history -->
        <form action="prescription_page.php" method="POST">
            <input type="submit" name="view_prescriptions" value="View All Prescriptions" class="button">
            <input type="submit" name="view_history" value="View Prescription History" class="button">
        </form>

        <!-- Search prescription form -->
        <form action="prescription_page.php" method="GET" style="margin-top: 20px;">
            <input type="text" name="name" placeholder="Enter Prescription Name" required>
            <input type="submit" name="search" value="Search Prescription">
        </form>
    </div>

    <!-- Display tables or messages -->
    <div class="table-container">
        <?php if (!empty($prescriptions)): ?>
            <table>
                <tr>
                    <th>Prescription ID</th>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Side Effects</th>
                </tr>
                <?php foreach ($prescriptions as $prescription): ?>
                    <tr>
                        <td><?= htmlspecialchars($prescription['PerscriptionId']) ?></td>
                        <td><?= htmlspecialchars($prescription['Name']) ?></td>
                        <td><?= htmlspecialchars($prescription['Description']) ?></td>
                        <td><?= htmlspecialchars($prescription['SideEffects']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php elseif (!empty($history)): ?>
            <table>
                <tr>
                    <th>Patient ID</th>
                    <th>Prescription Name</th>
                    <th>Date Prescribed</th>
                    <th>Dosage</th>
                    <th>Frequency</th>
                </tr>
                <?php foreach ($history as $record): ?>
                    <tr>
                        <td><?= htmlspecialchars($record['PatientId']) ?></td>
                        <td><?= htmlspecialchars($record['Name']) ?></td>
                        <td><?= htmlspecialchars($record['DatePerscribed']) ?></td>
                        <td><?= htmlspecialchars($record['Dosage']) ?></td>
                        <td><?= htmlspecialchars($record['Frequency']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php elseif ($message): ?>
            <p><?= htmlspecialchars($message) ?></p>
        <?php endif; ?>
    </div>

    <!-- Back and Home Buttons -->
    
    <a href="javascript:history.back()" class="back-home">Back</a>
    <a href="index.html" class="home-button">Home</a>

</body>
</html>
<?php $conn->close(); ?>