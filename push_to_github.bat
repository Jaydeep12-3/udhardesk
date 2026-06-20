@echo off
echo ==============================================
echo  UdharDesk - Push to GitHub Script
echo ==============================================
echo.

:: Initialize Git if not already initialized
if not exist .git (
    echo [1/6] Initializing Git repository...
    git init
) else (
    echo Git repository already initialized.
)

:: Ensure user identity is set (locally to avoid global conflicts)
echo [2/6] Checking Git identity...
git config user.email >nul 2>&1
if %errorlevel% neq 0 (
    echo No email found. Setting local Git email...
    git config user.email "Jaydeep12-3@users.noreply.github.com"
)
git config user.name >nul 2>&1
if %errorlevel% neq 0 (
    echo No name found. Setting local Git name...
    git config user.name "Jaydeep12-3"
)

:: Add all files to staging
echo [3/6] Adding files to Git staging...
git add .

:: Commit changes
echo [4/6] Committing files...
git commit -m "first commit"

:: Set branch to main
echo [5/6] Setting branch to main...
git branch -M main

:: Setup remote repository (removes existing origin if any to avoid conflicts)
git remote remove origin >nul 2>&1
echo [6/6] Connecting to GitHub repository...
git remote add origin https://github.com/Jaydeep12-3/udhardesk.git

:: Push to GitHub
echo.
echo Pushing code to GitHub...
echo (If prompted, please login to your GitHub account in the popup window)
echo.
git push -u origin main

echo.
echo ==============================================
echo  Process Completed!
echo ==============================================
pause
