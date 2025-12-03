<?php
$person = array(
    array(
        "name" => "Bhawana Rai",
        "age" => 20
    ),
    array(
        "name" => "Bibisha Bhandari",
        "age" => 20
    )
);

for ($i = 0; $i < count($person); $i++) {
    echo "Name: " . $person[$i]['name'] . "<br>";
    echo "Age: " . $person[$i]['age'] . "<br><br>";
}
?>
