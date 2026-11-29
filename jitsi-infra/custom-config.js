// ============================================================
// VKU Center — Custom Jitsi Web Config Overrides
// This file is mounted into the Jitsi web container.
// It is loaded AFTER the default config.js and overrides values.
// ============================================================

// ─── Hide Jitsi Branding ───
if (typeof interfaceConfig !== 'undefined') {
    interfaceConfig.SHOW_JITSI_WATERMARK = false;
    interfaceConfig.SHOW_BRAND_WATERMARK = false;
    interfaceConfig.SHOW_POWERED_BY = false;
    interfaceConfig.APP_NAME = 'VKU Center';
    interfaceConfig.PROVIDER_NAME = 'VKU Center';
    interfaceConfig.JITSI_WATERMARK_LINK = '';
    interfaceConfig.BRAND_WATERMARK_LINK = '';
    interfaceConfig.MOBILE_APP_PROMO = false;
}

// ─── Enable Teaching Features ───
if (typeof config !== 'undefined') {
    // Whiteboard (Excalidraw)
    config.whiteboard = config.whiteboard || {};
    config.whiteboard.enabled = true;

    // Polls
    config.disablePolls = false;

    // Breakout Rooms
    config.hideAddRoomButton = false;

    // Live Streaming (YouTube)
    config.liveStreaming = config.liveStreaming || {};
    config.liveStreaming.enabled = true;

    // Reactions
    config.disableReactions = false;

    // Full teaching toolbar
    config.toolbarButtons = [
        'microphone', 'camera', 'closedcaptions', 'desktop', 'chat',
        'raisehand', 'reactions', 'participants-pane', 'tileview', 'hangup',
        'livestreaming', 'whiteboard', 'breakout-rooms', 'poll',
        'filmstrip', 'select-background', 'settings', 'mute-everyone'
    ];
}
