
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Navigacija</title>
</head>
<body>

<?php
$nav = [
    "Glavna" => "#",
    "O nama" => "#",
    "Kontakt" => "#"
];

foreach ($nav as $naziv => $link) {
    echo "<a href='$link'>$naziv</a> ";
}
?>

</body>
</html>
