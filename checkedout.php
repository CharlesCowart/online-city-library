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
    <title>My Checked Out Documents</title>
    <style>
        table, th, td, tr {
            border: solid grey;
            border-collapse: collapse;
        }
    </style>
</head>
<body>
<h2>My Checked Out Documents</h2>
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

    $userid = $_SESSION["userid"];

    if(isset($_GET["returnid"]))
    {
        $sql = "update Borrow_Trans set ReturnDate = CURDATE()
                where TransID = '" . $_GET["returnid"] . "'
                and UserID = '" . $userid . "'
                and ReturnDate is null";
        $conn->query($sql);

        if($conn->affected_rows > 0)
            echo "<h4>Document returned.</h4>";
        else
            echo "<h4>That document could not be returned.</h4>";
    }

    $sql = "select f.TransID, f.DocID, f.CopyID, f.BorrowDate, f.DueDate, f.DaysOverdue, f.Fine, d.Title
            from v_Borrow_Trans_Fine f, Document d
            where d.DocID = f.DocID
            and f.UserID = '" . $userid . "'
            and f.ReturnDate is null
            order by f.DueDate";

    //echo $sql;
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $total = 0;
        echo "<table>";
        echo "<tr>";
            echo "<th>Doc ID</th>";
            echo "<th>Title</th>";
            echo "<th>Copy ID</th>";
            echo "<th>Borrow Date</th>";
            echo "<th>Due Date</th>";
            echo "<th>Days Overdue</th>";
            echo "<th>Fine</th>";
            echo "<th>Return</th>";
        echo "</tr>";
        while($row = $result->fetch_assoc()) {
            $total = $total + $row['Fine'];
            echo "<tr>";
                echo "<td>" . $row['DocID'] . "</td>";
                echo "<td>" . $row['Title'] . "</td>";
                echo "<td>" . $row['CopyID'] . "</td>";
                echo "<td>" . $row['BorrowDate'] . "</td>";
                echo "<td>" . $row['DueDate'] . "</td>";
                echo "<td>" . $row['DaysOverdue'] . "</td>";
                echo "<td>$" . number_format($row['Fine'], 2) . "</td>";
                echo "<td><a href='checkedout.php?returnid=" . $row['TransID'] . "'><button>Return</button></a></td>";
            echo "</tr>";
        }
        echo "</table>";
        echo "<br>Total fines so far: $" . number_format($total, 2);
    }
    else {
        echo "You have no documents checked out.";
    }
    $conn->close();
?>
	<br><br><a href="welcome.php">Return to Welcome Page</a>
</body>
</html>