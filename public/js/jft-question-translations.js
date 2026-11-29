window.JftQuestionTranslations = (() => {
    const languages = {ja: 'Tiếng Nhật', en: 'Tiếng Anh', zh: 'Tiếng Trung', vi: 'Tiếng Việt', ko: 'Tiếng Hàn'};

    function add(language = '', content = '') {
        const host = document.getElementById('jftPromptTranslationRows');
        if (!host || host.children.length >= Object.keys(languages).length) return;
        const used = Array.from(host.querySelectorAll('select')).map(select => select.value);
        const code = language || Object.keys(languages).find(key => !used.includes(key));
        let selectedCode = code;
        if (!code || used.includes(code)) return;
        const row = document.createElement('div');
        row.className = 'jft-prompt-translations';
        const select = document.createElement('select');
        select.className = 'fc';
        Object.entries(languages).forEach(([key, label]) => select.add(new Option(label, key, false, key === code)));
        const textarea = document.createElement('textarea');
        textarea.className = 'fc js-rich-editor';
        textarea.dataset.editorProfile = 'block';
        textarea.id = 'jftPrompt_' + code + '_' + Date.now();
        textarea.value = content;
        textarea.name = `content_translations[${code}]`;
        textarea.setAttribute('aria-label', 'Nội dung câu hỏi ' + languages[code]);
        const remove = document.createElement('button');
        remove.type = 'button';
        remove.className = 'qb-btn qb-btn-outline';
        remove.textContent = 'Xóa ngôn ngữ';
        remove.addEventListener('click', () => {
            destroy(row);
            row.remove();
        });
        select.addEventListener('change', () => {
            if (Array.from(host.querySelectorAll('select')).some(other => other !== select && other.value === select.value)) {
                select.value = selectedCode;
                return;
            }
            textarea.name = `content_translations[${select.value}]`;
            selectedCode = select.value;
            textarea.setAttribute('aria-label', 'Nội dung câu hỏi ' + languages[select.value]);
        });
        row.append(select, textarea, remove);
        host.appendChild(row);
    }

    function destroy(host) {
        host.querySelectorAll('textarea[id]').forEach(field => {
            window.CKEDITOR?.instances[field.id]?.destroy(true);
            if (window.questionEditorInstances) delete window.questionEditorInstances[field.id];
        });
    }

    function load(raw) {
        const host = document.getElementById('jftPromptTranslationRows');
        if (!host) return;
        destroy(host);
        host.replaceChildren();
        let translations = raw || {};
        try {
            if (typeof translations === 'string') translations = JSON.parse(translations);
        } catch {
            translations = {};
        }
        Object.entries(translations || {}).forEach(([code, content]) => {
            if (languages[code]) add(code, content);
        });
        document.getElementById('jftPromptTranslationsEnabled').checked = host.children.length > 0;
        document.getElementById('jftPromptTranslationPanel').hidden = host.children.length === 0;
    }

    function read() {
        if (!document.getElementById('jftPromptTranslationsEnabled')?.checked) return '{}';
        const values = {};
        document.querySelectorAll('#jftPromptTranslationRows textarea').forEach(field => {
            const language = field.name.match(/^content_translations\[(\w+)\]$/)?.[1];
            if (languages[language]) values[language] = field.value;
        });
        return JSON.stringify(values);
    }

    return {add, load, read};
})();
