# Jitsi Meet — Self-hosted Online Classroom

## Quick Start (Windows Docker Desktop)

### 1. Prerequisites
- Install [Docker Desktop for Windows](https://docs.docker.com/desktop/install/windows-install/)
- Enable WSL 2 in Docker Desktop settings
- Ensure ports 8000, 8443, 10000 are free

### 2. Setup

```powershell
cd jitsi-infra

# Copy and edit env
copy .env.example .env

# Generate random secrets (PowerShell)
$secrets = @('JICOFO_COMPONENT_SECRET','JICOFO_AUTH_PASSWORD','JVB_AUTH_PASSWORD',
             'JIBRI_XMPP_PASSWORD','JIBRI_RECORDER_PASSWORD','JWT_APP_SECRET')
foreach ($s in $secrets) {
    $val = -join ((65..90) + (97..122) + (48..57) | Get-Random -Count 32 | ForEach-Object {[char]$_})
    Write-Host "$s=$val"
}
# Copy these values into your .env file
```

### 3. Important: Match JWT Secret

The `JWT_APP_SECRET` in `jitsi-infra/.env` **MUST** be the same as `JITSI_JWT_SECRET` in the Laravel `.env`:

```
# jitsi-infra/.env
JWT_APP_SECRET=my_shared_secret_here

# Laravel .env (vku_dt/.env)
JITSI_JWT_SECRET=my_shared_secret_here
```

### 4. Start

```powershell
docker-compose up -d
```

### 5. Verify

Open `https://localhost:8443` — you should see the Jitsi login page.

> ⚠️ **Note**: On Windows, Jibri (streaming) requires Linux `/dev/snd` device. For local dev, you can comment out the `jibri` service. Streaming will only work on a Linux VPS.

## Production Deployment (Linux VPS)

### 1. DNS Setup
Point `meeting.ig-sol.com` → your VPS public IP (A record)

### 2. Clone & Configure

```bash
cd /opt
git clone <your-repo> vku_dt
cd vku_dt/jitsi-infra
cp .env.example .env
# Edit .env: set DOCKER_HOST_ADDRESS, generate secrets
```

### 3. SSL with nginx (in front of Jitsi)

If you're using an external nginx reverse proxy:

```nginx
server {
    listen 443 ssl http2;
    server_name meeting.ig-sol.com;

    ssl_certificate     /etc/letsencrypt/live/meeting.ig-sol.com/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/meeting.ig-sol.com/privkey.pem;

    location / {
        proxy_pass http://127.0.0.1:8000;
        proxy_set_header Host $host;
        proxy_set_header X-Real-IP $remote_addr;
        proxy_set_header X-Forwarded-For $proxy_add_x_forwarded_for;
        proxy_set_header X-Forwarded-Proto https;
    }

    location /xmpp-websocket {
        proxy_pass http://127.0.0.1:8000/xmpp-websocket;
        proxy_http_version 1.1;
        proxy_set_header Upgrade $http_upgrade;
        proxy_set_header Connection "upgrade";
    }
}
```

### 4. Firewall
```bash
ufw allow 443/tcp      # HTTPS
ufw allow 10000/udp    # JVB media
ufw allow 4443/tcp     # JVB TCP fallback
```

### 5. Start
```bash
docker-compose up -d
```

## TURN Server (Coturn)

If participants are behind restrictive NATs/firewalls, add Coturn:

### Option 1: Use Google STUN (default, no install needed)
Already configured via `JVB_STUN_SERVERS` in `.env`.

### Option 2: Self-hosted Coturn (for strict corporate networks)
```bash
# Install on VPS
apt install coturn

# /etc/turnserver.conf
listening-port=3478
tls-listening-port=5349
realm=meeting.ig-sol.com
server-name=meeting.ig-sol.com
fingerprint
lt-cred-mech
user=jitsi:secret_password
total-quota=100
bps-capacity=0
stale-nonce
cert=/etc/letsencrypt/live/meeting.ig-sol.com/fullchain.pem
pkey=/etc/letsencrypt/live/meeting.ig-sol.com/privkey.pem
no-multicast-peers
```

Then update `.env`:
```
JVB_STUN_SERVERS=stun:meeting.ig-sol.com:3478
```

### Windows Development (no Coturn needed)
For local dev on Windows, Coturn is NOT needed. STUN via Google servers works fine on regular networks. Only add Coturn for production if you encounter connectivity issues.

## YouTube Live Streaming

### How it works:
1. Admin stores the YouTube RTMP Stream Key in the database (per center/class)
2. Teacher clicks "Start Live Stream" in Jitsi
3. Jibri captures the room and streams via RTMP to YouTube
4. YouTube auto-archives the stream as VOD

### RTMP URL format:
```
rtmp://a.rtmp.youtube.com/live2/<STREAM_KEY>
```

> The stream key is managed by the admin, not the teacher.
