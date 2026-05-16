@echo off
echo ========================================
echo Pushing WS03 Project to GitHub
echo ========================================
echo.

echo [1/3] Staging all changes...
git add .

echo.
echo [2/3] Committing changes...
git commit -m "Refactored to MVC architecture with dynamic routing, namespaces, and autoloader"

echo.
echo [3/3] Pushing to GitHub...
git push origin main

echo.
echo ========================================
echo Done! Check your GitHub repository:
echo https://github.com/josh-palad/WS03
echo ========================================
pause
