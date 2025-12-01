<!-- 3.Build a PHP script that shows:

The client’s IP address ($_SERVER['REMOTE_ADDR'])
The browser and OS ($_SERVER['HTTP_USER_AGENT'])
The server name ($_SERVER['SERVER_NAME']) -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Server and Client Info</title>
</head>
<body>
    <h1>Server and Client Information</h1>
    <p><strong>Client's IP Address:</strong> <?php echo htmlspecialchars($_SERVER['REMOTE_ADDR']); ?></p>
    <p><strong>Browser and Operating System:</strong> <?php echo htmlspecialchars($_SERVER['HTTP_USER_AGENT']); ?></p>
    <p><strong>Server Name:</strong> <?php echo htmlspecialchars($_SERVER['SERVER_NAME']); ?></p>
</body>
</html>
