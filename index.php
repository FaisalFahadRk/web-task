<?php
include "config.php";
if (isset($_POST["name"]) && isset($_POST["age"])) {

    $name = $_POST["name"];
    $age = $_POST["age"];

    $sql = "INSERT INTO users (name, age, status)
            VALUES ('$name', '$age', 0)";

    mysqli_query($conn, $sql);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Web Task</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<form action="" method="POST">

    <input type="text" name="name" placeholder="Name" required>

    <input type="number" name="age" placeholder="Age" required>

    <button type="submit">Submit</button>

</form>
<table border="1" cellpadding="10" cellspacing="0" style="margin:30px auto;">

    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Age</th>
        <th>Status</th>
        <th>Action</th>
    </tr>

    <?php

    $sql = "SELECT * FROM users";

    $result = mysqli_query($conn, $sql);

    while($row = mysqli_fetch_assoc($result))
    {

    ?>

    <tr>

        <td><?php echo $row["id"]; ?></td>

        <td><?php echo $row["name"]; ?></td>

        <td><?php echo $row["age"]; ?></td>

        <td><?php echo $row["status"]; ?></td>
        <td>

    <a href="toggle.php?id=<?php echo $row["id"]; ?>">

        <button>Toggle</button>

    </a>

</td>

    </tr>

    <?php

    }

    ?>

</table>
</body>
</html>