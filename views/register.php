<?php
if (!isset($conn)) {
    include(__DIR__ . "/../models/db.php");
}

$success_msg = "";
$error_msg = "";
$registered_data = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["name"] ?? $_POST["username"] ?? "");
    $user_id  = trim($_POST["id"] ?? $_POST["user_id"] ?? "");
    $gender   = trim($_POST["gender"] ?? "");
    $dob      = trim($_POST["dob"] ?? "");
    $age      = trim($_POST["age"] ?? "");

    if ($username === "" || $user_id === "" || $gender === "" || $dob === "" || $age === "") {
        $error_msg = "All fields are required.";
    } else {
        $c_user = mysqli_real_escape_string($conn, $username);
        $c_uid  = mysqli_real_escape_string($conn, $user_id);
        $c_gen  = mysqli_real_escape_string($conn, $gender);
        $c_dob  = mysqli_real_escape_string($conn, $dob);
        $c_age  = (int)$age;

        $sql = "INSERT INTO users (username, user_id, gender, dob, age)
                VALUES ('$c_user', '$c_uid', '$c_gen', '$c_dob', $c_age)";

        try {
            if (mysqli_query($conn, $sql)) {
                $success_msg = "Registration successful! Now you can login with your Name and ID.";
                $registered_data = [
                    "name" => $username,
                    "id" => $user_id,
                    "gender" => $gender,
                    "dob" => $dob,
                    "age" => $c_age
                ];
            } else {
                $error_msg = "Registration failed: " . mysqli_error($conn);
            }
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() == 1062) {
                $error_msg = "This User ID is already registered. Try another ID.";
            } else {
                $error_msg = "Registration failed: " . $e->getMessage();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Citizen Report - Register</title>
    <link rel="stylesheet" href="../views/style.css">
</head>
<body>
    <div class="header">
        <div>
            <h1><span class="all">C</span>itizen Report</h1>
            <p>A Citizen-Powered Public Issue Reporting Platform</p>
        </div>
        <div>
            <img src="../views/last.jpg" alt="Name">
        </div>
    </div>

    <div class="navigation">
        <a href="../index.php">Home</a>
        <a href="login.php">Login</a>
        <a href="register.php">Register</a>
        <a href="about.php">About</a>
    </div>

    <div class="section">
        <h2>Register</h2>

        <?php if ($success_msg !== "") { ?>
            <p style="color: #0b5e2e; font-weight: bold;"><?php echo htmlspecialchars($success_msg); ?></p>
        <?php } ?>

        <?php if ($error_msg !== "") { ?>
            <p style="color: #c0392b; font-weight: bold;"><?php echo htmlspecialchars($error_msg); ?></p>
        <?php } ?>

        <form method="post" action="">
            <label>Name:</label><br>
            <input type="text" name="name" id="name" placeholder="Enter Full Name" required>
            <br><br>

            <label>ID:</label><br>
            <input type="text" name="id" id="id" placeholder="Enter User ID" required>
            <br><br>

            <label>Gender:</label><br>
            <input type="radio" name="gender" value="Male" required> Male
            <input type="radio" name="gender" value="Female"> Female
            <input type="radio" name="gender" value="Other"> Other
            <br><br>

            <label>Date of Birth:</label><br>
            <input type="date" name="dob" id="dob" required>
            <br><br>

            <label>Age:</label><br>
            <input type="number" name="age" id="age" placeholder="Enter your Age" required>
            <br><br>

            <input type="submit" value="Register">
        </form>

        <div id="output" style="margin-top: 20px; padding: 15px; border: 1px solid #0b5e2e; display: none; background-color: #f4f9f6;"></div>
    </div>

    <div class="footer">
        <div>
            <p>Citizen Report | A Citizen-Powered Public Issue Reporting Platform</p>
        </div>
        <div>
            <p>© 2026 Citizen Report</p>
        </div>
    </div>

    <script>
        function showDetails(name, id, gender, dob, age) {
            var out = document.getElementById("output");
            out.style.display = "block";
            out.innerHTML =
                "<h3>Registration Details</h3>" +
                "<p><b>Name:</b> " + name + "</p>" +
                "<p><b>ID:</b> " + id + "</p>" +
                "<p><b>Gender:</b> " + gender + "</p>" +
                "<p><b>Date of Birth:</b> " + dob + "</p>" +
                "<p><b>Age:</b> " + age + "</p>";
        }

        <?php if ($registered_data !== null) { ?>
        showDetails(
            "<?php echo addslashes($registered_data['name']); ?>",
            "<?php echo addslashes($registered_data['id']); ?>",
            "<?php echo addslashes($registered_data['gender']); ?>",
            "<?php echo addslashes($registered_data['dob']); ?>",
            "<?php echo addslashes((string)$registered_data['age']); ?>"
        );
        <?php } ?>
    </script>
</body>
</html>
