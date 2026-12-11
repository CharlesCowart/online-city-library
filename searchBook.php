<?php
session_start();
if(!isset($_SESSION["userid"]))
{
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Search Books from the Library Catalog</title>
    <style>
        table, th, td, tr {
            border: solid grey;
            border-collapse: collapse;
        }
    </style>

    <script>
        function magic()
        {
            document.getElementById("submitButton").type = "submit";
        }
    </script>
</head>
<body>
<form method="get" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" id="myForm">
    Title:  <input type="text" name="title" />
    <br><br>
    Author Name:  <input type="text" name="authorname" />
    <br><br>
    Publisher:  <input type="text" name="publisher" />
    <input type="hidden" name="authorid" />
    <br><br>
    ISBN: <input type="text" name="isbn" />
    <br><br>
    <input type="button" value="Submit" onclick='magic()' id="submitButton"/>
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

    if(isset($_GET["name"]) or isset($_GET["title"]) or isset($_GET["authorid"]) or isset($_GET["isbn"]))
    {
        $authorname = isset($_GET["authorname"]) ? $_GET["authorname"] : "";
        $title = isset($_GET["title"]) ? $_GET["title"] : "";
		$publisher = isset($_GET["publisher"]) ? $_GET["publisher"] : "";
        $authorid = isset($_GET["authorid"]) ? $_GET["authorid"] : "";
        $isbn = isset($_GET["isbn"]) ? $_GET["isbn"] : "";

        $sql = " select *,
                (select count(*) from Copy where Copy.DocID = Document.DocID) as copies
                from book, document, writes, author, contributor, publisher
                where document.docid = book.docid
                and writes.docid = book.docid
                and publisher.pubid = document.pubid
                and author.authorid = writes.authorid
                and contributor.contributorid = author.contributorid ";
		
        if($authorid != "")
            $sql = $sql . "and Author.AuthorID = '" . $authorid . "' ";
        if($title != "")
            $sql = $sql . "and Document.Title like '%" . $title . "%' ";
		if($publisher != "")
            $sql = $sql . "and Publisher.PName like '%" . $publisher . "%' ";
        if($authorname != "")
            $sql = $sql . "and concat(Contributor.FName, ' ', Contributor.LName) like '%" . $authorname . "%' ";
        if($isbn != "")
            $sql = $sql . "and Book.ISBN like '%" . $isbn . "%' ";

        //echo $sql;
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            echo "<table>";
			echo "<tr>";
                echo "<th>Doc ID</th>";
                echo "<th>Title</th>";
			    echo "<th>Publisher</th>";
                echo "<th>ISBN</th>";
                echo "<th>AuthorID</th>";
                echo "<th>Name</th>";
				echo "<th>Copies</th>";
                echo "<th>Checkout</th>";
            echo "</tr>";
            // output data of each row
            while($row = $result->fetch_assoc()) {
                echo "<tr>";
                    echo "<td>" . $row['DocID'] . "</td>";
                    echo "<td>" . $row['Title'] . "</td>";
				    echo "<td>" . $row['PName'] . "</td>";
                    echo "<td>" . $row['ISBN'] . "</td>";
                    echo "<td>" . "<a href='searchBook.php?authorid=" . $row['AuthorID'] . "'>" . $row['AuthorID'] . "</a></td>";
                    echo "<td>" . $row['FName'] . " " . $row['LName'] . "</td>";
				    echo "<td>" . $row['copies'] . "</td>";
                    echo "<td><a href='checkout.php?docid=" . $row['DocID'] . "'><button>Check Out</button></a></td>";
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