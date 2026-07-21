const { app, BrowserWindow } = require('electron');
const path = require('path');

let mainWindow;

function startPHPServer() {
    try {
        const phpServer = require('php-server-manager');

        const phpPath = path.join(__dirname, 'OCP_GPP-win32-x64', 'resources', 'app', 'php');
        const docRoot = path.join(__dirname, 'src');

        const server = phpServer.createServer({
            documentRoot: docRoot,
            port: 8080,
            php: path.join(phpPath, 'php.exe')
        });

        return server.start();
    } catch (err) {
        const express = require('express');
        const app = express();
        app.use(require('express-php')());
        return new Promise((resolve) => {
            const srv = app.listen(8080, () => resolve(srv));
        });
    }
}

app.whenReady().then(async () => {
    try {
        await startPHPServer();
    } catch (err) {
        console.error('Failed to start PHP server:', err);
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
    app.quit();
});
