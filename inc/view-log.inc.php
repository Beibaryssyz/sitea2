<?
$logFile = __DIR__ . '/../log/' . PATH_LOG;
if (file_exists($logFile)) {
    $logs = file(
        $logFile,
        FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES
        );
        
        if ($logs !== false && count($logs) > 0) {
            echo '<ul>';
            
            foreach ($logs as $line) {
                $parts = explode('|', $line, 3);
                if (count($parts) < 3) {
                    continue;
                }
                
                $date = date('d-m-Y H:i:s', (int) $parts[0]);
                $page = htmlspecialchars($parts[1], ENT_QUOTES, 'UTF-8');
                $ref = $parts[2] !== '' ? htmlspecialchars($parts[2], ENT_QUOTES, 'UTF-8') : 'Прямой переход';
                echo '<li>';
                echo $date . '<br>';
                echo $page . '  &rarr;  ' . $ref;
                echo '</li>';
                }
                echo '</ul>';
                } else {echo 'Журнал посещений пока пуст.';}
                } else {echo 'Файл журнала пока не создан.';}