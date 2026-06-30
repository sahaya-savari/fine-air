@echo off
echo Starting Laravel Server...
start "" .\php\php.exe artisan serve

echo Starting Vite Development Server...
start "" npm run dev

echo Both servers have been started!
echo You can access the app at http://localhost:8000
