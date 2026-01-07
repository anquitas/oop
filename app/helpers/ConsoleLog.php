



<?php


// FUNCTION DEF ---
function ConsoleLog($data, $label = 'PHP Debug') {
    $json_data = json_encode($data);
    echo "<script>console.log('[$label]:', $json_data);</script>";
}   