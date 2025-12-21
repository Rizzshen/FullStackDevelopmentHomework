<?PHP include "includes/header.php" ?>
    <?php 
        $content = file_get_contents("students.txt");

    $lines = explode(PHP_EOL, trim($content));

    foreach ($lines as $line) {
        list($name, $email, $skills) = explode("|", $line);
        $skillsArray = explode(",", $skills);

        echo "<h3>$name</h3>";
        echo "<p>Email: $email</p>";
        echo "<ul>";

        foreach ($skillsArray as $skill) {
            echo "<li>$skill</li>";
        }

        echo "</ul><hr>";}
    ?>
<?php include "includes/Footer.php" ?>