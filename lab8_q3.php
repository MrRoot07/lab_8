<?php
function calculateArea($width, $length){
    return $width * $length;
}

$area = calculateArea(4, 4); // مثال نفس الصورة
?>

<!DOCTYPE html>
<html>
<head>
    <title>Lab 6 Q3</title>
</head>
<body>

<p><b>The area of a rectangle with a width of 4 and 4 is <?php echo $area; ?></b></p>

</body>
</html>