<?php
// Clear operations log file
$logFile = 'operations_log.txt';
if(file_exists($logFile)){
    unlink($logFile);
}
?>