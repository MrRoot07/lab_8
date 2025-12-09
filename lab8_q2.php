<?php
$students = [
    [
        'name' => 'Muaadh',
        'program' => 'BIS',
        'age' => 23
    ],
    [
        'name' => 'Nasser',
        'program' => 'BIP',
        'age' => 20
    ],
    [
        'name' => 'Ali',
        'program' => 'BIT',
        'age' => 21
    ]
];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Lab 6 Q2</title>
</head>
<body>

<table border="1" cellpadding="5">
    <tr>
        <th>Name</th>
        <th>Program</th>
        <th>Age</th>
    </tr>

    <?php
    foreach($students as $student){
        echo "
        <tr>
            <td>{$student['name']}</td>
            <td>{$student['program']}</td>
            <td>{$student['age']}</td>
        </tr>
        ";
    }
    ?>

</table>

</body>
</html>