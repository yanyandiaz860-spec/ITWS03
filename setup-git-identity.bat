@echo off
echo ========================================
echo Setup Git Identity
echo ========================================
echo.
set /p NAME="Enter your name: "
set /p EMAIL="Enter your email: "

echo.
echo Setting up Git identity...
git config --global user.name "%NAME%"
git config --global user.email "%EMAIL%"

echo.
echo ========================================
echo Done! Your Git identity is now set.
echo Name: %NAME%
echo Email: %EMAIL%
echo ========================================
echo.
echo You can now commit and push in VS Code!
pause
