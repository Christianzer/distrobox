// Distribox — client de bureau
// Ouvre l'application hébergée sur le serveur dans une fenêtre dédiée.
// Toutes les données restent sur le serveur : rien n'est stocké localement
// à part la taille de la fenêtre et la session de connexion.

const { app, BrowserWindow, Menu, shell, dialog } = require('electron');
const path = require('path');
const fs = require('fs');

const SERVER_URL = 'https://distribox.82-165-169-151.sslip.io';
const SERVER_ORIGIN = new URL(SERVER_URL).origin;
const ICON = path.join(__dirname, 'build', 'icon.png');

let mainWindow = null;

// ---------- Une seule instance ----------
if (!app.requestSingleInstanceLock()) {
    app.quit();
}
app.on('second-instance', () => {
    if (mainWindow) {
        if (mainWindow.isMinimized()) mainWindow.restore();
        mainWindow.focus();
    }
});

// ---------- Mémoriser la taille / position de la fenêtre ----------
const stateFile = () => path.join(app.getPath('userData'), 'fenetre.json');
function loadState() {
    try { return JSON.parse(fs.readFileSync(stateFile(), 'utf8')); } catch (e) { return { width: 1360, height: 860 }; }
}
function saveState(win) {
    try {
        const b = win.getNormalBounds();
        fs.writeFileSync(stateFile(), JSON.stringify({ ...b, maximized: win.isMaximized() }));
    } catch (e) { /* sans effet */ }
}

function isInternal(url) {
    try { return new URL(url).origin === SERVER_ORIGIN; } catch (e) { return false; }
}

function showOffline(win, reason) {
    win.loadFile(path.join(__dirname, 'offline.html'), { query: { url: SERVER_URL, raison: reason || '' } });
}

function configureWindow(win) {
    // Liens externes -> navigateur ; pages internes (reçus, impressions) -> nouvelle fenêtre de l'appli
    win.webContents.setWindowOpenHandler(({ url }) => {
        if (isInternal(url)) {
            return {
                action: 'allow',
                overrideBrowserWindowOptions: {
                    width: 1000, height: 800, icon: ICON, autoHideMenuBar: true,
                    title: 'Distribox', webPreferences: { contextIsolation: true, nodeIntegration: false, sandbox: true }
                }
            };
        }
        shell.openExternal(url);
        return { action: 'deny' };
    });

    win.webContents.on('will-navigate', (event, url) => {
        if (!isInternal(url) && !url.startsWith('file://')) {
            event.preventDefault();
            shell.openExternal(url);
        }
    });

    win.webContents.on('did-create-window', (child) => configureWindow(child));
}

function createWindow() {
    const state = loadState();
    mainWindow = new BrowserWindow({
        x: state.x, y: state.y,
        width: state.width || 1360, height: state.height || 860,
        minWidth: 1024, minHeight: 680,
        title: 'Distribox',
        icon: ICON,
        backgroundColor: '#f3f5f9',
        show: false,
        autoHideMenuBar: true,
        webPreferences: {
            contextIsolation: true,
            nodeIntegration: false,
            sandbox: true,
            spellcheck: false
        }
    });
    if (state.maximized) mainWindow.maximize();

    configureWindow(mainWindow);

    mainWindow.once('ready-to-show', () => mainWindow.show());
    mainWindow.on('close', () => saveState(mainWindow));
    mainWindow.on('closed', () => { mainWindow = null; });

    // Serveur injoignable -> écran "hors connexion" avec bouton Réessayer
    mainWindow.webContents.on('did-fail-load', (event, code, description, url, isMainFrame) => {
        if (!isMainFrame || code === -3 /* navigation annulée */) return;
        showOffline(mainWindow, description);
    });

    mainWindow.loadURL(SERVER_URL);
}

function buildMenu() {
    const isMac = process.platform === 'darwin';
    const template = [
        ...(isMac ? [{ label: 'Distribox', submenu: [
            { role: 'about', label: 'À propos de Distribox' },
            { type: 'separator' },
            { role: 'hide', label: 'Masquer Distribox' },
            { role: 'hideOthers', label: 'Masquer les autres' },
            { type: 'separator' },
            { role: 'quit', label: 'Quitter Distribox' }
        ] }] : []),
        { label: 'Fichier', submenu: [
            { label: 'Accueil', accelerator: 'CmdOrCtrl+H', click: () => mainWindow && mainWindow.loadURL(SERVER_URL) },
            { label: 'Imprimer…', accelerator: 'CmdOrCtrl+P', click: (m, win) => win && win.webContents.print() },
            { type: 'separator' },
            isMac ? { role: 'close', label: 'Fermer la fenêtre' } : { role: 'quit', label: 'Quitter' }
        ] },
        { label: 'Édition', submenu: [
            { role: 'undo', label: 'Annuler' }, { role: 'redo', label: 'Rétablir' }, { type: 'separator' },
            { role: 'cut', label: 'Couper' }, { role: 'copy', label: 'Copier' }, { role: 'paste', label: 'Coller' },
            { role: 'selectAll', label: 'Tout sélectionner' }
        ] },
        { label: 'Affichage', submenu: [
            { label: 'Actualiser', accelerator: 'F5', click: (m, win) => win && win.webContents.reload() },
            { label: 'Page précédente', accelerator: 'Alt+Left', click: (m, win) => win && win.webContents.navigationHistory.canGoBack() && win.webContents.navigationHistory.goBack() },
            { type: 'separator' },
            { role: 'zoomIn', label: 'Zoom avant' }, { role: 'zoomOut', label: 'Zoom arrière' }, { role: 'resetZoom', label: 'Taille réelle' },
            { type: 'separator' },
            { role: 'togglefullscreen', label: 'Plein écran' }
        ] },
        { label: 'Aide', submenu: [
            { label: 'Ouvrir dans le navigateur', click: () => shell.openExternal(SERVER_URL) },
            { label: 'À propos', click: () => dialog.showMessageBox({
                type: 'info', title: 'Distribox', icon: ICON,
                message: 'Distribox ' + app.getVersion(),
                detail: 'Application de gestion commerciale.\nServeur : ' + SERVER_URL
            }) }
        ] }
    ];
    Menu.setApplicationMenu(Menu.buildFromTemplate(template));
}

app.whenReady().then(() => {
    app.setAppUserModelId('com.distribox.client');
    buildMenu();
    createWindow();
    app.on('activate', () => { if (BrowserWindow.getAllWindows().length === 0) createWindow(); });
});

app.on('window-all-closed', () => {
    if (process.platform !== 'darwin') app.quit();
});
