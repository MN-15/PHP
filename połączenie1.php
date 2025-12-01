<?php
$servername = "localhost";
$username = "root";
$password = "";

$conn = new mysqli($servername, $username, $password);

if ($conn->connect_error) {
9    die("Błąd połączenia: " . $conn->connect_error);
}

$sql = "CREATE DATABASE IF NOT EXISTS szkola";
if ($conn->query($sql) === TRUE) {
    echo "Baza danych 'szkola' została utworzona<br>";
} else {
    echo "Błąd tworzenia bazy: " . $conn->error;
}

$conn->close();
?>
