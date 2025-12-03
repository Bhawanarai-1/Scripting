<?php
$people=array(
    array(
        "name"=>"Jennifer Kimber",
        "email"=>"abc@gmail.com",
        "city"=>"Seattle",
        "state"=>"Washington",
    ),
    array(
        "name"=>"Rodney Hitchers",
        "email"=>"def@gmail.com",
        "city"=>"Los Angeles",  
        "state"=>"California",
    ),
    array(
        "name"=>"Monica Geller",
        "email"=>"ghi@gmail.com",
        "city"=>"New York",
        "state"=>"New York",
    )
    );
for($i=0;$i<count($people);$i++){
    echo "Name: ".$people[$i]['name']."<br>";
    echo "Email: ".$people[$i]['email']."<br>";
    echo "City: ".$people[$i]['city']."<br>";
    echo "State: ".$people[$i]['state']."<br><br>";
}
?>