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

$sql = "INSERT INTO Internships (stdID, firstName, lastName, email, term, company, address, province, startDate, endDate, contact)
VALUES ('6510101033', 'pogpog', 'ekekek', 'kkk11@gmail.com', '2/2565', 'puppy','11/asoke','bangkok', '2566-01-11', '2566-05-11', 'eiei 0633322224' )";

if ($connect->query($sql) === TRUE) {
  echo "New record created successfully";
} else {
  echo "Error: " . $sql . "<br>" . $connect->error;
}

$connect->close();
?>