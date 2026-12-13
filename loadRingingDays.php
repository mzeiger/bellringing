<?php

// Returns an array of ringing days from bellringing database
try {
    require_once 'inc/db_connect.php';

    $sql = "select active_ringing_day from ringing_days order by active_ringing_day";
    $query = $dbh->prepare($sql);
    $query->execute();
    $dates = [];
    while ($day = $query->fetch(PDO::FETCH_BOTH)) {
        $dates[] = $day['active_ringing_day'];
    }
    header('Content-Type: application/json');
    echo json_encode($dates);
} catch (Exception $ex) {
    echo $ex->getMessage();
}
