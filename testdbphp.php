<!DOCTYPE html>
<html>
<head>
    <title>Northland Analytics PHP/MySQL Test Page</title>
</head>
<body>

<h1>Northland Analytics PHP/MySQL Test Page</h1>
<p>Database Records Found</p>

<?php
//this is the php object oriented style of creating a mysql connection
$conn = new mysqli('localhost', 'phpuser', 'abc123', 'employees');

//check for connection success
if ($conn->connect_error) {
        die("MySQL Connection Failed: " . $conn->connect_error);
}
echo "MySQL Connection Succeeded<br><br>";

//create the SQL select statement
$sql = "SELECT first_name, last_name, hire_date FROM employees WHERE last_name = 'Weedman'";

//put the resultset into a variable, again object oriented way of doing things
$result = $conn->query($sql);

//loop through the result set and display results
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo $row["first_name"] . " " . $row["last_name"] . " " . $row["hire_date"] . "<br>";
    }
} else {
    echo "0 results";
}

//close the connection
$conn->close();
?>

<br><br>
<p>For more information on connecting PHP to MySQL <a href="https://www.php.net/manual/en/book.mysqli.php" target="_blank">click here</a>.</p>

</body>
</html>
