<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2 class="mb-4">Edit Student Record</h2>
    <?php
    include 'db_connect.php';
    $name_err = $email_err = $age_err = "";

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $id = $_POST["id"];

        if (empty(trim($_POST["name"]))) {
            $name_err = "Please enter a name.";
        } else {
            $name = trim($_POST["name"]);
        }

        if (empty(trim($_POST["email"]))) {
            $email_err = "Please enter an email.";
        } elseif (!filter_var(trim($_POST["email"]), FILTER_VALIDATE_EMAIL)) {
            $email_err = "Invalid email format.";
        } else {
            $email = trim($_POST["email"]);
        }

        if (empty(trim($_POST["age"]))) {
            $age_err = "Please enter an age.";
        } elseif (!is_numeric(trim($_POST["age"]))) {
            $age_err = "Age must be a number.";
        } else {
            $age = trim($_POST["age"]);
        }

        if (empty($name_err) && empty($email_err) && empty($age_err)) {
            $sql = "UPDATE students SET name='$name', email='$email', age='$age' WHERE id=$id";
            if ($conn->query($sql) === TRUE) {
                echo "<div class='alert alert-success'>Record updated successfully.</div>";
            } else {
                echo "<div class='alert alert-danger'>Error updating record: " . $conn->error . "</div>";
            }
        }
    } else {
        $id = $_GET["id"];
        $sql = "SELECT name, email, age FROM students WHERE id=$id";
        $result = $conn->query($sql);
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $name = $row["name"];
            $email = $row["email"];
            $age = $row["age"];
        } else {
            echo "<div class='alert alert-warning'>No record found with that ID.</div>";
        }
    }
    $conn->close();
    ?>
    <form action="update.php" method="post">
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($id); ?>">
        <div class="mb-3">
            <label for="name" class="form-label">Name</label>
            <input type="text" name="name" class="form-control <?php echo (!empty($name_err)) ? 'is-invalid' : ''; ?>" value="<?php echo isset($name) ? htmlspecialchars($name) : ''; ?>">
            <div class="invalid-feedback"><?php echo $name_err; ?></div>
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="text" name="email" class="form-control <?php echo (!empty($email_err)) ? 'is-invalid' : ''; ?>" value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>">
            <div class="invalid-feedback"><?php echo $email_err; ?></div>
        </div>
        <div class="mb-3">
            <label for="age" class="form-label">Age</label>
            <input type="text" name="age" class="form-control <?php echo (!empty($age_err)) ? 'is-invalid' : ''; ?>" value="<?php echo isset($age) ? htmlspecialchars($age) : ''; ?>">
            <div class="invalid-feedback"><?php echo $age_err; ?></div>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="select.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>
</body>
</html>