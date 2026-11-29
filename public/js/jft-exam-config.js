window.JftExamConfig = (() => {
    const languages = {ja: 'Tiếng Nhật', en: 'Tiếng Anh', zh: 'Tiếng Trung', vi: 'Tiếng Việt', ko: 'Tiếng Hàn'};

    function languageField(section, index, callback) {
        const options = Object.entries(languages).map(([code, label]) =>
            `<option value="${code}" ${section.prompt_language_code === code ? 'selected' : ''}>${label}</option>`).join('');
        return `<div class="form-group qb-field"><label>Ngôn ngữ nội dung câu hỏi</label><select class="form-control qb-select" onchange="${callback}(${index}, 'prompt_language_code', this.value)"><option value="">Nội dung gốc (giữ đề cũ)</option>${options}</select><small>Chỉ lấy câu hỏi có bản nội dung thuộc ngôn ngữ đã chọn.</small></div>`;
    }

    function pointsField(mondai, sectionIndex, mondaiIndex, callback) {
        if (mondai.scoring_mode !== 'custom') return '';
        const count = Math.min(300, Math.max(0, Number(mondai.question_count) || 0));
        const total = Math.round((Number(mondai.total_score) || 0) * 100);
        const previous = Array.isArray(mondai.question_points) ? mondai.question_points : [];
        const isEdit = callback === 'updateEditMondaiField';
        const fieldClass = isEdit ? 'ex-mondai-field' : 'qb-field qb-mondai-field';
        const fullClass = isEdit ? 'ex-mondai-field-full' : 'qb-mondai-field-full';
        const inputClass = isEdit ? 'form-control input-sm' : 'qb-input';
        mondai.question_points = Array.from({length: count}, (_, index) => (previous.length === count ? previous[index] : null) ??
            (Math.floor(total / Math.max(1, count)) + (index < total % Math.max(1, count) ? 1 : 0)) / 100);
        return `<div class="${fieldClass} ${fullClass}"><div class="jft-question-points">` + mondai.question_points.map((point, index) =>
            `<div class="${fieldClass}"><label class="${isEdit ? '' : 'qb-label'}" for="jftPoint_${sectionIndex}_${mondaiIndex}_${index}">Câu ${index + 1}</label><input id="jftPoint_${sectionIndex}_${mondaiIndex}_${index}" class="${inputClass}" type="number" min="0" max="250" step="0.01" value="${Number(point)}" onchange="${callback}(${sectionIndex}, ${mondaiIndex}, 'question_point_${index}', this.value)"></div>`).join('') + '</div><div class="jft-points-hint">Điểm theo thứ tự câu trong Mondai. Tổng điểm được cộng từ các câu trên.</div></div>';
    }

    function updatePoint(mondai, field, value) {
        const index = Number(field.slice('question_point_'.length));
        if (!Number.isInteger(index) || index < 0 || index >= mondai.question_points.length) return;
        mondai.question_points[index] = Math.round(Math.max(0, Math.min(250, Number(value) || 0)) * 100) / 100;
        mondai.total_score = Math.round(mondai.question_points.reduce((sum, point) => sum + Number(point), 0) * 100) / 100;
    }

    return {languageField, pointsField, updatePoint};
})();
