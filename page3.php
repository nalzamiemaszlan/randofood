<?php
session_start();

echo '<link rel="stylesheet" type="text/css" href="styles.css">';

$host = "(DESCRIPTION=
            (ADDRESS=(PROTOCOL=TCP)(HOST=127.0.0.1)(PORT=1521))
            (CONNECT_DATA=(SERVICE_NAME=XEPDB1))
         )";
$conn = oci_connect('nalzamie', 'maszlan', $host);


//
if (isset($_POST['cuisineid'])) {
    $_SESSION['cuisineid'] = $_POST['cuisineid'];
}

if (!isset($_SESSION['mallid'], $_SESSION['cuisineid'])) {
    header("Location: page1.php");
    exit();
}

$type = $_SESSION['typeid'] ?? null;


$query = "SELECT typeid, name FROM outlettype ORDER BY name";
$stid = oci_parse($conn, $query);
oci_execute($stid);


?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8" />
        <title>Choose Outlet Type</title>
        <link rel="icon" type="image/x-icon" href="Images/RandoFood.ico">
        

    </head>
  <body>
<div class="content">
    <div class="header">
        <button class="back" type="button" onclick="window.location.href='page2.php'">←</button>
    </div>

    <div class="progress-bar">
        <div class="progress-bar-fill" style="width: 50%;"></div>
    </div>

    <h1>Choose Outlet Type</h1>

    <form method="POST" action="page4.php">
        <div>
            <label class="quiz-option">
                <input type="radio" name="typeid" value="0" required> Surprise Me
            </label>
            <?php while ($row = oci_fetch_assoc($stid)) {
                $checked = ($row['TYPEID'] == $type) ? "checked" : "";
                ?>
                <label class="quiz-option">
                    <input type="radio" name="typeid" value="<?php echo $row['TYPEID']; ?>" <?php echo $checked; ?> required>
                    <?php echo htmlspecialchars($row['NAME']); ?>
                </label>
            <?php } ?>
        </div>

        <div class="bottom-bar">
            <button type="button" onclick="window.location.href='page1.php'">Cancel</button>
            <button type="submit">Next ➡</button>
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
    </body>
</html>