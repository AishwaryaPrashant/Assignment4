<!-- 2.Create a feedback form with fields: name, rating (1–5), and comment.

On submission:

Show the submitted data.
Use $_SERVER['REQUEST_METHOD'] to check if the form was posted. -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback Form</title>
</head>
<body>
    <h1>Feedback Form</h1>
    <?php
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        // Retrieve and sanitize form data
        $name = htmlspecialchars($_POST['name']);
        $rating = htmlspecialchars($_POST['rating']);
        $comment = htmlspecialchars($_POST['comment']);

        // Display submitted data
        echo "<h2>Submitted Feedback</h2>";
        echo "<p><strong>Name:</strong> $name</p>";
        echo "<p><strong>Rating:</strong> $rating</p>";
        echo "<p><strong>Comment:</strong> $comment</p>";
    } else {
    ?>
    <form method="post" action="">
        <label for="name">Name:</label><br>
        <input type="text" id="name" name="name" required><br><br>

        <label for="rating">Rating (1-5):</label><br>
        <select id="rating" name="rating" required>
            <option value="1">1</option>
            <option value="2">2</option>
            <option value="3">3</option>
            <option value="4">4</option>
            <option value="5">5</option>
        </select><br><br>

        <label for="comment">Comment:</label><br>
        <textarea id="comment" name="comment" rows="4" cols="50" required></textarea><br><br>

        <input type="submit" value="Submit Feedback">
    </form>
    <?php
    }
    ?>
</body>
</html>

