<!-- 5.Design a pizza order form that remembers the user’s choices (preserve input) after form submission.

Task:


Inputs:

Size (radio): Small, Medium, Large

Toppings (checkboxes): Cheese, Mushroom, Onion, Olive

Crust Type (dropdown): Thin, Regular, Thick

Validate that size and at least one topping are selected.

If validation fails, show errors and preserve previously selected options. -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pizza Order Form</title>
    <style>
        .error { color: red; }
    </style>
</head>
<body>
    <h1>Pizza Order Form</h1>
    <?php
    $size = isset($_POST['size']) ? $_POST['size'] : '';
    $toppings = isset($_POST['toppings']) ? $_POST['toppings'] : [];
    $crust = isset($_POST['crust']) ? $_POST['crust'] : '';
    $errors = [];

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        // Validation
        if (empty($size)) {
            $errors[] = "Please select a pizza size.";
        }
        if (empty($toppings)) {
            $errors[] = "Please select at least one topping.";
        }

        if (empty($errors)) {
            // Display order summary
            echo "<h2>Your Pizza Order</h2>";
            echo "<p><strong>Size:</strong> " . htmlspecialchars($size) . "</p>";
            echo "<p><strong>Toppings:</strong> " . htmlspecialchars(implode(", ", $toppings)) . "</p>";
            echo "<p><strong>Crust Type:</strong> " . htmlspecialchars($crust) . "</p>";
            exit;
        }
    }

    // Display errors if any
    if (!empty($errors)) {
        echo '<div class="error"><ul>';
        foreach ($errors as $error) {
            echo "<li>" . htmlspecialchars($error) . "</li>";
        }
        echo '</ul></div>';
    }
    ?>

    <form method="post" action="">
        <label>Size:</label><br>
        <input type="radio" name="size" value="Small" <?php if ($size == 'Small') echo 'checked'; ?>> Small<br>
        <input type="radio" name="size" value="Medium" <?php if ($size == 'Medium') echo 'checked'; ?>> Medium<br>
        <input type="radio" name="size" value="Large" <?php if ($size == 'Large') echo 'checked'; ?>> Large<br><br>

        <label>Toppings:</label><br>
        <input type="checkbox" name="toppings[]" value="Cheese" <?php if (in_array('Cheese', $toppings)) echo 'checked'; ?>> Cheese<br>
        <input type="checkbox" name="toppings[]" value="Mushroom" <?php if (in_array('Mushroom', $toppings)) echo 'checked'; ?>> Mushroom<br>
        <input type="checkbox" name="toppings[]" value="Onion" <?php if (in_array('Onion', $toppings)) echo 'checked'; ?>> Onion<br>
        <input type="checkbox" name="toppings[]" value="Olive" <?php if (in_array('Olive', $toppings)) echo 'checked'; ?>> Olive<br><br>
        <label for="crust">Crust Type:</label><br>
        <select id="crust" name="crust">
            <option value="Thin" <?php if ($crust == 'Thin') echo 'selected'; ?>>Thin</option>
            <option value="Regular" <?php if ($crust == 'Regular') echo 'selected'; ?>>Regular</option>
            <option value="Thick" <?php if ($crust == 'Thick') echo 'selected'; ?>>Thick</option>
        </select><br><br>
        <input type="submit" value="Place Order">
    </form>
</body>
</html>

