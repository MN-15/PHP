<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "5tia";

// Create connection
$conn = mysqli_connect($servername, $username, $password, $database);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
echo "Connected successfully<br>";

// Select database
if (mysqli_select_db($conn, $database)) {
    echo "Database $database selected<br>";
} else {
    die("Error selecting database: " . mysqli_error($conn));
}

// Pobranie danych z tabeli Uczniowie
$sql = "SELECT id, imie, nazwisko FROM uczniowie";
$result = mysqli_query($conn, $sql);

// Wyświetlenie wyników
if (mysqli_num_rows($result) > 0) {
    echo "<table border='1' cellpadding='5'>";
    while ($row = mysqli_fetch_row($result)) {
        echo "<tr>
                <td>{$row[0]}</td>
                <td>{$row[1]}</td>
                <td>{$row[2]}</td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "0 results";
}

mysqli_close($conn);
?>
