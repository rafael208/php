<?php
$logFile = 'log/' . PATH_LOG;
if (file_exists($logFile)) {
    $lines = file($logFile);
    echo "<ul>";
    foreach ($lines as $line) {
        $parts = array_pad(explode('|', trim($line), 3), 3, '');
        echo "<li>" . date('d-m-Y H:i:s', (int) $parts[0]) . " - "
            . htmlspecialchars($parts[1]) . " -> "
            . htmlspecialchars($parts[2]) . "</li>";
    }
    echo "</ul>";
} else {
    echo "<p>Журнал посещений пока пуст.</p>";
}
?>
