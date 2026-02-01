@echo off
echo ========================================
echo  Baizid Online (BOL) Chatbot Deployment
echo ========================================
echo.

:: Check if running as administrator (for some hosting environments)
net session >nul 2>&1
if %errorLevel% neq 0 (
    echo Warning: Not running as administrator
    echo Some operations may require elevated permissions
    echo.
)

:: Create backup of existing deployment if it exists
if exist "deployed" (
    echo Creating backup of existing deployment...
    if exist "backup" rmdir /s /q backup
    xcopy deployed backup /E /I /Y >nul
    echo Backup created in 'backup' folder
    echo.
)

:: Create fresh deployment directory
echo Creating deployment directory...
if exist "deployed" rmdir /s /q deployed
mkdir deployed
echo Deployment directory created
echo.

:: Copy production files
echo Copying production files...
copy production\index.html deployed\ >nul
copy production\ai-chat.php deployed\ >nul
copy production\config.php deployed\ >nul
copy production\.htaccess deployed\ >nul
copy production\DEPLOYMENT.md deployed\ >nul

if %errorLevel% neq 0 (
    echo ERROR: Failed to copy files
    pause
    exit /b 1
)

echo Files copied successfully
echo.

:: Set appropriate permissions (if supported)
echo Setting file permissions...
echo Note: Permissions may need to be set manually on your web server
echo Recommended permissions:
echo   - index.html: 644
echo   - ai-chat.php: 644  
echo   - config.php: 600 (secure)
echo   - .htaccess: 644
echo.

:: Create deployment info file
echo Creating deployment manifest...
echo Baizid Online (BOL) Chatbot Deployment > deployed\DEPLOYMENT_INFO.txt
echo Deployment Date: %date% %time% >> deployed\DEPLOYMENT_INFO.txt
echo Files: >> deployed\DEPLOYMENT_INFO.txt
dir deployed\*.html deployed\*.php deployed\*.htaccess /B >> deployed\DEPLOYMENT_INFO.txt
echo.

:: Validate deployment
echo Validating deployment...
set validationFailed=0

if not exist "deployed\index.html" (
    echo ERROR: index.html missing
    set validationFailed=1
)

if not exist "deployed\ai-chat.php" (
    echo ERROR: ai-chat.php missing
    set validationFailed=1
)

if not exist "deployed\config.php" (
    echo ERROR: config.php missing
    set validationFailed=1
)

if %validationFailed% equ 1 (
    echo ERROR: Deployment validation failed
    pause
    exit /b 1
)

echo Validation passed
echo.

:: Next steps
echo ========================================
echo  DEPLOYMENT COMPLETED SUCCESSFULLY!
echo ========================================
echo.
echo Next Steps:
echo 1. Upload files from 'deployed' folder to your web server
echo 2. Set proper file permissions on the server
echo 3. Test the chatbot by opening index.html
echo 4. Configure API key in config.php if needed
echo.
echo Deployment folder: deployed\
echo Backup folder: backup\ (if previous deployment existed)
echo.
echo For detailed instructions, see DEPLOYMENT.md
echo.

:: Ask if user wants to open deployment folder
set /p openFolder="Open deployment folder? (Y/N): "
if /i "%openFolder%"=="Y" (
    start explorer "deployed"
)

echo.
echo Deployment complete! Press any key to exit...
pause >nul