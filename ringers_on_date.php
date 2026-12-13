<!DOCTYPE HTML>

<html>

<head>

    <title>Empty Bell Ringing Slots</title>


    <style>
        table {
            border-collapse: collapse;
        }

        table th,
        table td {
            border: 1px solid black;
            padding: 5px;
        }

        p {
            text-align: center;
        }

        .container {
            width: 98%;
            display: flex;
            align-items: center;
            align-content: center;
            flex-direction: column;
        }
    </style>

</head>

<body>
    <div class="container">

        <?php

        define("lb", "<br/>");
        define("tab", "---- ");
        define("dtab", "-------- ");
        define("spaces", "   ");
        define("arrow", " ===> ");

        require_once 'inc/db_connect.php';

        // first get start and end date of project

        $start_dt = $_POST["start_dt"];
        if (empty($_POST['start_dt'])) {
            $backTxt = '<div style="display:flex;flex-direction:column;align-items:center;align-content:center;width:100%;column-gap:20px;margin-top:5%;">';
            $backTxt .=  "\r\n";
            $backTxt .= '<span style="color:red;font-size:20px;font-weight:bold;">A date is required.</span>' . "\r\n";
            $backTxt .= '<div><button type="button" onclick="history.back()">Go Back</button></div>' . "\r\n";
            $backTxt .= "</div>" . "\r\n";
            echo $backTxt;
            return;
        }
        echo '<h1>Ringers on ' . $start_dt . '</h1><br/>';

        $sql = "SELECT DISTINCT fname, lname, email FROM v_get_by_date where dt = ? and show_in_listing = 1";
        $query = $dbh->prepare($sql);
        $query->execute(array($start_dt));
        $txt = "<table>";
        $txt .= "<tr><th>Last Name</th><th>First Name</th><th>Email</th></tr>";
        while ($locations = $query->fetch(PDO::FETCH_BOTH)) {
            $txt .= sprintf("<tr><td>%s</td><td>%s</td><td>%s</td></tr>", $locations['lname'], $locations['fname'], $locations['email']);
        }
        $txt .= "</table>";
        echo $txt;


        ?>
    </div> <!-- class = container -->
</body>

</html>