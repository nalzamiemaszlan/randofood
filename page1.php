<?php
    
    session_start();
    session_unset();

    echo '<link rel="stylesheet" type="text/css" href="styles.css">';
    
    
    $host = "(DESCRIPTION=
            (ADDRESS=(PROTOCOL=TCP)(HOST=127.0.0.1)(PORT=1521))
            (CONNECT_DATA=(SERVICE_NAME=XEPDB1))
         )";
    $conn = oci_connect('nalzamie', 'maszlan', $host);

    if (!$conn) {
    $e = oci_error();
    trigger_error(htmlentities($e['message'], ENT_QUOTES), E_USER_ERROR);
    }

    $mall = $_SESSION['mallid'] ?? null;

    $query = "SELECT mallid, name FROM MALL ORDER BY name";
    $stid = oci_parse($conn, $query);
    oci_execute($stid);
?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8" />
        <title>RandoFood</title>
        <link rel="icon" type="image/x-icon" href="Images\RandoFood.ico">
    </head>
    <body>
        <div>
            <div class="floating-box">
                <h1 class="google-sans-title">RandoFood</h1>
                
                
                
                <div class="google-sans-big text-center w-100">
                    <p>Suggest you what to eat based on your preferences!</p>
                    </br>
                    </br>
                    <form method="POST" action="page2.php">
                        <label for="mall">Choose Location:</label>
                        </br>
                        <select name="mallid" id="mall">
                            <?php while ($row = oci_fetch_assoc($stid)){ 
                                    $selected = ($row['MALLID'] == $mall) ? "selected" : "";
                                ?>
                                <option value="<?php echo $row['MALLID']; ?>" <?php echo $selected; ?>>
                                    <?php echo htmlspecialchars($row['NAME']); ?>
                                </option>
                            

                            <?php } ?>
                        </select>  
                        </br>
                        </br>
                        <button type="submit" class="google-sans-big ">START</button>     
                    </form>
                </div>
            </div>
        </div>
    </body>
</html>
