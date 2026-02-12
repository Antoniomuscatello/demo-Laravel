# Deploy online (Laravel)

## Perche Netlify falliva

Netlify stava pubblicando `dist`, ma questo progetto Vite genera asset in `public/build`.
Inoltre Netlify non esegue PHP, quindi un'app Laravel completa non puo funzionare li come backend.

## Correzione Netlify (solo build)

Con `netlify.toml` la build non fallisce piu:

- build command: `npm run build`
- publish directory: `public`

Questo risolve l'errore `dist does not exist`, ma non rende attivo il backend Laravel su Netlify.

## Deploy consigliato: Render

Il progetto include:

- `Dockerfile`
- `render.yaml`
- `scripts/render-start.sh` (avvio app + migrate automatico)

Passi:

1. Push del progetto su GitHub.
2. In Render: `New +` -> `Blueprint`.
3. Seleziona il repo e conferma.
4. In `Environment`, imposta almeno:
   - `APP_URL` = URL pubblico Render (es. `https://demo-laravel.onrender.com`)
   - `APP_KEY` = output di:
     ```bash
     php -r "echo 'base64:'.base64_encode(random_bytes(32));"
     ```
5. Avvia il deploy.

Note:

- Se non imposti `APP_KEY`, lo script genera una chiave temporanea a ogni restart.
- Con `sqlite` i dati dipendono dallo storage disponibile sul servizio; per produzione usa Postgres.
