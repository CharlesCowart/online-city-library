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
    <title>Document Checkout</title>
    <style>
        table, th, td, tr {
            border: solid grey;
            border-collapse: collapse;
        }
    </style>
</head>
<body>
<h2>Document Checkout</h2>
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

    if(isset($_GET["docid"]))
    {
        $docid = $_GET["docid"];
        $userid = $_SESSION["userid"];

        $sql = "select Title from Document where DocID = '" . $docid . "'";
        $result = $conn->query($sql);

        if($result->num_rows == 0)
        {
            echo "No document with ID " . $docid . " exists.";
        }
        else
        {
            $row = $result->fetch_assoc();
            $title = $row['Title'];

            $sql = "select count(*) as total from Borrow_Trans
            where UserID = '" . $userid . "' and ReturnDate is null";
            $result = $conn->query($sql);
            $row = $result->fetch_assoc();

            if($row['total'] >= 5)
            {
                echo "Sorry, you already have 5 documents checked out. Return one first.";
                echo "<br><br><a href=\"checkedout.php\">View My Checked Out Documents</a>";
                echo "<br><a href=\"welcome.php\">Return to Welcome Page</a>";
                $conn->close();
                exit;
            }
            
            $sql = "select CopyID from Copy
                    where DocID = '" . $docid . "'
                    and not exists (select * from Borrow_Trans
                                    where Borrow_Trans.DocID = Copy.DocID
                                    and Borrow_Trans.CopyID = Copy.CopyID
                                    and Borrow_Trans.ReturnDate is null)
                    limit 1";
            $result = $conn->query($sql);

            if($result->num_rows == 0)
            {
                echo "Sorry, no copies of " . $title .  " are available right now.";
            }
            else
            {
                $row = $result->fetch_assoc();
                $copyid = $row['CopyID'];

                $sql = "insert into Borrow_Trans(BorrowDate, DueDate, ReturnDate, UserID, DocID, CopyID)
                        values (CURDATE(), DATE_ADD(CURDATE(), INTERVAL 14 DAY), NULL, '" . $userid . "', '" . $docid . "', '" . $copyid . "')";

                if($conn->query($sql))
                {
                    $sql = "select BorrowDate, DueDate from Borrow_Trans where TransID = " . $conn->insert_id;
                    $result = $conn->query($sql);
                    $row = $result->fetch_assoc();

                    echo "<h3>Checkout successful!</h3>";
                    echo "<table>";
                    echo "<tr>";
                        echo "<th>Title</th>";
                        echo "<th>Doc ID</th>";
                        echo "<th>Copy ID</th>";
                        echo "<th>Borrow Date</th>";
                        echo "<th>Due Date</th>";
                    echo "</tr>";
                    echo "<tr>";
                        echo "<td>" . $title . "</td>";
                        echo "<td>" . $docid . "</td>";
                        echo "<td>" . $copyid . "</td>";
                        echo "<td>" . $row['BorrowDate'] . "</td>";
                        echo "<td>" . $row['DueDate'] . "</td>";
                    echo "</tr>";
                    echo "</table>";
                }
                else
                {
                    echo "Some error occurred while checking out. Please try again.";
                }
            }
        }
    }
    else
    {
        echo "No document selected. Use the Check Out button in a search page.";
    }
    $conn->close();
?>
	<br><br>
	<a href="welcome.php">Return to Welcome Page</a>
</body>
</html>