<?php
if(session_status() == PHP_SESSION_NONE){
    session_start();
}
// باقي كود الاتصال بالداتابيس
$conn = new mysqli("localhost","root","","phone_store");
if($conn->connect_error) die("Connection failed: ".$conn->connect_error);
