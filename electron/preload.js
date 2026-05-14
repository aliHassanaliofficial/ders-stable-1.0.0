const { contextBridge, ipcRenderer } = require('electron');

contextBridge.exposeInMainWorld('ders', {
  license: {
    activate: (licenseKey, serverUrl) =>
      ipcRenderer.send('license:activate', { licenseKey, serverUrl }),
    onError: (callback) => {
      ipcRenderer.on('license:error', (_e, msg) => callback(msg));
    },
    reset: () => ipcRenderer.invoke('license:reset'),
  },
  app: {
    getInfo: () => ipcRenderer.invoke('app:getInfo'),
  },
});
