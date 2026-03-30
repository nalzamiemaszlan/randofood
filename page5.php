<?php
session_start();

$host = "(DESCRIPTION=
            (ADDRESS=(PROTOCOL=TCP)(HOST=127.0.0.1)(PORT=1521))
            (CONNECT_DATA=(SERVICE_NAME=XEPDB1))
         )";
$conn = oci_connect('nalzamie', 'maszlan', $host);

if (isset($_POST['halalid'])) {
    $_SESSION['halalid'] = $_POST['halalid'];
}

if (!isset($_SESSION['mallid'], $_SESSION['cuisineid'], $_SESSION['typeid'], $_SESSION['halalid'])) {
    header("Location: page1.php");
    exit();
}

$mallid     = $_SESSION['mallid'];
$cuisineid  = $_SESSION['cuisineid'];
$typeid     = $_SESSION['typeid'];
$halalid    = $_SESSION['halalid'];

$results = [];

$query = "SELECT name, rating, lot from food_spot where location_id =: mallid ";
if($cuisineid != 0) $query .= "and cuisineid =: cuisineid ";
if($typeid != 0) $query .= "and typeid =: typeid ";
if($halalid != 0) $query .= "and halalid =: halalid ";
$query .= "order by dbms_random.value fetch first 3 rows only";

$stid = oci_parse($conn, $query);
oci_bind_by_name($stid, ":mallid", $mallid);
if ($cuisineid != 0) oci_bind_by_name($stid, ":cuisineid", $cuisineid);
if ($typeid != 0) oci_bind_by_name($stid, ":typeid", $typeid);
if ($halalid != 0) oci_bind_by_name($stid, ":halalid", $halalid);

oci_execute($stid);
while ($row = oci_fetch_assoc($stid)) {
    $results[] = $row;
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8" />
    <title>Suggestion is Ready!</title>
    <link rel="stylesheet" type="text/css" href="styles.css">

</head>
<body>
<div class="content">
    <h1>Suggestion For You!</h1>

    <?php if (!empty($results)): ?>

    <div class="top-card">
        <p class="result-label">Top Suggestion</p>
        <p class="result-name"><?php echo htmlspecialchars($results[0]['NAME']); ?></p>
        <p class="result-meta">Rating: <?php echo htmlspecialchars($results[0]['RATING']); ?></p>
        <p class="result-meta">Lot: <?php echo htmlspecialchars($results[0]['LOT']); ?></p>
    </div>

    <?php if (count($results) > 1): ?>
    <h3>Other Options</h3>
    <ul>
        <?php for ($i = 1; $i < count($results); $i++): ?>
        <li>
            <strong><?php echo htmlspecialchars($results[$i]['NAME']); ?></strong>
            <span>Rating: <?php echo htmlspecialchars($results[$i]['RATING']); ?> &nbsp;|&nbsp; Lot: <?php echo htmlspecialchars($results[$i]['LOT']); ?></span>
        </li>
        <?php endfor; ?>
    </ul>
    <?php endif; ?>

    <?php else: ?>
    <p class="no-results">No results found. Try different options!</p>
    <?php endif; ?>

    <div class="bottom-bar">
        <button type="button" onclick="window.location.href='page5.php'">Randomize Again</button>
        <button type="button" onclick="window.location.href='page1.php'">Restart</button>
    </div>
</div>
</body>
</html>