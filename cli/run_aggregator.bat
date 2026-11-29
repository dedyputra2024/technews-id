@echo off
echo =================================================== >> "C:\laragon\www\joomla\cli\aggregator.log"
echo [RUN] %DATE% %TIME% >> "C:\laragon\www\joomla\cli\aggregator.log"
echo =================================================== >> "C:\laragon\www\joomla\cli\aggregator.log"
"C:\laragon\bin\php\php-8.3.0-Win32-vs16-x64\php.exe" "C:\laragon\www\joomla\cli\news_aggregator.php" >> "C:\laragon\www\joomla\cli\aggregator.log" 2>&1
"C:\laragon\bin\php\php-8.3.0-Win32-vs16-x64\php.exe" "C:\laragon\www\joomla\cli\joomla.php" finder:index >> "C:\laragon\www\joomla\cli\aggregator.log" 2>&1
"C:\laragon\bin\php\php-8.3.0-Win32-vs16-x64\php.exe" "C:\laragon\www\joomla\cli\joomla.php" cache:clean >> "C:\laragon\www\joomla\cli\aggregator.log" 2>&1
echo [FINISHED] %DATE% %TIME% >> "C:\laragon\www\joomla\cli\aggregator.log"
