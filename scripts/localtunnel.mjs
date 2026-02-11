import fs from 'node:fs';
import process from 'node:process';
import localtunnel from 'localtunnel';

const portArg = process.argv[2];
const subdomainArg = process.argv[3];
const port = Number.parseInt(portArg ?? '8000', 10);
const subdomain = subdomainArg || process.env.LT_SUBDOMAIN || undefined;

if (Number.isNaN(port) || port <= 0) {
  console.error('Porta non valida. Usa: node scripts/localtunnel.mjs <port> [subdomain]');
  process.exit(1);
}

const tunnel = await localtunnel({ port, subdomain });
const url = tunnel.url.replace(/\/$/, '');

updateEnvAppUrl(url);

console.log(`URL pubblico: ${url}`);
console.log('Premi Ctrl+C per chiudere il tunnel.');

const close = () => {
  tunnel.close();
  process.exit(0);
};

process.on('SIGINT', close);
process.on('SIGTERM', close);
process.on('SIGHUP', close);

function updateEnvAppUrl(appUrl) {
  const envPath = '.env';
  let envText = '';

  if (fs.existsSync(envPath)) {
    envText = fs.readFileSync(envPath, 'utf8');
  }

  if (/^APP_URL=/m.test(envText)) {
    envText = envText.replace(/^APP_URL=.*/m, `APP_URL=${appUrl}`);
  } else {
    envText = `${envText}\nAPP_URL=${appUrl}\n`;
  }

  fs.writeFileSync(envPath, envText);
}
