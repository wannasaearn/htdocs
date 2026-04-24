<?php
$host = "127.0.0.1";
$dbuser = "root";
$dbpass = "";
$dbname = "is222";

$connect = mysqli_connect($host,$dbuser,$dbpass,$dbname,'3306');
if($connect){
	echo "Connect Success";
}else{
	echo "Connect Failed";
}
echo "<br><br>";

$sql = "SELECT stdID, firstName, lastName, email, term, company, address, province, startDate, endDate, contact FROM internships"; // Your SQL query
$result = $connect->query($sql);
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "id: " . $row["stdID"]. " FisrtName: " . $row["firstName"]. " LastName: " . $row["lastName"]. " Email: " . $row["email"]. " Term: " . $row["term"]. " Company: " . $row["company"]. " Address: " . $row["address"]. " Provice: " . $row["province"]. " StartDate: " . $row["startDate"]. " EndDate: " . $row["endDate"]. " Contact: ".$row["contact"]. "<br>";
    }
} else {
    echo "0 results";
}

$connect->close();
?>
