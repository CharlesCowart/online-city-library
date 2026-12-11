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
    <title>Search Journals from the Library Catalog</title>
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
    Publisher:  <input type="text" name="publisher" />
    <br><br>
    Editor Name:  <input type="text" name="name" />
    <br><br>
    Journal ID (JID):  <input type="text" name="jid" />


    <input type="hidden" name="editorid" />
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

    if(isset($_GET["docid"]) or isset($_GET["title"]) or isset($_GET["jid"]) or isset($_GET["publisher"]) or isset($_GET["name"]) or isset($_GET["editorid"]))
    {
        $docid = isset($_GET["docid"]) ? $_GET["docid"] : "";
        $title = isset($_GET["title"]) ? $_GET["title"] : "";
        $jid = isset($_GET["jid"]) ? $_GET["jid"] : "";
        $publisher = isset($_GET["publisher"]) ? $_GET["publisher"] : "";
        $name = isset($_GET["name"]) ? $_GET["name"] : "";
        $editorid = isset($_GET["editorid"]) ? $_GET["editorid"] : "";

        $sql = "select Document.DocID, Document.Title, Publisher.PName, Journal.JID, Journal.Volume,
                       Contributor.ContributorID, Editor.EditorID, Contributor.FName, Contributor.LName,
                       (select count(*) from Copy where Copy.DocID = Document.DocID) as copies
                from Document, Publisher, Journal, Edits, Editor, Contributor
                where Publisher.PubID = Document.PubID
                and Journal.DocID = Document.DocID
                and Edits.DocID = Journal.DocID
                and Editor.EditorID = Edits.EditorID
                and Contributor.ContributorID = Editor.ContributorID ";

        if($docid != "")
            $sql = $sql . "and Document.DocID = '" . $docid . "' ";
        if($title != "")
            $sql = $sql . "and Document.Title like '%" . $title . "%' ";
        if($jid != "")
            $sql = $sql . "and Journal.JID like '%" . $jid . "%' ";
        if($publisher != "")
            $sql = $sql . "and Publisher.PName like '%" . $publisher . "%' ";
        if($name != "")
            $sql = $sql . "and concat(Contributor.FName, ' ', Contributor.LName) like '%" . $name . "%' ";
        if($editorid != "")
            $sql = $sql . "and Editor.EditorID = '" . $editorid . "' ";

        //echo $sql;
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            echo "<table>";
            echo "<tr>";
                echo "<th>DocID</th>";
                echo "<th>Title</th>";
                echo "<th>Publisher</th>";
                echo "<th>JID</th>";
                echo "<th>Volume</th>";
                echo "<th>EditorID</th>";
                echo "<th>Editor</th>";
                echo "<th>Copies</th>";
                echo "<th>Checkout</th>";
            echo "</tr>";
            // output data of each row
            while($row = $result->fetch_assoc()) {
                echo "<tr>";
                    echo "<td>" . $row['DocID'] . "</td>";
                    echo "<td>" . $row['Title'] . "</td>";
                    echo "<td>" . $row['PName'] . "</td>";
                    echo "<td>" . $row['JID'] . "</td>";
                    echo "<td>" . $row['Volume'] . "</td>";
                    echo "<td><a href='searchjournal.php?editorid=" . $row['EditorID'] . "'>" . $row['EditorID'] . "</a></td>";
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