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
    <title>Document Copies</title>
    <style>
        table, th, td, tr {
            border: solid grey;
            border-collapse: collapse;
        }
    </style>
</head>
<body>
<h2>Search Document Copies</h2>
<form method="get" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">
    Document ID:  <input type="text" name="docid" />
    <br><br>
    Title:  <input type="text" name="title" />
    <br><br>
    <input type="submit" value="Search" />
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

    if(isset($_GET["addcopy"]))
    {
        $adddocid = $_GET["addcopy"];
        $sql = "insert into Copy(DocID, CopyID)
                select " . $adddocid . ", max(CopyID) + 1 from Copy where DocID = " . $adddocid;
        $conn->query($sql);
        echo "<h4>A copy of document " . $adddocid . " was added.</h4>";
    }

    if(isset($_GET["docid"]) or isset($_GET["title"]) or isset($_GET["addcopy"]))
    {
        $docid = isset($_GET["docid"]) ? $_GET["docid"] : "";
        $title = isset($_GET["title"]) ? $_GET["title"] : "";

        if(isset($_GET["addcopy"]))
            $docid = $_GET["addcopy"];

        $sql = "select Copy.DocID, Copy.CopyID, Document.Title, Borrow_Trans.UserID, Borrow_Trans.DueDate
                from Copy
                join Document on Document.DocID = Copy.DocID
                left join Borrow_Trans on Borrow_Trans.DocID = Copy.DocID
                                      and Borrow_Trans.CopyID = Copy.CopyID
                                      and Borrow_Trans.ReturnDate is null
                where 1=1 ";

        if($docid != "")
            $sql = $sql . "and Copy.DocID = '" . $docid . "' ";
        if($title != "")
            $sql = $sql . "and Document.Title like '%" . $title . "%' ";
        $sql = $sql . "order by Copy.DocID, Copy.CopyID";

        //echo $sql;
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            echo "<table>";
            echo "<tr>";
                echo "<th>Doc ID</th>";
                echo "<th>Title</th>";
                echo "<th>Copy ID</th>";
                echo "<th>Status</th>";
                echo "<th>Borrowed By</th>";
                echo "<th>Due Date</th>";
                echo "<th>Add Copy</th>";
            echo "</tr>";
            while($row = $result->fetch_assoc()) {
                echo "<tr>";
                    echo "<td>" . $row['DocID'] . "</td>";
                    echo "<td>" . $row['Title'] . "</td>";
                    echo "<td>" . $row['CopyID'] . "</td>";
                    if($row['UserID'] == "")
                    {
                        echo "<td>Available</td>";
                        echo "<td></td>";
                        echo "<td></td>";
                    }
                    else
                    {
                        echo "<td>Checked out</td>";
                        echo "<td>" . $row['UserID'] . "</td>";
                        echo "<td>" . $row['DueDate'] . "</td>";
                    }
                    echo "<td><a href='copies.php?addcopy=" . $row['DocID'] . "'><button>Add Copy</button></a></td>";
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
	<br><br><a href="welcome.php">Return to Welcome Page</a>
</body>
</html>