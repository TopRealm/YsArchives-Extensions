@echo off
setlocal enabledelayedexpansion

set successModules=
set failedModules=

echo Updating all submodules per .gitmodules branch...

REM Navigate to the main repository
cd /d %~dp0

REM Initialize and update submodules to ensure they exist locally
git submodule update --init

REM Check each submodule
for /f "tokens=2" %%i in ('git submodule') do (
    pushd %%i
    echo.
    echo Checking submodule in %%i...

    REM Read target branch from .gitmodules (empty = remote default branch)
    set "targetBranch="
    for /f "tokens=2 delims==" %%b in ('git config -f ..\.gitmodules --get submodule.%%i.branch 2^>nul') do set "targetBranch=%%b"

    REM Fetch updates
    git fetch origin

    if "!targetBranch!"=="" (
        echo No branch pinned for %%i. Using remote default branch...
        git checkout --detach origin/HEAD 2>nul
        if errorlevel 1 (
            echo Could not resolve default branch in submodule %%i. Skipping...
            set failedModules=!failedModules! %%i
        ) else (
            set successModules=!successModules! %%i
        )
    ) else (
        REM Try to checkout the specific branch
        git checkout !targetBranch! 2>nul
        if errorlevel 1 (
            git checkout -b !targetBranch! origin/!targetBranch! 2>nul
        )
        if errorlevel 1 (
            echo Branch '!targetBranch!' does not exist in submodule %%i. Skipping...
            set failedModules=!failedModules! %%i
        ) else (
            echo Switched to branch '!targetBranch!' in submodule %%i.
            git merge --ff-only origin/!targetBranch!
            set successModules=!successModules! %%i
        )
    )

    REM Return to the main repository directory
    popd
)

echo.
echo Update process completed. Review changes with: git status / check-branch.py
echo Commit manually when satisfied. This script does NOT auto-commit.

echo.
echo Summary:
echo Successful modules:!successModules!
echo Failed modules:!failedModules!

endlocal