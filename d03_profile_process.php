<?php
//neu btOK da duoc click thi server moi xu ly du lieu nhap tu form 
if(isset($_REQUEST["btOK"])) {
    $name = cleanData($_REQUEST["name"]);
    $email = cleanData($_REQUEST["email"]);
    $dob = cleanData($_REQUEST["dob"]);
    $pob = cleanData($_REQUEST["pob"]);
    $gender = cleanData($_REQUEST["gender"]);
    $hobbies = isset($_REQUEST["hobbies"]) ? $_REQUEST["hobbies"] : [];

    echo "<h3>Profile Information</h3>";
    echo "Name: " . $name . "<br>";
    echo "Email: " . $email . "<br>";
    echo "Date of Birth: " . $dob . "<br>";
    echo "Place of Birth: " . $pob . "<br>";
    echo "Gender: " . $gender . "<br>";
    echo "Hobbies: " . implode(", ", $hobbies) . "<br>";

}

function cleanData($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}   

?>