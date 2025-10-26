<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "hospital");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch treatment data
$treatmentQuery = "SELECT t.TreatmentId, t.PatientId, t.CurrentCondition, t.TreatmentDate, td.TreatmentName, td.Description, td.Price
                   FROM treatment t
                   JOIN treatmentdetails td ON t.TreatmentDetailsId = td.TreatmentDetailsId";

$treatmentResult = $conn->query($treatmentQuery);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Treatment Details</title>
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
        .treatment-table {
            width: 80%;
            margin: 0 auto;
            border-collapse: collapse;
        }
        .treatment-table th, .treatment-table td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: left;
        }
        .treatment-table th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>

    <h1>Treatment and Treatment Details</h1>

    <!-- Treatment Table -->
    <?php if ($treatmentResult->num_rows > 0): ?>
        <table class="treatment-table">
            <thead>
                <tr>
                    <th>Treatment ID</th>
                    <th>Patient ID</th>
                    <th>Treatment Name</th>
                    <th>Description</th>
                    <th>Current Condition</th>
                    <th>Treatment Date</th>
                    <th>Price</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $treatmentResult->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['TreatmentId']; ?></td>
                        <td><?php echo $row['PatientId']; ?></td>
                        <td><?php echo $row['TreatmentName']; ?></td>
                        <td><?php echo $row['Description']; ?></td>
                        <td><?php echo $row['CurrentCondition']; ?></td>
                        <td><?php echo date('Y-m-d H:i', strtotime($row['TreatmentDate'])); ?></td>
                        <td>$<?php echo number_format($row['Price'], 2); ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No treatment data available.</p>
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