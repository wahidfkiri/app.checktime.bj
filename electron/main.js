const { app, BrowserWindow, Menu, shell, dialog } = require('electron')
const path = require('path')

const APP_URL = 'https://entreprise.presencia.bj'
const APP_TITLE = 'Presencia Entreprise'

let mainWindow

function createWindow() {
    mainWindow = new BrowserWindow({
        width: 1366,
        height: 768,
        minWidth: 1024,
        minHeight: 600,
        title: APP_TITLE,
        icon: path.join(__dirname, 'icons', 'icon.ico'),
        webPreferences: {
            nodeIntegration: false,
            contextIsolation: true,
            webSecurity: true,
        },
        show: false,
    })

    mainWindow.loadURL(APP_URL)

    mainWindow.once('ready-to-show', () => {
        mainWindow.show()
    })

    // Les liens externes s'ouvrent dans le navigateur par defaut.
    mainWindow.webContents.setWindowOpenHandler(({ url }) => {
        shell.openExternal(url)
        return { action: 'deny' }
    })

    mainWindow.webContents.on('did-fail-load', (e, code) => {
        // -3 = requete annulee (navigation normale), on ignore.
        if (code === -3) return
        mainWindow.loadFile(path.join(__dirname, 'error.html'))
    })

    mainWindow.on('closed', () => {
        mainWindow = null
    })
}

function createMenu() {
    const template = [
        {
            label: 'Application',
            submenu: [
                { label: 'Actualiser', accelerator: 'F5', click: () => mainWindow.loadURL(APP_URL) },
                { label: 'Plein ecran', accelerator: 'F11', click: () => mainWindow.setFullScreen(!mainWindow.isFullScreen()) },
                { type: 'separator' },
                { label: 'Quitter', accelerator: process.platform === 'darwin' ? 'Cmd+Q' : 'Alt+F4', click: () => app.quit() }
            ]
        },
        {
            label: 'Affichage',
            submenu: [
                { label: 'Zoom +', accelerator: 'CmdOrCtrl+Plus', click: () => { const z = mainWindow.webContents.getZoomFactor(); mainWindow.webContents.setZoomFactor(z + 0.1) } },
                { label: 'Zoom -', accelerator: 'CmdOrCtrl+-', click: () => { const z = mainWindow.webContents.getZoomFactor(); mainWindow.webContents.setZoomFactor(z - 0.1) } },
                { label: 'Zoom par defaut', accelerator: 'CmdOrCtrl+0', click: () => mainWindow.webContents.setZoomFactor(1) }
            ]
        },
        {
            label: 'Aide',
            submenu: [
                {
                    label: 'A propos',
                    click: () => {
                        dialog.showMessageBox(mainWindow, {
                            type: 'info',
                            title: 'A propos',
                            message: APP_TITLE,
                            detail: `Version: ${app.getVersion()}\nElectron: ${process.versions.electron}\nNode: ${process.versions.node}`
                        })
                    }
                }
            ]
        }
    ]
    Menu.setApplicationMenu(Menu.buildFromTemplate(template))
}

app.on('ready', () => {
    createMenu()
    createWindow()
})

app.on('window-all-closed', () => {
    if (process.platform !== 'darwin') app.quit()
})

app.on('activate', () => {
    if (mainWindow === null) createWindow()
})
