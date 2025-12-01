<!-- 6. Create a Secure Registration Form File: register.php

Requirements:

Form Fields:

Full Name (text), Username (text), Email (email), Password (password), Confirm Password (password), Age (number), Submit button

Validation Rules:

Full Name: Required, Minimum 3 characters, Only letters and spaces allowed
Username: Required, 5-15 characters only, Alphanumeric only (a-z, A-Z, 0-9, underscore)
Pattern: /^[a-zA-Z0-9_]{5,15}$/
Email: Required, Valid email format, Must not contain spaces
Password: Required, Minimum 8 characters, Must contain at least one uppercase letter, Must contain at least one lowercase letter, Must contain at least one number, Pattern: /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/
Confirm Password: Must match password exactly
Age: Required, Must be numeric, Between 18 and 100
Sanitization:

Use htmlspecialchars() for text fields
Use filter_var() for email
Use trim() to remove extra spaces
Display:

Show specific error for each field
Preserve all field values except passwords
On success, show registration summary
Display password strength indicator (Weak/Medium/Strong) based on validation
Show output for the success and error cases. -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form</title>
    <style>
        .error { color: red; }
        .strength { font-weight: bold; }
    </style>
</head>
<body>
    <h1>Registration Form</h1>
    <?php
    $fullName = isset($_POST['fullName']) ? trim($_POST['fullName']) : '';
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $age = isset($_POST['age']) ? trim($_POST['age']) : '';
    $errors = [];
    $passwordStrength = '';

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        // Full Name Validation
        if (empty($fullName)) {
            $errors['fullName'] = "Full Name is required.";
        } elseif (strlen($fullName) < 3 || !preg_match("/^[a-zA-Z\s]+$/", $fullName)) {
            $errors['fullName'] = "Full Name must be at least 3 characters and contain only letters and spaces.";
        }

        // Username Validation
        if (empty($username)) {
            $errors['username'] = "Username is required.";
        } elseif (!preg_match("/^[a-zA-Z0-9_]{5,15}$/", $username)) {
            $errors['username'] = "Username must be 5-15 characters long and alphanumeric only.";
        }

        // Email Validation
        if (empty($email)) {
            $errors['email'] = "Email is required.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || preg_match("/\s/", $email)) {
            $errors['email'] = "Please enter a valid email address without spaces.";
        }

        // Password Validation
        if (empty($_POST['password'])) {
            $errors['password'] = "Password is required.";
        } else {
            $password = $_POST['password'];
            if (!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/", $password)) {
                $errors['password'] = "Password must be at least 8 characters long, contain at least one uppercase letter, one lowercase letter, and one number.";
            } else {
                // Password Strength Indicator
                if (strlen($password) >= 12) {
                    $passwordStrength = 'Strong';
                } elseif (strlen($password) >= 8) {
                    $passwordStrength = 'Medium';
                } else {
                    $passwordStrength = 'Weak';
                }
            }
        }
        // Confirm Password Validation
        if (empty($_POST['confirmPassword'])) {
            $errors['confirmPassword'] = "Please confirm your password.";
        } elseif ($_POST['confirmPassword'] !== $_POST['password']) {
            $errors['confirmPassword'] = "Passwords do not match.";
        }
        // Age Validation
        if (empty($age)) {
            $errors['age'] = "Age is required.";
        } elseif (!is_numeric($age) || $age < 18 || $age > 100) {
            $errors['age'] = "Age must be a number between 18 and 100.";
        }
        // If no errors, display registration summary
        if (empty($errors)) {
            echo "<h2>Registration Successful!</h2>";
            echo "<p><strong>Full Name:</strong> " . htmlspecialchars($fullName) . "</p>";
            echo "<p><strong>Username:</strong> " . htmlspecialchars($username) . "</p>";
            echo "<p><strong>Email:</strong> " . htmlspecialchars($email) . "</p>";
            echo "<p><strong>Age:</strong> " . htmlspecialchars($age) . "</p>";
            echo "<p><strong>Password Strength:</strong> <span class='strength'>$passwordStrength</span></p>";
            exit;
        }
    }
    ?>
    <form method="post" action="">
        <label for="fullName">Full Name:</label><br>
        <input type="text" id="fullName" name="fullName" value="<?php echo htmlspecialchars($fullName); ?>" required>
        <?php if (isset($errors['fullName'])) echo '<div class="error">' . htmlspecialchars($errors['fullName']) . '</div>'; ?>
        <br><br>

        <label for="username">Username:</label><br>
        <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($username); ?>" required>
        <?php if (isset($errors['username'])) echo '<div class="error">' . htmlspecialchars($errors['username']) . '</div>'; ?>
        <br><br>

        <label for="email">Email:</label><br>
        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>
        <?php if (isset($errors['email'])) echo '<div class="error">' . htmlspecialchars($errors['email']) . '</div>'; ?>
        <br><br>

        <label for="password">Password:</label><br>
        <input type="password" id="password" name="password" required>
        <?php if (isset($errors['password'])) echo '<div class="error">' . htmlspecialchars($errors['password']) . '</div>'; ?>
        <br><br>

        <label for="confirmPassword">Confirm Password:</label><br>
        <input type="password" id="confirmPassword" name="confirmPassword" required>
        <?php if (isset($errors['confirmPassword'])) echo '<div class="error">' . htmlspecialchars($errors['confirmPassword']) . '</div>'; ?>
        <br><br>

        <label for="age">Age:</label><br>
        <input type="number" id="age" name="age" value="<?php echo htmlspecialchars($age); ?>" required>
        <?php if (isset($errors['age'])) echo '<div class="error">' . htmlspecialchars($errors['age']) . '</div>'; ?>
        <br><br>

        <input type="submit" value="Register">
    </form>
</body>
</html>
