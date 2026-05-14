const { session } = require('electron');
const path = require('path');
const fs = require('fs');

const CDN_MAP = {
  'cdn.tailwindcdn.com': {
    base: 'tailwindcss',
    files: {
      '/css/tailwind.min.css': 'tailwind.min.css',
    },
  },
  'unpkg.com': {
    base: 'unpkg',
    files: {
      '/alpinejs@3.x.x/dist/cdn.min.js': 'alpine.min.js',
    },
  },
  'cdnjs.cloudflare.com': {
    base: 'cdnjs',
    files: {
      '/ajax/libs/Sortable/1.15.0/Sortable.min.js': 'sortable.min.js',
    },
  },
};

class CdnCache {
  constructor(resourcesDir) {
    this.resourcesDir = resourcesDir;
  }

  init() {
    const filter = {
      urls: [
        'https://cdn.tailwindcss.com/*',
        'https://unpkg.com/alpinejs@*',
        'https://cdnjs.cloudflare.com/ajax/libs/Sortable/*',
      ],
    };

    session.defaultSession.webRequest.onBeforeRequest(filter, (details, callback) => {
      try {
        const url = new URL(details.url);
        const hostConfig = CDN_MAP[url.hostname];
        if (!hostConfig) return callback({});

        const localPath = path.join(this.resourcesDir, hostConfig.base, hostConfig.files[url.pathname]);
        if (fs.existsSync(localPath)) {
          return callback({ redirectURL: `file:///${localPath.replace(/\\/g, '/')}` });
        }
      } catch (_) { }
      callback({});
    });
  }
}

module.exports = CdnCache;
