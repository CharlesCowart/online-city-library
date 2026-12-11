<?php
session_start();
if(!isset($_SESSION["userid"]))
{
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Search Author from the Library Catalog</title>
    <style>
    
        table, th, td, tr {
            border: solid grey;
			border-collapse:collapse;
        }
    </style>
	
	<script>
			function magic()
			{
				document.getElementById("submitButton").type = "submit";
				//document.getElementById("myForm").submit();				
			}
	</script>
</head>
<body>
<form method="get" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" id="myForm">
    First Name:  <input type="text" name="firstname" />
    <br><br>
    Last Name: <input type="text" name="lastname" />
    <br><br>
    <input type="button" value = "Submit" onclick='magic()' id="submitButton"/>
</form>
<br>
<hr>
<br>
<?php
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "library";

    // Create connection
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Check connection
    if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
    }
    //echo "Connected successfully<br>";
	if(isset($_GET["firstname"]) or isset($_GET["lastname"]))
	{
    $firstname = isset($_GET["firstname"]) ? $_GET["firstname"] : "";
    $lastname = isset($_GET["lastname"]) ? $_GET["lastname"] : "";
    
    if($firstname == "" and $lastname == "")
		$sql = "select * from AUTHOR, CONTRIBUTOR where author.contributorid = contributor.contributorid";
	else if($firstname != "" and $lastname=="")
		$sql = "select * from AUTHOR, CONTRIBUTOR where author.contributorid = contributor.contributorid and FName like '%$firstname%'";
	else if($firstname == "" and $lastname !="")
		$sql = "select * from AUTHOR, CONTRIBUTOR where author.contributorid = contributor.contributorid and LName like '%$lastname%'";
	else
		$sql = "select * from AUTHOR, CONTRIBUTOR where author.contributorid = contributor.contributorid and FName like '%$firstname%' and LName like '%$lastname%'";
	
	$result = $conn->query($sql);

	if ($result->num_rows > 0) {
		echo "<table>";
		echo "<tr>";
			echo "<th>ContributorID</th>";
			echo "<th>AuthorID</th>";
			echo "<th>Name</th>";
		echo "</tr>";
		// output data of each row
		while($row = $result->fetch_assoc()) {
			echo "<tr>";
				echo "<td>" . $row['ContributorID'] . "</td>";
				echo "<td><a href='searchBook.php?authorid=" . $row['AuthorID'] . "'>" . $row['AuthorID'] . "</a></td>";				
				echo "<td>" . $row["FName"] . " ". $row["LName"] . "</td>";
			echo "</tr>";

		}
		echo "</table>";
	} 
	else {
		echo "0 results";
	}
	}
    
    $conn->close();
?>
	<a href="welcome.php">Return to Welcome Page</a>
</body>
</html>






