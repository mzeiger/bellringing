        <?php

        require_once 'inc/db_connect.php';
        try {
            // first get day in questioj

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

            $sql = "SELECT DISTINCT lname, fname, email FROM v_get_by_date where dt = ? and show_in_listing = 1";
            $query = $dbh->prepare($sql);
            $query->execute(array($start_dt));

            $txt = "Last Name\tFirst Name\tEmail\r\n";

            while ($locations = $query->fetch()) {  //PDO::FETCH_BOTH)
                $txt .= sprintf("%s\t%s\t%s\r\n", $locations['lname'], $locations['fname'], $locations['email']);
            }

            header('Content-Type: application/force-download');
            $secondHeader = 'Content-disposition: attachment; filename=ringers_on_' . $start_dt . '_excel.xls';
            header($secondHeader);
            // Fix for crappy IE bug in download.
            header("Pragma: ");
            header("Cache-Control: ");
            echo $txt;
        } catch (Exception $ex) {
            $msg = $ex->getMessage();
            echo $msg;
            return;
        }
        ?>
 