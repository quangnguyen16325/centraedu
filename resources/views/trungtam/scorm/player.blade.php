@php
    $isPreview = request()->has('preview');
    $layout = $isPreview ? 'trungtam.scorm.empty' : (session('emailtrungtam') ? 'trungtam.center_admin_master' : 'sv.sv_master');
    $frameLaunchUrl = $isPreview && !empty($directLaunchUrl) ? $directLaunchUrl : $launchUrl;
@endphp

@extends($layout)

@section('content')
<style>
.scorm-player {
    display: flex;
    flex-direction: column;
    height: calc(100vh - 60px);
    margin: -15px;
    background: #0f172a;
}

.scorm-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 10px 20px;
    background: linear-gradient(135deg, #1e293b, #0f172a);
    color: #fff;
    flex-shrink: 0;
    border-bottom: 1px solid #334155;
}

.scorm-header h4 {
    margin: 0;
    font-size: 15px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 10px;
}

.scorm-header h4 .scorm-version-badge {
    font-size: 10px;
    font-weight: 700;
    padding: 2px 8px;
    border-radius: 6px;
    background: #22c55e;
    color: #fff;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.scorm-header .btn-back {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 14px;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 600;
    background: rgba(255, 255, 255, 0.1);
    color: #cbd5e1;
    border: 1px solid rgba(255, 255, 255, 0.1);
    text-decoration: none;
    transition: all 0.15s;
}

.scorm-header .btn-back:hover {
    background: rgba(255, 255, 255, 0.2);
    color: #fff;
    text-decoration: none;
}

.scorm-iframe-wrap {
    flex: 1;
    position: relative;
    overflow: hidden;
    background: #000;
}

.scorm-iframe-wrap iframe {
    width: 100%;
    height: 100%;
    border: none;
    background: #fff;
}

.scorm-status {
    padding: 8px 20px;
    background: #1e293b;
    font-size: 12px;
    color: #94a3b8;
    display: flex;
    align-items: center;
    gap: 20px;
    flex-shrink: 0;
    border-top: 1px solid #334155;
    flex-wrap: wrap;
}

.scorm-status-item {
    display: flex;
    align-items: center;
    gap: 6px;
}

.scorm-badge {
    padding: 2px 10px;
    border-radius: 10px;
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    transition: all 0.3s;
}

.scorm-badge-unknown { background: #334155; color: #94a3b8; }
.scorm-badge-incomplete { background: #fef3c7; color: #d97706; }
.scorm-badge-completed { background: #dcfce7; color: #16a34a; }
.scorm-badge-passed { background: #dcfce7; color: #16a34a; }
.scorm-badge-failed { background: #fee2e2; color: #dc2626; }

.scorm-loading {
    position: absolute;
    inset: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #0f172a;
    z-index: 10;
    transition: opacity 0.5s;
}

.scorm-loading.hidden {
    opacity: 0;
    pointer-events: none;
}

.scorm-loading-content {
    text-align: center;
    color: #e2e8f0;
}

.scorm-loading-spinner {
    width: 48px;
    height: 48px;
    border: 4px solid #334155;
    border-top-color: #22c55e;
    border-radius: 50%;
    animation: scormSpin 0.8s linear infinite;
    margin: 0 auto 16px;
}

@keyframes scormSpin {
    to { transform: rotate(360deg); }
}

.scorm-error-banner {
    display: none;
    padding: 10px 20px;
    background: #fef2f2;
    border-bottom: 1px solid #fecaca;
    color: #dc2626;
    font-size: 13px;
    font-weight: 500;
}

@media (max-width: 768px) {
    .scorm-header { padding: 8px 12px; }
    .scorm-header h4 { font-size: 13px; }
    .scorm-status { padding: 6px 12px; gap: 12px; }
}
</style>

<div class="scorm-player">
    <div class="scorm-error-banner" id="scormErrorBanner"></div>

    <div class="scorm-header">
        <h4>
            <i class="fa fa-archive"></i>
            {{ $baigiang->ten }}
            <span class="scorm-version-badge">
                SCORM {{ $baigiang->scorm_version ?? '2004' }}
            </span>
        </h4>
        <a href="{{ url()->previous() }}" class="btn-back" id="scormBackBtn">
            <i class="fa fa-arrow-left"></i> Quay lại
        </a>
    </div>

    <div class="scorm-iframe-wrap" id="scormFrameWrap">
        <div class="scorm-loading" id="scormLoading">
            <div class="scorm-loading-content">
                <div class="scorm-loading-spinner"></div>
                <div style="font-size:15px;font-weight:600;margin-bottom:4px">Đang tải bài giảng...</div>
                <div style="font-size:12px;color:#94a3b8">{{ $baigiang->ten }}</div>
            </div>
        </div>
        <iframe
            id="scormFrame"
            data-src="{{ $frameLaunchUrl }}"
            allow="fullscreen; autoplay; microphone; camera"
            allowfullscreen></iframe>
    </div>

    <div class="scorm-status">
        <div class="scorm-status-item">
            📦 <strong>SCORM {{ $baigiang->scorm_version ?? '2004' }}</strong>
        </div>
        <div class="scorm-status-item" id="statusCompletion">
            Hoàn thành: <span class="scorm-badge scorm-badge-unknown" id="badgeCompletion">unknown</span>
        </div>
        <div class="scorm-status-item" id="statusSuccess">
            Kết quả: <span class="scorm-badge scorm-badge-unknown" id="badgeSuccess">unknown</span>
        </div>
        <div class="scorm-status-item" id="statusScore">
            Điểm: <strong id="scoreValue">—</strong>
        </div>
        <div class="scorm-status-item" id="statusTime">
            <i class="fa fa-clock-o"></i> <span id="sessionTimeValue">00:00</span>
        </div>
        <div class="scorm-status-item" style="margin-left:auto">
            <span id="apiStatusDot" style="width:8px;height:8px;border-radius:50%;background:#ef4444;display:inline-block"></span>
            <span id="apiStatusText" style="font-size:11px">Chưa kết nối</span>
        </div>
    </div>
</div>

<script>
(function() {
    'use strict';

    const CONFIG = {
        baigiangId: {{ $baigiang->id }},
        learnerName: @json($learnerName),
        csrfToken: '{{ csrf_token() }}',
        apiBase: '/admincp/center/scorm',
        launchUrl: @json($launchUrl),
        initialState: {
            cmi: @json($initialCmi ?? []),
            interactions: @json($initialInteractions ?? []),
            attemptId: @json($lastAttempt->id ?? null),
        },
    };

    const cmiData = {
        'cmi.completion_status': 'unknown',
        'cmi.success_status': 'unknown',
        'cmi.score.raw': '',
        'cmi.score.scaled': '',
        'cmi.score.min': '',
        'cmi.score.max': '',
        'cmi.session_time': '',
        'cmi.total_time': 'PT0S',
        'cmi.suspend_data': '',
        'cmi.location': '',
        'cmi.exit': '',
        'cmi.entry': 'ab-initio',
        'cmi.learner_id': @json($masv),
        'cmi.learner_name': CONFIG.learnerName,
        'cmi.credit': 'credit',
        'cmi.mode': 'normal',
        'cmi.launch_data': '',
        'cmi.max_time_allowed': '',
        'cmi.scaled_passing_score': '',
        'cmi.time_limit_action': '',
    };

    let interactions = [];
    let initialized = false;
    let terminated = false;
    let lastError = 0;
    let commitTimer = null;
    let hasLaunchedFrame = false;
    const sessionStartTime = Date.now();

    const API_1484_11 = {
        Initialize: function() {
            if (initialized) { lastError = 103; return 'false'; }
            if (terminated) { lastError = 104; return 'false'; }

            initialized = true;
            lastError = 0;

            updateApiStatus(true);
            startAutoCommit();

            return 'true';
        },

        Terminate: function() {
            if (!initialized) { lastError = 112; return 'false'; }
            if (terminated) { lastError = 113; return 'false'; }

            cmiData['cmi.session_time'] = msToISO8601(Date.now() - sessionStartTime);

            commitToServer(true);
            terminated = true;
            initialized = false;
            lastError = 0;

            stopAutoCommit();
            updateApiStatus(false);
            updateStatusBar();

            return 'true';
        },

        GetValue: function(key) {
            if (!initialized) { lastError = 122; return ''; }
            lastError = 0;

            if (key === 'cmi.interactions._count') {
                return String(interactions.length);
            }

            if (key.startsWith('cmi.interactions.')) {
                return getInteractionValue(key);
            }

            if (key === 'cmi.objectives._count') {
                return '0';
            }

            const value = cmiData[key];

            return value !== undefined ? String(value) : '';
        },

        SetValue: function(key, value) {
            if (!initialized) { lastError = 132; return 'false'; }
            if (terminated) { lastError = 133; return 'false'; }
            lastError = 0;

            if (key.startsWith('cmi.interactions.')) {
                setInteractionValue(key, String(value));
            } else {
                cmiData[key] = String(value);
            }

            updateStatusBar();

            return 'true';
        },

        Commit: function() {
            if (!initialized) { lastError = 142; return 'false'; }

            commitToServer(false);
            lastError = 0;

            return 'true';
        },

        GetLastError: function() {
            return String(lastError);
        },

        GetErrorString: function(code) {
            const errors = {
                0: 'No Error',
                101: 'General Exception',
                102: 'General Initialization Failure',
                103: 'Already Initialized',
                104: 'Content Instance Terminated',
                111: 'General Termination Failure',
                112: 'Termination Before Initialization',
                113: 'Termination After Termination',
                122: 'Retrieve Data Before Initialization',
                123: 'Retrieve Data After Termination',
                132: 'Store Data Before Initialization',
                133: 'Store Data After Termination',
                142: 'Commit Before Initialization',
                143: 'Commit After Termination',
                201: 'General Argument Error',
                301: 'General Get Failure',
                351: 'General Set Failure',
                391: 'General Commit Failure',
                401: 'Undefined Data Model Element',
                402: 'Unimplemented Data Model Element',
                403: 'Data Model Element Value Not Initialized',
                404: 'Data Model Element Is Read Only',
                405: 'Data Model Element Is Write Only',
                406: 'Data Model Element Type Mismatch',
                407: 'Data Model Element Value Out Of Range',
                408: 'Data Model Dependency Not Established',
            };

            return errors[parseInt(code, 10)] || 'Unknown Error';
        },

        GetDiagnostic: function(code) {
            return this.GetErrorString(code);
        }
    };

    const keyMap12to2004 = {
        'cmi.core.lesson_status': 'cmi.completion_status',
        'cmi.core.lesson_location': 'cmi.location',
        'cmi.core.score.raw': 'cmi.score.raw',
        'cmi.core.score.min': 'cmi.score.min',
        'cmi.core.score.max': 'cmi.score.max',
        'cmi.core.session_time': 'cmi.session_time',
        'cmi.core.total_time': 'cmi.total_time',
        'cmi.core.exit': 'cmi.exit',
        'cmi.core.entry': 'cmi.entry',
        'cmi.core.credit': 'cmi.credit',
        'cmi.core.lesson_mode': 'cmi.mode',
        'cmi.core.student_id': 'cmi.learner_id',
        'cmi.core.student_name': 'cmi.learner_name',
        'cmi.suspend_data': 'cmi.suspend_data',
        'cmi.launch_data': 'cmi.launch_data',
    };

    const API_12 = {
        LMSInitialize: function(param) { return API_1484_11.Initialize(param); },
        LMSFinish: function(param) { return API_1484_11.Terminate(param); },
        LMSGetValue: function(key) { return API_1484_11.GetValue(map12(key)); },
        LMSSetValue: function(key, value) { return API_1484_11.SetValue(map12(key), value); },
        LMSCommit: function(param) { return API_1484_11.Commit(param); },
        LMSGetLastError: function() { return API_1484_11.GetLastError(); },
        LMSGetErrorString: function(code) { return API_1484_11.GetErrorString(code); },
        LMSGetDiagnostic: function(code) { return API_1484_11.GetDiagnostic(code); },
    };

    function map12(key) {
        return keyMap12to2004[key] || key;
    }

    function getInteractionValue(key) {
        const match = key.match(/cmi\.interactions\.(\d+)\.(.+)/);

        if (!match) {
            return '';
        }

        const index = parseInt(match[1], 10);
        const field = match[2];

        if (index >= interactions.length) {
            return '';
        }

        return interactions[index] && interactions[index][field] !== undefined
            ? interactions[index][field]
            : '';
    }

    function setInteractionValue(key, value) {
        const match = key.match(/cmi\.interactions\.(\d+)\.(.+)/);

        if (!match) {
            return;
        }

        const index = parseInt(match[1], 10);
        const field = match[2];

        while (interactions.length <= index) {
            interactions.push({});
        }

        interactions[index][field] = value;
    }

    function applySavedState(savedState) {
        if (!savedState || !savedState.cmi) {
            updateStatusBar();
            return;
        }

        Object.keys(savedState.cmi).forEach(function(key) {
            cmiData[key] = savedState.cmi[key];
        });

        interactions = Array.isArray(savedState.interactions) ? savedState.interactions.slice() : [];
        cmiData['cmi.entry'] = cmiData['cmi.exit'] === 'suspend' ? 'resume' : 'ab-initio';

        updateStatusBar();
    }

    function launchFrame() {
        if (hasLaunchedFrame) {
            return;
        }

        const frame = document.getElementById('scormFrame');
        const loading = document.getElementById('scormLoading');

        if (!frame) {
            return;
        }

        frame.addEventListener('load', function() {
            if (loading) {
                loading.classList.add('hidden');
            }
        }, { once: true });

        frame.src = frame.dataset.src || CONFIG.launchUrl;
        hasLaunchedFrame = true;
    }

    function commitToServer(isTerminate) {
        const payload = {
            cmi: Object.assign({}, cmiData),
            interactions: interactions.slice(),
            is_terminate: isTerminate,
        };

        const endpoint = isTerminate ? '/terminate' : '/commit';
        const url = CONFIG.apiBase + '/' + CONFIG.baigiangId + endpoint;

        if (isTerminate && navigator.sendBeacon) {
            const blob = new Blob([JSON.stringify(payload)], { type: 'application/json' });
            const sent = navigator.sendBeacon(url + '?_token=' + encodeURIComponent(CONFIG.csrfToken), blob);

            if (sent) {
                return;
            }
        }

        fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': CONFIG.csrfToken,
            },
            body: JSON.stringify(payload),
            keepalive: isTerminate,
        })
        .then(function(response) { return response.json(); })
        .then(function(data) {
            if (!data.ok) {
                showError('Lỗi lưu tiến độ. Vui lòng thử lại.');
            }
        })
        .catch(function() {
            showError('Lỗi lưu tiến độ. Vui lòng kiểm tra kết nối mạng.');
        });
    }

    function startAutoCommit() {
        stopAutoCommit();
        commitTimer = setInterval(function() {
            if (initialized && !terminated) {
                commitToServer(false);
            }
        }, 30000);
    }

    function stopAutoCommit() {
        if (!commitTimer) {
            return;
        }

        clearInterval(commitTimer);
        commitTimer = null;
    }

    function msToISO8601(milliseconds) {
        const totalSeconds = Math.floor(milliseconds / 1000);
        const hours = Math.floor(totalSeconds / 3600);
        const minutes = Math.floor((totalSeconds % 3600) / 60);
        const seconds = totalSeconds % 60;
        let result = 'PT';

        if (hours > 0) {
            result += hours + 'H';
        }

        if (minutes > 0) {
            result += minutes + 'M';
        }

        result += seconds + 'S';

        return result;
    }

    function updateApiStatus(connected) {
        const dot = document.getElementById('apiStatusDot');
        const text = document.getElementById('apiStatusText');

        if (dot) {
            dot.style.background = connected ? '#22c55e' : '#ef4444';
        }

        if (text) {
            text.textContent = connected ? 'Đã kết nối' : 'Chưa kết nối';
        }
    }

    function updateStatusBar() {
        const completion = cmiData['cmi.completion_status'] || 'unknown';
        const success = cmiData['cmi.success_status'] || 'unknown';
        const score = cmiData['cmi.score.raw'];
        const elapsed = Date.now() - sessionStartTime;
        const minutes = Math.floor(elapsed / 60000);
        const seconds = Math.floor((elapsed % 60000) / 1000);
        const completionBadge = document.getElementById('badgeCompletion');
        const successBadge = document.getElementById('badgeSuccess');
        const scoreElement = document.getElementById('scoreValue');
        const timeElement = document.getElementById('sessionTimeValue');

        if (completionBadge) {
            completionBadge.textContent = completion;
            completionBadge.className = 'scorm-badge scorm-badge-' + completion;
        }

        if (successBadge) {
            successBadge.textContent = success;
            successBadge.className = 'scorm-badge scorm-badge-' + success;
        }

        if (scoreElement) {
            scoreElement.textContent = score !== '' && score !== undefined ? score : '—';
        }

        if (timeElement) {
            timeElement.textContent = String(minutes).padStart(2, '0') + ':' + String(seconds).padStart(2, '0');
        }
    }

    function showError(message) {
        const banner = document.getElementById('scormErrorBanner');

        if (!banner) {
            return;
        }

        banner.textContent = '⚠️ ' + message;
        banner.style.display = 'block';

        setTimeout(function() {
            banner.style.display = 'none';
        }, 8000);
    }

    function prepareExitCommit() {
        if (!initialized || terminated) {
            return;
        }

        cmiData['cmi.exit'] = 'suspend';
        cmiData['cmi.session_time'] = msToISO8601(Date.now() - sessionStartTime);
        commitToServer(true);
    }

    window.API_1484_11 = API_1484_11;
    window.API = API_12;

    applySavedState(CONFIG.initialState);
    launchFrame();
    setInterval(updateStatusBar, 1000);

    window.addEventListener('beforeunload', function() {
        prepareExitCommit();
    });

    document.getElementById('scormBackBtn').addEventListener('click', function(event) {
        if (!initialized || terminated) {
            return;
        }

        if (!confirm('Bài giảng đang mở. Tiến độ sẽ được lưu tự động. Bạn có muốn thoát?')) {
            event.preventDefault();
            return;
        }

        prepareExitCommit();
    });
})();
</script>
@endsection
