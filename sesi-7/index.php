<?php
    $name = "John";
    $age = 30;
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Page</title>
    <!-- cdn bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <h1>Hello, <?php echo $name; ?>!</h1>
    <p>You are <?php echo $age; ?> years old.</p>
    <button class="btn btn-primary">Click Me</button>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>