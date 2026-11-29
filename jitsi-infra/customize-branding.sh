#!/bin/bash
# ============================================================
# VKU Center — Jitsi Branding Customization Script
# Run this script on the Docker host (192.168.1.116)
# after deploying with docker-compose up -d
# ============================================================

set -e

# Resolve CONFIG path from .env or default
SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
source "${SCRIPT_DIR}/.env" 2>/dev/null || true
CONFIG_DIR="${CONFIG:-$HOME/.jitsi-meet-cfg}"

WEB_CONFIG="${CONFIG_DIR}/web"
INTERFACE_FILE="${WEB_CONFIG}/interface_config.js"
CONFIG_FILE="${WEB_CONFIG}/config.js"

echo "=== VKU Center Jitsi Branding ==="
echo "Config dir: ${WEB_CONFIG}"

# ─── 1. Fix interface_config.js — Remove Jitsi logo ───
if [ -f "${INTERFACE_FILE}" ]; then
    echo "[1/4] Patching interface_config.js..."
    
    # Remove Jitsi watermark/logo
    sed -i "s/SHOW_JITSI_WATERMARK: true/SHOW_JITSI_WATERMARK: false/" "${INTERFACE_FILE}"
    
    # Remove brand watermark
    sed -i "s/SHOW_BRAND_WATERMARK: true/SHOW_BRAND_WATERMARK: false/" "${INTERFACE_FILE}"
    
    # Remove "Powered by Jitsi"
    sed -i "s/SHOW_POWERED_BY: true/SHOW_POWERED_BY: false/" "${INTERFACE_FILE}"
    
    # Change app name
    sed -i "s/APP_NAME: 'Jitsi Meet'/APP_NAME: 'VKU Center'/" "${INTERFACE_FILE}"
    
    # Change provider name
    sed -i "s/PROVIDER_NAME: 'Jitsi'/PROVIDER_NAME: 'VKU Center'/" "${INTERFACE_FILE}"
    
    echo "   ✅ interface_config.js patched"
else
    echo "   ⚠️  interface_config.js not found at ${INTERFACE_FILE}"
    echo "       Run 'docker compose up -d' first, then re-run this script"
fi

# ─── 2. Fix config.js — Enable teaching features ───
if [ -f "${CONFIG_FILE}" ]; then
    echo "[2/4] Patching config.js..."
    
    # Enable whiteboard
    sed -i "s/config.whiteboard = {/config.whiteboard = {/" "${CONFIG_FILE}"
    sed -i '/config.whiteboard/,/};/{s/enabled: false/enabled: true/}' "${CONFIG_FILE}"
    
    # Enable live streaming
    sed -i '/config.liveStreaming/,/};/{s/enabled: false/enabled: true/}' "${CONFIG_FILE}"
    
    # Update toolbar buttons with teaching features
    sed -i "s/config.toolbarButtons = .*/config.toolbarButtons = [ 'microphone','camera','closedcaptions','desktop','chat','raisehand','reactions','participants-pane','tileview','hangup','livestreaming','whiteboard','breakout-rooms','poll','filmstrip','select-background','settings','mute-everyone' ];/" "${CONFIG_FILE}"
    
    echo "   ✅ config.js patched"
else
    echo "   ⚠️  config.js not found at ${CONFIG_FILE}"
fi

# ─── 3. Restart web container to pick up changes ───
echo "[3/4] Restarting Jitsi web container..."
cd "${SCRIPT_DIR}"
docker compose restart web 2>/dev/null || docker-compose restart web

# ─── 4. Verify ───
echo "[4/4] Verifying changes..."
sleep 3

if grep -q "SHOW_JITSI_WATERMARK: false" "${INTERFACE_FILE}" 2>/dev/null; then
    echo "   ✅ Logo Jitsi: HIDDEN"
else
    echo "   ❌ Logo Jitsi: still showing"
fi

if grep -q "whiteboard" "${CONFIG_FILE}" 2>/dev/null && grep -q "breakout-rooms" "${CONFIG_FILE}" 2>/dev/null; then
    echo "   ✅ Teaching features: ENABLED"
else
    echo "   ❌ Teaching features: check manually"
fi

echo ""
echo "=== Done! Access https://meeting.ig-sol.com to verify ==="
echo "=== Clear browser cache (Ctrl+Shift+R) after changes ==="
