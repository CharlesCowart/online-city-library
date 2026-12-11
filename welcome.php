<?php
    session_start();

    if(isset($_POST["userid"]) and isset($_POST["password"]))
    {
        $servername="localhost";
        $username="root";
        $password="";
        $dbname="library";

        $conn = new mysqli($servername, $username, $password, $dbname);
        if($conn->connect_error)
        {
            die("Connection failed: ".$conn->connect_error);
        }

        $userid = $_POST["userid"];
        $password = $_POST["password"];

        $sql = "select firstname, lastname, userid, is_admin";
        $sql = $sql. " from users where userid='".$userid."' and password='".$password."'";

        $result = $conn->query($sql);
        if($result->num_rows>0)
        {
            $row = $result->fetch_assoc();
            $_SESSION["userid"] = $userid;
            $_SESSION["FullName"] = $row["firstname"]." ".$row["lastname"];
            $_SESSION["is_admin"] = $row["is_admin"];
        }
        else
        {
            echo "<h3>Sorry! Login failed!</h3>";
            echo "Go back to the <a href=\"index.php\">login page</a> and try again.";
            $conn->close();
            exit;
        }
        $conn->close();
    }

    if(!isset($_SESSION["userid"]))
    {
        header("Location: index.php");
        exit;
    }

    $fullname = $_SESSION["FullName"];
    $is_admin = $_SESSION["is_admin"];
?>
<html lang="en">
    <head>
        <title>Welcome Page</title>
    </head>
    <body>
        <?php
            echo "<h1>Welcome to the Main Menu ".$fullname."</h1>";
            if($is_admin==1)
            {
                echo "<h3>You're an admin, so you'll see the special menu.</h3>";
                echo "<br><a href=\"seeUsers.php\">See Users</a>";
                echo "<br><a href=\"copies.php\">View Document Copies</a>";
                echo "<br><a href=\"addbook.php\">Add a New Book</a>";
                echo "<br><a href=\"addjournal.php\">Add a New Journal</a>";
                echo "<br><a href=\"reports.php\">View Reports</a>";
                echo "<br><br>";
            }
            else
            {
                echo "<h3>You're not an admin, so you'll see regular menu.</h3>";
            }
            echo "<br><a href=\"searchauthor2.php\">Search for an Author</a>";
            echo "<br><a href=\"searchBook.php\">Search for a Book</a>";
            echo "<br><a href=\"searcheditor.php\">Search for an Editor</a>";
            echo "<br><a href=\"searchjournal.php\">Search for a Journal</a>";
            echo "<br><a href=\"checkedout.php\">My Documents and Fees</a>";

        ?>
        <br><br><a href="logout.php">Log out</a>
    </body>
</html>