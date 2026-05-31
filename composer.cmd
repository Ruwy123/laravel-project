@echo off
setlocal
set "ROOT=%~dp0"
set "COMPOSER_HOME=%ROOT%.composer-home"
"%ROOT%.tools\php\php.exe" "%ROOT%.tools\composer.phar" %*
