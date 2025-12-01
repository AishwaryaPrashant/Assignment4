<!-- 1.Design a menu page (menu.php) with 3 links:

?page=home
?page=about
?page=contact
Using $_GET['page'], display the respective content dynamically (without multiple files). -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Page</title>
</head>
<body>
    <h1>Menu Page</h1>
    <nav>
        <a href="?page=home">Home</a> |
        <a href="?page=about">About</a> |
        <a href="?page=contact">Contact</a>
    </nav>
    <hr>
    <div>
        <?php
        if (isset($_GET['page'])) {
            $page = $_GET['page'];
            switch ($page) {
                case 'home':
                    echo "<h2>Welcome to the Home Page</h2>";
                    echo "<p>This is the home page content.</p>";
                    break;
                case 'about':
                    echo "<h2>About Us</h2>";
                    echo "<p>This is some information about us.</p>";
                    break;
                case 'contact':
                    echo "<h2>Contact Us</h2>";
                    echo "<p>This is how you can contact us.</p>";
                    break;
                default:
                    echo "<h2>Page Not Found</h2>";
                    echo "<p>The page you are looking for does not exist.</p>";
                    break;
            }
        } else {
            echo "<h2>Welcome!</h2>";
            echo "<p>Please select a page from the menu above.</p>";
        }
        ?>
    </div>
</body>
</html>
