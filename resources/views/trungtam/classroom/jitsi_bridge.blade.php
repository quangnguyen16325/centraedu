@extends('trungtam.center_sv_master')

@section('content')
<style>
    html, body { height: 100%; overflow: hidden; }
    .jitsi-wrap { height: calc(100vh - 70px); background: #0f172a; position: relative; }
    #jitsiRoom { width: 100%; height: 100%; }
    .jitsi-fallback { position: absolute; right: 16px; top: 16px; z-index: 2; }
</style>

<div class="jitsi-wrap">
    <a class="btn btn-sm btn-default jitsi-fallback" href="{{ $joinInfo['url'] }}" target="_blank" rel="noopener">Mở tab mới</a>
    <div id="jitsiRoom"></div>
</div>

<script src="https://{{ $joinInfo['domain'] }}/external_api.js"></script>
<script>
    const joinedUrl = @json($joinedUrl);
    const leftUrl = @json($leftUrl);
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || @json(csrf_token());
    let joinedSent = false;
    let leftSent = false;

    function postPresence(url) {
        return fetch(url, {
            method: 'POST',
            keepalive: true,
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({})
        });
    }

    function sendJoin() {
        if (joinedSent) return;
        joinedSent = true;
        postPresence(joinedUrl).catch(() => {});
    }

    function sendLeft() {
        if (leftSent) return;
        leftSent = true;

        const data = new FormData();
        data.append('_token', csrfToken);

        if (!navigator.sendBeacon || !navigator.sendBeacon(leftUrl, data)) {
            postPresence(leftUrl).catch(() => {});
        }
    }

    if (window.JitsiMeetExternalAPI) {
        const api = new JitsiMeetExternalAPI(@json($joinInfo['domain']), {
            roomName: @json($joinInfo['room_name']),
            jwt: @json($joinInfo['jwt']),
            parentNode: document.getElementById('jitsiRoom'),
            userInfo: {
                displayName: @json($displayName),
                email: @json($email)
            },
            configOverwrite: {
                prejoinConfig: { enabled: false },
                startWithAudioMuted: true,
                startWithVideoMuted: true,
                subject: @json($classTitle)
            }
        });

        api.addListener('videoConferenceJoined', sendJoin);
        api.addListener('videoConferenceLeft', () => {
            sendLeft();
            window.location.href = @json($backUrl);
        });
        api.addListener('readyToClose', () => {
            sendLeft();
            window.location.href = @json($backUrl);
        });
    } else {
        sendJoin();
        window.location.href = @json($joinInfo['url']);
    }

    window.addEventListener('beforeunload', sendLeft);
    window.addEventListener('pagehide', sendLeft);
</script>
@stop
