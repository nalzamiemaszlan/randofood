<?php

$user = "nalzamie";
$pass = "maszlan";
//$host = "localhost/XE";
$host = "(DESCRIPTION=
            (ADDRESS=(PROTOCOL=TCP)(HOST=127.0.0.1)(PORT=1521))
            (CONNECT_DATA=(SERVICE_NAME=XEPDB1))
         )";
$dbconn = oci_connect($user, $pass, $host);
if(!$dbconn){
    $e = oci_error(); trigger_error(htmlentities($e['message'], ENT_QUOTES), E_USER_ERROR);
} else {
    echo "ORACLE DATABASE CONNECTED SUCCESSFULLY!!!";
}
?>