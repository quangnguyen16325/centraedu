<script>
window.centerClassProgramSelectorConfig = {
    options: @json($khoaHocPrograms),
    autoSelectAll: @json(!isset($lhp)),
    initialCourseId: @json((string)old('khoa_hoc_id', $lhp->khoa_hoc_id ?? $assignmentCourseId ?? '')),
    selectedProgramIds: @json(old('selected_programs', $selectedProgramIds ?? [])),
    selectedPositions: @json(old('program_thu_tu', $selectedProgramPositions ?? []))
};
</script>
<script src="{{ asset('js/center-class-program-selector.js') }}?v={{ filemtime(public_path('js/center-class-program-selector.js')) }}"></script>
