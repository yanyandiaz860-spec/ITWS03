@echo off
echo ========================================
echo Setup YOUR GitHub Repository
echo ========================================
echo.
echo IMPORTANT: Replace YOUR-USERNAME with your actual GitHub username!
echo Example: https://github.com/YOUR-USERNAME/WS03-PHP.git
echo.
set /p GITHUB_URL="Enter your GitHub repository URL: "

echo.
echo [1/4] Removing old remote...
git remote remove origin

echo.
echo [2/4] Adding your repository...
git remote add origin %GITHUB_URL%

echo.
echo [3/4] Staging and committing all changes...
git add .
git commit -m "Initial commit: MVC architecture with dynamic routing"

echo.
echo [4/4] Pushing to YOUR GitHub...
git branch -M main
git push -u origin main

echo.
echo ========================================
echo Done! Check your repository at:
echo %GITHUB_URL%
echo ========================================
pause
