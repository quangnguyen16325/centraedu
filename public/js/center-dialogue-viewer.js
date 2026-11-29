(function (window, document) {
    'use strict';

    function safeUrl(value) {
        if (!value) return null;
        try {
            const url = new URL(value, window.location.origin);
            return ['http:', 'https:'].includes(url.protocol) ? url : null;
        } catch (error) {
            return null;
        }
    }

    function appendLink(parent, url, label) {
        const link = document.createElement('a');
        link.className = 'center-dialogue-viewer__link';
        link.href = url.href;
        link.target = '_blank';
        link.rel = 'noopener noreferrer';
        link.textContent = label;
        parent.appendChild(link);
    }

    function renderContent(parent, payload, turns) {
        if (turns.length) {
            const summary = document.createElement('p');
            summary.className = 'center-dialogue-viewer__summary';
            summary.textContent = turns.length + ' lượt nói';
            parent.appendChild(summary);
            turns.forEach(function (turn, index) {
                const bubble = document.createElement('article');
                bubble.className = 'center-dialogue-viewer__turn' + (index % 2 ? ' is-alt' : '');
                const speaker = document.createElement('strong');
                speaker.textContent = turn.speaker;
                const speech = document.createElement('p');
                speech.textContent = turn.text;
                bubble.append(speaker, speech);
                if (turn.translation) {
                    const translation = document.createElement('p');
                    translation.className = 'center-dialogue-viewer__translation';
                    translation.textContent = turn.translation;
                    bubble.appendChild(translation);
                }
                parent.appendChild(bubble);
            });
        } else if (typeof payload.content === 'string' && payload.content.trim()) {
            const content = document.createElement('p');
            content.className = 'center-dialogue-viewer__legacy';
            content.textContent = payload.content;
            parent.appendChild(content);
        }
    }

    function renderAttachment(parent, url, title) {
        const extension = url.pathname.toLowerCase().split('.').pop();
        const frame = document.createElement('div');
        frame.className = 'center-dialogue-viewer__attachment';
        let media;

        if (extension === 'pdf') {
            media = document.createElement('iframe');
            media.title = 'Xem trước PDF: ' + title;
            media.src = url.href;
        } else if (['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'].includes(extension)) {
            media = document.createElement('img');
            media.alt = title;
            media.src = url.href;
        } else if (['mp3', 'wav', 'm4a', 'ogg'].includes(extension)) {
            media = document.createElement('audio');
            media.controls = true;
            media.preload = 'metadata';
            media.src = url.href;
        } else if (['mp4', 'webm', 'avi', 'mkv'].includes(extension)) {
            media = document.createElement('video');
            media.controls = true;
            media.preload = 'metadata';
            media.src = url.href;
        }

        if (media) {
            frame.appendChild(media);
            parent.appendChild(frame);
        } else {
            const notice = document.createElement('p');
            notice.className = 'center-dialogue-viewer__file-notice';
            notice.textContent = 'Định dạng này không hỗ trợ xem trực tiếp trong trình duyệt.';
            parent.appendChild(notice);
        }

        appendLink(parent, url, 'Mở tệp trong tab mới');
    }

    function render(area, payloadText, fileUrl, title) {
        let payload = {};
        try { payload = JSON.parse(payloadText || '{}'); } catch (error) {}
        const turns = Array.isArray(payload.turns) ? payload.turns.filter(function (turn) {
            return turn && String(turn.speaker || '').trim() && String(turn.text || '').trim();
        }) : [];
        const hasContent = turns.length > 0 || (typeof payload.content === 'string' && !!payload.content.trim());
        const url = safeUrl(fileUrl);
        const isDrive = url && ['drive.google.com', 'docs.google.com'].includes(url.hostname);

        area.replaceChildren();
        const study = document.createElement('div');
        study.className = 'center-dialogue-viewer';
        const heading = document.createElement('h3');
        heading.textContent = title || 'Mẫu hội thoại';
        study.appendChild(heading);

        if (isDrive) appendLink(study, url, 'Xem trên Google Drive');

        const contentPanel = document.createElement('section');
        contentPanel.className = 'center-dialogue-viewer__panel';
        if (hasContent) renderContent(contentPanel, payload, turns);

        if (url && !isDrive && hasContent) {
            const tabs = document.createElement('div');
            tabs.className = 'center-dialogue-viewer__tabs';
            tabs.setAttribute('role', 'tablist');
            const attachmentPanel = document.createElement('section');
            attachmentPanel.className = 'center-dialogue-viewer__panel';
            attachmentPanel.hidden = true;
            renderAttachment(attachmentPanel, url, title || 'Tệp đính kèm');

            [['Nội dung hội thoại', contentPanel], ['Tệp đính kèm', attachmentPanel]].forEach(function (entry, index) {
                const button = document.createElement('button');
                button.type = 'button';
                button.className = 'center-dialogue-viewer__tab';
                button.textContent = entry[0];
                button.setAttribute('role', 'tab');
                button.setAttribute('aria-selected', index === 0 ? 'true' : 'false');
                button.addEventListener('click', function () {
                    tabs.querySelectorAll('button').forEach(function (tab) { tab.setAttribute('aria-selected', 'false'); });
                    button.setAttribute('aria-selected', 'true');
                    contentPanel.hidden = entry[1] !== contentPanel;
                    attachmentPanel.hidden = entry[1] !== attachmentPanel;
                    if (attachmentPanel.hidden) attachmentPanel.querySelectorAll('audio, video').forEach(function (media) { media.pause(); });
                });
                tabs.appendChild(button);
            });
            study.append(tabs, contentPanel, attachmentPanel);
        } else if (hasContent) {
            study.appendChild(contentPanel);
        } else if (url && !isDrive) {
            const notice = document.createElement('p');
            notice.className = 'center-dialogue-viewer__file-notice';
            notice.textContent = 'Học liệu này hiện chỉ có tệp đính kèm, chưa có nội dung hội thoại.';
            study.appendChild(notice);
            renderAttachment(study, url, title || 'Tệp đính kèm');
        } else if (!isDrive) {
            const empty = document.createElement('p');
            empty.textContent = 'Mẫu hội thoại này chưa có nội dung.';
            study.appendChild(empty);
        }

        area.appendChild(study);
    }

    window.CenterDialogueViewer = { render: render };
})(window, document);
