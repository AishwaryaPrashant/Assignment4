<!-- 4.Create a PHP page called student_registration.php that contains the following form:

Form Requirements:

Full Name – (Text field)
Gender – (Radio buttons: Male, Female, Other)
Hobbies – (Checkboxes: Reading, Sports, Music, Traveling)
Country – (Single-select dropdown: Nepal, India, USA, UK)
Subjects – (Multi-select list: PHP, Java, Database, Networking, AI)
Submit button – Submits data to the same page.
Expected Functionality:

When the form is submitted:

The PHP script should:
Retrieve all user inputs using $_POST.
Handle multiple selections from checkboxes and the multi-select list.
Display all the submitted information neatly formatted below the form
      Expected Output:

          Student Registration Details

          Full Name:  Sita Sharma

          Gender:     Female

          Hobbies:    Reading, Music

          Country:    Nepal

          Subjects:   PHP, Database, AI -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration Form</title>
    <style>
        .result { margin-top: 20px; }
    </style>
</head>
<body>
    <h1>Student Registration Form</h1>
    <form method="post" action="">
        <label for="fullname">Full Name:</label><br>
        <input type="text" id="fullname" name="fullname" required><br><br>
        <label>Gender:</label><br>
        <input type="radio" name="gender" value="Male" required>    Male<br>
        <input type="radio" name="gender" value="Female" required>      Female<br>
        <input type="radio" name="  gender" value="Other" required>       Other<br><br>
        <label>Hobbies:</label><br>         
        <input type="checkbox" name="hobbies[]" value="Reading">   Reading<br>
        <input type="checkbox" name="hobbies[]" value="Sports">     Sports<br>
        <input type="checkbox" name="hobbies[]" value="Music">      Music<br>
        <input type="checkbox" name="hobbies[]" value="Traveling">  Traveling<br><br>
        <label for="country">Country:</label><br>
        <select id="country" name="country" required>
            <option value="Nepal">Nepal</option>
            <option value="India">India</option>
            <option value="USA">USA</option>
            <option value="UK">UK</option>
        </select><br><br>
        <label for="subjects">Subjects:</label><br>
        <select id="subjects" name="subjects[]" multiple size="5" required>
            <option value="PHP">PHP</option>
            <option value="Java">Java</option>
            <option value="Database">Database</option>
            <option value="Networking">Networking</option>
            <option value="AI">AI</option>
        </select><br><br>
        <input type="submit" value="Submit">
    </form>
    <?php
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $fullName = htmlspecialchars($_POST['fullname']);
        $gender = htmlspecialchars($_POST['gender']);
        $hobbies = isset($_POST['hobbies']) ? array_map('htmlspecialchars', $_POST['hobbies']) : [];
        $country = htmlspecialchars($_POST['country']); 
        $subjects = isset($_POST['subjects']) ? array_map('htmlspecialchars', $_POST['subjects']) : []; 
        echo '<div class="result">';
        echo '<h2>Student Registration Details</h2>';
        echo '<p><strong>Full Name:</strong> ' . $fullName . '</p>';
        echo '<p><strong>Gender:</strong> ' . $gender . '</p>';
        echo '<p><strong>Hobbies:</strong> ' . (!empty($hobbies) ? implode(", ", $hobbies) : 'None') . '</p>';
        echo '<p><strong>Country:</strong> ' . $country . '</p>';
        echo '<p><strong>Subjects:</strong> ' . (!empty($subjects) ? implode(", ", $subjects) : 'None') . '</p>';
        echo '</div>';
    }
    ?>
</body>
</html> 
