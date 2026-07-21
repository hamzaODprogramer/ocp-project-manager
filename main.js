const { app, BrowserWindow, dialog } = require('electron');
const path = require('path');
const fs = require('fs');
const { spawn } = require('child_process');

let mainWindow;
let phpProcess;

function findPHP() {
    const phpPath = path.join(__dirname, 'OCP_GPP-win32-x64', 'resources', 'app', 'php');
    const portablePHP = path.join(phpPath, 'php.exe');
    if (fs.existsSync(portablePHP)) return portablePHP;

    const envPHP = process.env.PHP_PATH;
    if (envPHP && fs.existsSync(envPHP)) return envPHP;

    return 'php';
}

function startPHPServer() {
    return new Promise((resolve, reject) => {
        const php = findPHP();
        const docRoot = path.join(__dirname, 'src');
        const port = 8080;

        phpProcess = spawn(php, [
            '-S', `localhost:${port}`,
            '-t', docRoot
        ], { stdio: ['pipe', 'pipe', 'pipe'] });

        phpProcess.on('error', (err) => {
            reject(new Error(`PHP not found at "${php}". Install PHP 7.4+ and add to PATH, or copy php.exe to OCP_GPP-win32-x64/resources/app/php/`));
        });

        phpProcess.stderr.on('data', (data) => {
            const msg = data.toString();
            if (msg.includes('started')) resolve();
        });

        setTimeout(() => resolve(), 1500);
    });
}

app.whenReady().then(async () => {
    try {
        await startPHPServer();
    } catch (err) {
        dialog.showErrorBox('PHP Server Error', err.message);
        app.quit();
        return;
    }

    mainWindow = new BrowserWindow({
        width: 1280,
        height: 720,
        title: 'OCP - Gestion de Projet',
        webPreferences: {
            nodeIntegration: false,
            contextIsolation: true,
            preload: path.join(__dirname, 'preload.js')
        }
    });

    mainWindow.loadURL('http://localhost:8080');

    mainWindow.on('closed', () => {
        mainWindow = null;
    });
});

app.on('window-all-closed', () => {
    if (phpProcess) phpProcess.kill();
    app.quit();
});
