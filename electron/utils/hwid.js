const crypto = require('crypto');
const os = require('os');

function generateMachineId() {
  const components = [
    os.hostname(),
    os.platform(),
    os.arch(),
    os.cpus().map(c => `${c.model}:${c.speed}`).join(','),
    os.totalmem().toString(),
    (os.networkInterfaces()['Ethernet'] || os.networkInterfaces()['eth0'] || [])
      .map(i => i.mac)
      .sort()
      .join(','),
    os.machine ? os.machine() : '',
    os.userInfo().username,
  ];

  const raw = components.join('|||');
  return crypto.createHash('sha256').update(raw).digest('hex').slice(0, 64);
}

module.exports = { generateMachineId };
