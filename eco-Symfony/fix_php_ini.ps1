$content = Get-Content C:\xampp\php\php.ini
$content = $content -replace ';extension=pdo_pgsql', 'extension=pdo_pgsql'
$content = $content -replace ';extension=pgsql', 'extension=pgsql'
$content | Set-Content C:\xampp\php\php.ini
