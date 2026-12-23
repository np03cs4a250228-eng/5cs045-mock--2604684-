<?php

require 'connect.php';

// Insert new pet
if (isset($_POST['submit'])) {

    $petName = $_POST['petName'];
    $species = $_POST['species'];

    $stmt = $pdo->prepare(
        "INSERT INTO exam_pets (petName, species) VALUES (:petName, :species)"
    );

    $stmt->execute([
        ':petName' => $petName,
        ':species' => $species
    ]);

    header("Location: index.php");
    exit;
}

// Read all pets
$stmt = $pdo->query("SELECT * FROM exam_pets");

$pets = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Pet Management</title>


    <style>
        body {
            font-family: Arial;
            margin: 20px;
            background-color: #f2f2f2;
        }

        .card {
            background-color: white;
            padding: 15px;
            margin: 10px;
            border: 1px solid black;
        }
    </style>

</head>

<body>

    <h1>Pet Management System</h1>

    <h2>Add New Pet</h2>

    <form method="POST">

        <label>Pet Name:</label>
        <input type="text" name="petName" required>

        <br><br>

        <label>Species:</label>
        <input type="text" name="species" required>

        <br><br>

        <button type="submit" name="submit">Add Pet</button>

    </form>

    <h2>All Pets</h2>

    <?php foreach ($pets as $pet): ?>

        <div class="card">

            <p>
                <strong>Pet ID:</strong>
                <?php echo htmlspecialchars($pet['petID']); ?>
            </p>

            <p>
                <strong>Pet Name:</strong>
                <?php echo htmlspecialchars($pet['petName']); ?>
            </p>

            <p>
                <strong>Species:</strong>
                <?php echo htmlspecialchars($pet['species']); ?>
            </p>

        </div>

    <?php endforeach; ?>

</body>
</html>