
<?php
session_start();

echo '<link rel="stylesheet" type="text/css" href="styles.css">';

$host = "(DESCRIPTION=
            (ADDRESS=(PROTOCOL=TCP)(HOST=127.0.0.1)(PORT=1521))
            (CONNECT_DATA=(SERVICE_NAME=XEPDB1))
         )";
$conn = oci_connect('nalzamie', 'maszlan', $host);

if (isset($_POST['mallid'])) {
    $_SESSION['mallid'] = $_POST['mallid'];
}

if (!isset($_SESSION['mallid'])) {
    header("Location: page1.php");
    exit();
}

$cuisine = $_SESSION['cuisineid'] ?? null;

$query = "SELECT cuisineid, name FROM cuisine ORDER BY name";
$stid = oci_parse($conn, $query);
oci_execute($stid);

?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8" />
        <title>Choose Cuisine</title>
        <link rel="icon" type="image/x-icon" href="Images/RandoFood.ico">


    </head>
    <body>
    
    <div class="content">
        
        <div class="header">
            <button class="back" type="button" onclick="window.location.href='page1.php'">←</button>
        </div>

        <div class="progress-bar">
            <div class="progress-bar-fill" style="width: 4%;"></div>
        </div>



        <h1>Choose Your Cuisine</h1>
        <form method="POST" action="page3.php">
            
            <div>
                
                <label class="quiz-option">
                        <input type="radio" name="cuisineid" value="0" required> Surprise Me
                </label>
                <?php while ($row = oci_fetch_assoc($stid)) {
                    $checked = ($row['CUISINEID'] == $cuisine) ? "checked" : "";
                    ?>
                    
                    <label class="quiz-option">
                        
                        <input type="radio" name="cuisineid" value="<?php echo $row['CUISINEID']; ?>" <?php echo $checked; ?> required>
                        <?php echo htmlspecialchars($row['NAME']); ?>
                    </label>
                    
                <?php } ?>
                
            </div>

            <div class="bottom-bar">
                <button type="submit" class="continue">Next ➡</button>
            </div>
        </form>
    </div>

    <script>
document.querySelectorAll('.quiz-option').forEach(function(label) {
    label.addEventListener('click', function() {
        document.querySelectorAll('.quiz-option').forEach(function(l) {
            l.classList.remove('selected');
        });
        this.classList.add('selected');
    });
});
</script>

    </body>
</html>