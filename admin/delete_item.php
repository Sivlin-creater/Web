<?php
include 'db_connection.php';

if (isset($_GET['id'])) {
    $itemId = intval($_GET['id']); // make sure it's an integer

    $sql = "DELETE FROM menuitem WHERE itemId = $itemId";

    if ($conn->query($sql) === TRUE) {
        echo "success"; // this is what your JS expects
    } else {
        echo "fail";
    }

    $conn->close();
    exit();
}
?>
