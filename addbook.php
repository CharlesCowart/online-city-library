<?php
session_start();
if(!isset($_SESSION["userid"]))
{
    header("Location: index.php");
    exit;
}
if($_SESSION["is_admin"] != 1)
{
    echo "<h1> You have to be an admin to access this page!</h1>";
    echo "<a href=\"welcome.php\">Return to Welcome Page</a>";
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add a Book</title>
</head>
<body>
<h2>Add a Book</h2>
<form method="get" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">
    Title*:  <input type="text" name="title" />
    <br><br>
    Publisher*:  <input type="text" name="publisher" />
    <br><br>
    ISBN*:  <input type="text" name="isbn" />
    <br><br>
    Author First Name*:  <input type="text" name="firstname" />
    <br><br>
    Author Last Name*:  <input type="text" name="lastname" />
    <br><br>
    <input type="submit" value="Add Book" />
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

    if(isset($_GET["title"]))
    {
        $title = $_GET["title"];
        $publisher = $_GET["publisher"];
        $isbn = $_GET["isbn"];
        $firstname = $_GET["firstname"];
        $lastname = $_GET["lastname"];

        if($title == "" or $publisher == "" or $isbn == "" or $firstname == "" or $lastname == "")
        {
            echo "Please fill in all the fields.";
        }
        else if(strlen($isbn) != 13)
        {
            echo "The ISBN must be exactly 13 characters.";
        }
        else
        {
            $sql = "select DocID from Book where ISBN = '" . $isbn . "'";
            $result = $conn->query($sql);

            if($result->num_rows > 0)
            {
                $row = $result->fetch_assoc();
                $docid = $row['DocID'];

                echo "<h4>Error: a book with that ISBN already exists (Doc ID " . $docid . ").</h4>";
                echo "To add another copy, go to <a href='copies.php?docid=" . $docid . "'>View Document Copies</a> and click Add Copy.";
            }
            else
            {
                $result = $conn->query("select PubID from Publisher where PName = '" . $publisher . "'");
                if($result->num_rows > 0)
                {
                    $row = $result->fetch_assoc();
                    $pubid = $row['PubID'];
                }
                else
                {
                    $conn->query("insert into Publisher(PName) values ('" . $publisher . "')");
                    $pubid = $conn->insert_id;
                }

                $conn->query("insert into Document(Title, PubID) values ('" . $title . "', '" . $pubid . "')");
                $docid = $conn->insert_id;
                $conn->query("insert into Book(DocID, ISBN) values ('" . $docid . "', '" . $isbn . "')");

                $result = $conn->query("select ContributorID from Contributor
                                        where FName = '" . $firstname . "' and LName = '" . $lastname . "' limit 1");
                if($result->num_rows > 0)
                {
                    $row = $result->fetch_assoc();
                    $contributorid = $row['ContributorID'];
                }
                else
                {
                    $conn->query("insert into Contributor(FName, LName) values ('" . $firstname . "', '" . $lastname . "')");
                    $contributorid = $conn->insert_id;
                }

                $result = $conn->query("select AuthorID from Author where ContributorID = '" . $contributorid . "'");
                if($result->num_rows > 0)
                {
                    $row = $result->fetch_assoc();
                    $authorid = $row['AuthorID'];
                }
                else
                {
                    $result = $conn->query("select max(AuthorID) as maxid from Author");
                    $row = $result->fetch_assoc();
                    $authorid = $row['maxid'] + 1;
                    $conn->query("insert into Author(ContributorID, AuthorID) values ('" . $contributorid . "', '" . $authorid . "')");
                }
                $conn->query("insert into Writes(AuthorID, DocID) values ('" . $authorid . "', '" . $docid . "')");

                $conn->query("insert into Copy(DocID, CopyID) values ('" . $docid . "', 1)");

                echo "<h4>New book added: " . $title . " (Doc ID " . $docid . ", 1 copy).</h4>";
            }
        }
    }
    $conn->close();
?>
	<br><br><a href="welcome.php">Return to Welcome Page</a>
</body>
</html>