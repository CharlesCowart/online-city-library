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
    <title>See Users</title>
    <style>
        table, th, td, tr {
            border: solid grey;
            border-collapse: collapse;
        }
    </style>
</head>
<body>
<h2>Library Users</h2>
<hr>
<br>
<?php
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "library";

    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    if(isset($_GET["toggle"]) and $_GET["toggle"] != $_SESSION["userid"])
    {
        $sql = "update users set is_admin = 1 - is_admin where userid = '" . $_GET["toggle"] . "'";
        $conn->query($sql);
    }

    $sql = "select userid, firstname, lastname, is_admin from users order by lastname, firstname";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        echo "<table>";
        echo "<tr>";
            echo "<th>UserID</th>";
            echo "<th>Name</th>";
            echo "<th>Admin</th>";
            echo "<th>Action</th>";
        echo "</tr>";
        while($row = $result->fetch_assoc()) {
            echo "<tr>";
                echo "<td>" . $row['userid'] . "</td>";
                echo "<td>" . $row['firstname'] . " " . $row['lastname'] . "</td>";
                if($row['is_admin'] == 1)
                    echo "<td>Yes</td>";
                else
                    echo "<td>No</td>";
                if($row['userid'] == $_SESSION["userid"])
                {
                    echo "<td></td>";
                }
                else if($row['is_admin'] == 1)
                {
                    echo "<td><a href='seeUsers.php?toggle=" . $row['userid'] . "'><button>Remove Admin</button></a></td>";
                }
                else
                {
                    echo "<td><a href='seeUsers.php?toggle=" . $row['userid'] . "'><button>Make Admin</button></a></td>";
                }
            echo "</tr>";
        }
        echo "</table>";
    }
    else {
        echo "0 results";
    }
    $conn->close();
?>
	<br><br><a href="welcome.php">Return to Welcome Page</a>
</body>
</html>