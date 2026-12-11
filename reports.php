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
    <title>Library Reports</title>
    <style>
        table, th, td, tr {
            border: solid grey;
            border-collapse: collapse;
        }
    </style>
</head>
<body>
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

    // 1. 10 MOST FREQUENT BORROWERS
    echo "<h2>Top 10 Most Frequent Borrowers</h2>";

    $sql = "select users.userid, users.firstname, users.lastname, count(*) as total
            from Borrow_Trans, users
            where users.userid = Borrow_Trans.UserID
            group by users.userid, users.firstname, users.lastname
            order by total desc
            limit 10";

    //echo $sql;
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        echo "<table>";
        echo "<tr>";
            echo "<th>Rank</th>";
            echo "<th>UserID</th>";
            echo "<th>Name</th>";
            echo "<th>Documents Borrowed</th>";
        echo "</tr>";
        $rank = 1;
        while($row = $result->fetch_assoc()) {
            echo "<tr>";
                echo "<td>" . $rank . "</td>";
                echo "<td>" . $row['userid'] . "</td>";
                echo "<td>" . $row['firstname'] . " " . $row['lastname'] . "</td>";
                echo "<td>" . $row['total'] . "</td>";
            echo "</tr>";
            $rank = $rank + 1;
        }
        echo "</table>";
    }
    else {
        echo "0 results";
    }

    echo "<br><hr>";

    // 2. 10 MOST BORROWED DOCUMENTS
    echo "<h2>Top 10 Most Borrowed Documents</h2>";

    $sql = "select Document.DocID, Document.Title, count(*) as total
            from Borrow_Trans, Document
            where Document.DocID = Borrow_Trans.DocID
            group by Document.DocID, Document.Title
            order by total desc
            limit 10";

    //echo $sql;
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        echo "<table>";
        echo "<tr>";
            echo "<th>Rank</th>";
            echo "<th>Doc ID</th>";
            echo "<th>Title</th>";
            echo "<th>Times Borrowed</th>";
        echo "</tr>";
        $rank = 1;
        while($row = $result->fetch_assoc()) {
            echo "<tr>";
                echo "<td>" . $rank . "</td>";
                echo "<td>" . $row['DocID'] . "</td>";
                echo "<td>" . $row['Title'] . "</td>";
                echo "<td>" . $row['total'] . "</td>";
            echo "</tr>";
            $rank = $rank + 1;
        }
        echo "</table>";
    }
    else {
        echo "0 results";
    }

    echo "<br><hr>";

    // 3. AVERAGE FINES
    echo "<h2>Average Fine Paid Per Reader</h2>";

    $sql = "select users.userid, users.firstname, users.lastname, sum(Fine) as totalfine
            from users, v_Borrow_Trans_Fine
            where users.userid = v_Borrow_Trans_Fine.UserID
            and ReturnDate is not null
            group by users.userid, users.firstname, users.lastname";

    //echo $sql;
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $sum = 0;
        echo "<table>";
        echo "<tr>";
            echo "<th>UserID</th>";
            echo "<th>Name</th>";
            echo "<th>Total Fines Paid</th>";
        echo "</tr>";
        // output data of each row
        while($row = $result->fetch_assoc()) {
            $sum = $sum + $row['totalfine'];
            echo "<tr>";
                echo "<td>" . $row['userid'] . "</td>";
                echo "<td>" . $row['firstname'] . " " . $row['lastname'] . "</td>";
                echo "<td>$" . number_format($row['totalfine'], 2) . "</td>";
            echo "</tr>";
        }
        echo "</table>";
        echo "<br><b>Average fine per reader: $" . number_format($sum / $result->num_rows, 2) . "</b>";
    }
    else {
        echo "0 results";
    }

    $conn->close();
?>
	<br><br><a href="welcome.php">Return to Welcome Page</a>
</body>
</html>