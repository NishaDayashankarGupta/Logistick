<?php

if ($_SERVER["REQUEST_METHOD"] == 'POST') {

    $servername = "localhost";
    $username = "root";
    $password = "";             // Your database passward
    $dbname = "logistickdata"; // Your database name

    // Create connection
    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_error) {
        die("Connection failed.");
    }

    // Get all values
    $shipping = $_POST['shipping'];
    $departurec = $_POST['departurec'];
    $departured = $_POST['departured'];
    $departuret = $_POST['departuret'];
    $arrivalc = $_POST['arrivalc'];
    $arrivald = $_POST['arrivald'];
    $arrivalt = $_POST['arrivalt'];
    $date = $_POST['date'];
    $product = $_POST['product'];
    $cpacked = $_POST['cpacked'];
    $incoterms = $_POST['incoterms'];
    $quantity = $_POST['quantity'];
    $weight = $_POST['weight'];
    $kilos = $_POST['kilos'];
    $length = $_POST['length'];
    $width = $_POST['width'];
    $height = $_POST['height'];
    $cms = $_POST['cms'];
    // $stackable = $_POST['stackable'];
    // $hazardous= $_POST['hazardous'];
    // $insurance = $_POST['insurance'];
    $notes = $_POST['notes'];

    // for checkbox value

    $stackable= isset($_POST['stackable']) ? $_POST['stackable'] :'No';
    $hazardous= isset($_POST['hazardous']) ? $_POST['hazardous'] :'No';
    $insurance = isset($_POST['insurance']) ? $_POST['insurance']:'No';

    // check if fields are empty

// if (empty($shipping) || empty($departurec) || empty($departured) || empty($departuret) ||
//     empty($arrivalc) || empty($arrivald) || empty($arrivalt) || empty($date) ||
//     empty($product) || empty($cpacked) || empty($incoterms) || empty($quantity) ||
//     empty($weight) || empty($kilos) || empty($length) || empty($width) ||
//     empty($height) || empty($cms)) {
    
//     echo 'Please go back and fill all the fields or data it is mandatory.';

//     exit;
// }


    // Insert query || cms=  dimension_unit ||  kilos=  weight_unit
    $sql = "INSERT INTO logistick (
        shipping, departurec, departured, departuret, 
        arrivalc, arrivald, arrivalt, date, 
        product, cpacked, incoterms, quantity, weight, kilos, 
        length, width, height, cms,stackable,hazardous,insurance, notes
    ) VALUES (
        '$shipping', '$departurec', '$departured', '$departuret', 
        '$arrivalc', '$arrivald', '$arrivalt', '$date', 
        '$product', '$cpacked', '$incoterms', '$quantity', '$weight', '$kilos', 
        '$length', '$width', '$height', '$cms','$stackable','$hazardous','$insurance', '$notes'
    )";

    if ($conn->query($sql) === true) {
        // to Send mail
        $to = "info.nexusservices001@gmail.com";
        $subject = "New Quote Request";
        $email_message = "Shipping Mode: $shipping\nDeparture: $departurec, $departured ,$departuret\nArrival: $arrivalc, $arrivald ,$arrivalt\nArrival Date: $date\nProduct: $product\nPacked: $cpacked\nIncoterms: $incoterms\nQuantity: $quantity\nWeight: $weight $kilos\nDimensions: $length x $width x $height $cms\nAdditional Items: $stackable,$hazardous,$insurance\nNotes: $notes";
        $headers = "From: info.nexusservices001@gmail.com";

        if (mail($to, $subject, $email_message, $headers)) {
            header("Location:thankYouPage.html");
            exit;
        } else {
            echo "Email failed to send.";
        }
    } else {
        echo "Error saving to database.";
    }

    $conn->close();
}
?>