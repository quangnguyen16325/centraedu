@extends('trungtam.center_admin_master')
@section('title', $pageTitle)
@section('content')
@once('center-form-file-assets')
    <link rel="stylesheet" href="/css/center-form-file.css?v=1.3">
    <script src="/js/center-form-file.js?v=1.0"></script>
@endonce
<style>
    .wmeta-page{width:100%;max-width:100%;min-width:0;padding:0}
    .wmeta-wrap{width:100%;max-width:100%;min-width:0;box-sizing:border-box;background:#fff;border:1px solid #e2e8f0;border-radius:12px;padding:18px;overflow:visible}
    .wmeta-subtitle{color:#64748b;margin-bottom:14px;word-break:break-word}
    .wmeta-section{width:100%;max-width:100%;min-width:0;box-sizing:border-box;border:1px solid #e2e8f0;border-radius:10px;padding:14px;margin-bottom:14px;overflow:visible}
    .wmeta-section-title{font-size:15px;font-weight:700;color:#1e293b;margin-bottom:12px;word-break:break-word}
    .wmeta-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px;width:100%;min-width:0}
    .wmeta-grid > *{min-width:0;max-width:100%}
    .wmeta-col-2{grid-column:1 / -1}
    .wmeta-field{display:flex;flex-direction:column;min-width:0;max-width:100%}
    .wmeta-label{font-size:13px;font-weight:600;color:#334155;margin-bottom:6px}
    .wmeta-req{color:#dc2626}
    .wmeta-input,.wmeta-textarea{display:block;width:100%;max-width:100%;min-width:0;border:1px solid #e2e8f0 !important;border-radius:8px;padding:9px 11px;font-size:13px;color:#334155;background:#fff !important;outline:none;box-shadow:none;box-sizing:border-box;transition:border-color .15s,box-shadow .15s;-webkit-appearance:none;appearance:none}
    .wmeta-input:focus,.wmeta-textarea:focus{border-color:#cbd5e1 !important;box-shadow:0 0 0 3px rgba(148,163,184,.15);outline:none}
    .wmeta-textarea{min-height:110px;resize:vertical;line-height:1.5;overflow-wrap:anywhere;word-break:break-word}
    .wmeta-hint{font-size:12px;color:#64748b;margin-top:4px;word-break:break-word}
    .wmeta-error{font-size:12px;color:#dc2626;margin-top:4px;word-break:break-word}
    .wmeta-file-box{width:100%;max-width:100%;min-width:0;box-sizing:border-box;display:flex;align-items:center;align-content:flex-start;gap:10px;padding:8px 10px;border:1px dashed #cbd5e1;border-radius:10px;background:#f8fafc;flex-wrap:nowrap}
    .wmeta-file-box-main{display:flex;align-items:center;gap:8px;flex:1 1 auto;min-width:0;max-width:100%}
    .wmeta-file-box-main .center-form-file{flex:1;width:100%;min-width:0;max-width:100%;flex-wrap:nowrap}
    .wmeta-file-box-side{display:flex;align-items:center;gap:8px;margin-left:0;flex:0 0 auto;flex-wrap:nowrap}
    .wmeta-preview{display:none;height:36px;max-height:36px;max-width:64px;width:auto;object-fit:contain;border:none;border-radius:6px;background:transparent;padding:0}
    .wmeta-preview.is-visible{display:block}
    .wmeta-btn{border:none;border-radius:8px;padding:9px 14px;font-size:13px;font-weight:600;cursor:pointer;transition:all .15s;outline:none;box-shadow:none}
    .wmeta-btn-danger{display:inline-flex;align-items:center;gap:6px;background:#fef2f2;color:#ef4444;border:none}
    .wmeta-btn-danger:hover{background:#fee2e2;color:#b91c1c}
    .wmeta-btn-danger i{font-size:13px}
    .wmeta-file-box .wmeta-btn-danger{margin:0;padding:0;width:34px;height:34px;justify-content:center;flex-shrink:0;border-radius:8px;border:none}
    .wmeta-file-box .wmeta-btn-danger i{font-size:14px;margin:0}
    .wmeta-submit-wrap{margin-top:8px;margin-bottom:4px;text-align:right}
    .wmeta-btn-save{display:inline-flex;align-items:center;gap:8px;height:42px;padding:0 28px;border:none;border-radius:12px;background:linear-gradient(135deg,#172554,#1E3A8A);color:#fff;font-size:14px;font-weight:700;cursor:pointer;box-shadow:0 6px 16px rgba(30, 58, 138,.25)}
    .wmeta-btn-save:hover{opacity:.92;color:#fff}
    .wmeta-hero{background:linear-gradient(135deg,var(--primary-dark,#172554),var(--primary-color,#1E3A8A),var(--primary-light,#3B82F6));border-radius:20px;padding:32px 36px;color:#fff;margin-bottom:24px;position:relative;overflow:hidden;box-shadow:0 10px 30px rgba(var(--primary-rgb,30, 58, 138),.15);width:100%;box-sizing:border-box}
    .wmeta-hero::after{content:'';position:absolute;top:-50%;right:-10%;width:300px;height:300px;background:rgba(255,255,255,.08);border-radius:50%;pointer-events:none}
    .wmeta-hero-top{display:flex;align-items:flex-start;justify-content:space-between;gap:16px;flex-wrap:wrap;position:relative;z-index:1}
    .wmeta-hero h1{font-size:28px;font-weight:800;margin:0 0 6px;font-family:Inter,sans-serif;color:#ffffff!important}
    .wmeta-hero p{opacity:.85;margin:0;font-size:14px;color:rgba(255,255,255,.9)!important}
    @media(max-width:992px){
        .wmeta-wrap{padding:16px}
        .wmeta-section{padding:12px}
        .wmeta-grid{grid-template-columns:1fr}
    }
    @media(max-width:768px){
        .wmeta-hero{padding:22px 18px!important;border-radius:16px!important;margin-bottom:16px!important}
        .wmeta-hero h1{font-size:21px!important}
        .wmeta-wrap{padding:12px;border-radius:10px}
        .wmeta-section{padding:10px;border-radius:8px}
        .wmeta-grid{grid-template-columns:1fr;gap:10px}
        .wmeta-file-box{align-items:center;gap:8px;padding:8px;flex-wrap:nowrap}
        .wmeta-file-box-main{flex:1 1 auto;width:auto;max-width:100%}
        .wmeta-file-box-main .center-form-file{width:100%;flex-wrap:nowrap}
        .wmeta-file-box-side{flex:0 0 auto;justify-content:flex-end}
        .wmeta-preview{height:32px;max-height:32px;max-width:56px}
        .wmeta-file-box .wmeta-btn-danger{width:32px;height:32px;padding:0;justify-content:center;font-size:12px}
        .wmeta-submit-wrap{text-align:center}
        .wmeta-btn-save{width:100%;justify-content:center}
    }
</style>

<div class="col-md-12 wmeta-page">
    <x-center.page-header
        :title="$pageTitle"
        :description="$pageSubtitle"
        icon="fa-tags"
    />
    <div class="wmeta-wrap">

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <form action="{{ route($formActionRoute) }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="wmeta-section">
                <div class="wmeta-section-title">{{ $sectionBasicLabel }}</div>
                <div class="wmeta-grid">
                    <div class="wmeta-field wmeta-col-2">
                        <label class="wmeta-label">{{ $fieldLabels['title'] }} <span class="wmeta-req">*</span></label>
                        <input type="text" name="title" class="wmeta-input" value="{{ $meta['title'] }}" maxlength="120" required>
                        <div class="wmeta-hint">{{ $fieldHints['title'] }}</div>
                        @error('title')<div class="wmeta-error">{{ $message }}</div>@enderror
                    </div>

                    <div class="wmeta-field wmeta-col-2">
                        <label class="wmeta-label">{{ $fieldLabels['description'] }} <span class="wmeta-req">*</span></label>
                        <textarea name="description" class="wmeta-textarea" maxlength="320" required>{{ $meta['description'] }}</textarea>
                        <div class="wmeta-hint">{{ $fieldHints['description'] }}</div>
                        @error('description')<div class="wmeta-error">{{ $message }}</div>@enderror
                    </div>

                    <div class="wmeta-field">
                        <label class="wmeta-label">{{ $fieldLabels['keywords'] }}</label>
                        <input type="text" name="keywords" class="wmeta-input" value="{{ $meta['keywords'] }}" maxlength="255">
                        <div class="wmeta-hint">{{ $fieldHints['keywords'] }}</div>
                        @error('keywords')<div class="wmeta-error">{{ $message }}</div>@enderror
                    </div>

                    <div class="wmeta-field">
                        <label class="wmeta-label">{{ $fieldLabels['site_name'] }}</label>
                        <input type="text" name="site_name" class="wmeta-input" value="{{ $meta['site_name'] }}" maxlength="120">
                        <div class="wmeta-hint">{{ $fieldHints['site_name'] }}</div>
                        @error('site_name')<div class="wmeta-error">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>

            <div class="wmeta-section">
                <div class="wmeta-section-title">{{ $sectionImageLabel }}</div>
                <div class="wmeta-field">
                    <label class="wmeta-label" for="meta-image">{{ $fieldLabels['meta_image'] }}</label>
                    <div class="wmeta-file-box">
                        <div class="wmeta-file-box-main">
                            <x-center.form-file
                                id="meta-image"
                                name="meta_image"
                                :accept="$imageAccept"
                                :chooseLabel="$fileChooseLabel"
                                :emptyLabel="$fileEmptyLabel"
                                :fileName="$meta['hasImage'] ? ($meta['imageFileName'] ?: $fileHasImageLabel) : null"
                                :filled="$meta['hasImage']"
                            />
                        </div>
                        <div class="wmeta-file-box-side">
                            <img
                                class="wmeta-preview{{ $meta['hasImage'] ? ' is-visible' : '' }}"
                                @if($meta['hasImage']) src="{{ $meta['imageUrl'] }}" @endif
                                alt="{{ $fieldLabels['meta_image'] }}"
                                data-meta-preview
                            >
                            <button
                                type="button"
                                class="wmeta-btn wmeta-btn-danger"
                                data-meta-image-remove
                                title="{{ $removeImageLabel }}"
                                aria-label="{{ $removeImageLabel }}"
                                @if(!$meta['hasImage']) style="display:none" @endif
                            >
                                <i class="fa fa-trash"></i>
                            </button>
                        </div>
                    </div>
                    <input type="hidden" name="remove_meta_image" value="0" data-remove-meta-image>
                    <input type="hidden" value="{{ $meta['imageUrl'] ?? '' }}" data-existing-meta-image>
                    <div class="wmeta-hint">{{ $fieldHints['meta_image'] }}</div>
                    @error('meta_image')<div class="wmeta-error">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="wmeta-submit-wrap">
                <button type="submit" class="wmeta-btn-save">
                    <i class="fa fa-save"></i> {{ $submitButtonLabel }}
                </button>
            </div>
        </form>
    </div>
</div>

@include('center.partials.center_confirm_modal', [
    'id' => 'metaImageDeleteModal',
    'title' => $confirmRemoveImageTitle,
    'message' => $confirmRemoveImageMessage,
    'icon' => 'fa-trash',
    'type' => 'danger',
    'cancelId' => 'metaImageDeleteCancel',
    'confirmId' => 'metaImageDeleteConfirm',
    'confirmText' => $confirmRemoveImageButton,
])

<script>
(() => {
    const fileRoot = document.querySelector('[data-center-form-file]');
    const preview = document.querySelector('[data-meta-preview]');
    const removeBtn = document.querySelector('[data-meta-image-remove]');
    const removeInput = document.querySelector('[data-remove-meta-image]');
    const existingImageInput = document.querySelector('[data-existing-meta-image]');
    const deleteModal = document.getElementById('metaImageDeleteModal');
    const deleteCancel = document.getElementById('metaImageDeleteCancel');
    const deleteConfirm = document.getElementById('metaImageDeleteConfirm');
    const emptyLabel = @json($fileEmptyLabel);
    const hasImageLabel = @json($fileHasImageLabel);

    let existingImage = existingImageInput ? existingImageInput.value : '';

    const extractImageFileName = (imageUrl) => {
        if (!imageUrl) {
            return '';
        }

        try {
            const cleanPath = decodeURIComponent(String(imageUrl).split('?')[0]);
            const parts = cleanPath.split('/').filter(Boolean);
            const baseName = parts[parts.length - 1] || '';

            return baseName.includes('.') ? baseName : '';
        } catch (error) {
            return '';
        }
    };

    const resolveFileLabel = () => {
        if (!existingImage) {
            return emptyLabel;
        }

        return extractImageFileName(existingImage) || hasImageLabel;
    };

    const syncRemoveButton = () => {
        if (!removeBtn) {
            return;
        }

        const fileInput = fileRoot ? fileRoot.querySelector('[data-center-form-file-input]') : null;
        const hasSelectedFile = Boolean(fileInput && fileInput.files && fileInput.files[0]);
        const shouldShow = Boolean(existingImage) || hasSelectedFile || (preview && preview.classList.contains('is-visible'));
        removeBtn.style.display = shouldShow ? 'inline-flex' : 'none';
    };

    const clearMetaImage = () => {
        const fileInput = fileRoot ? fileRoot.querySelector('[data-center-form-file-input]') : null;

        if (fileInput) {
            fileInput.value = '';
        }

        if (window.CenterFormFile && fileRoot) {
            window.CenterFormFile.setFileLabel(fileRoot, emptyLabel, false);
        }

        if (preview) {
            preview.removeAttribute('src');
            preview.classList.remove('is-visible');
        }

        existingImage = '';
        if (existingImageInput) {
            existingImageInput.value = '';
        }

        if (removeInput) {
            removeInput.value = '1';
        }

        syncRemoveButton();
    };

    const closeDeleteModal = () => {
        deleteModal?.classList.remove('is-visible');
        deleteModal?.setAttribute('aria-hidden', 'true');
    };

    const openDeleteModal = () => {
        deleteModal?.classList.add('is-visible');
        deleteModal?.setAttribute('aria-hidden', 'false');
        deleteConfirm?.focus();
    };

    if (fileRoot) {
        fileRoot.addEventListener('center-form-file:change', (event) => {
            const file = event.detail && event.detail.file ? event.detail.file : null;

            if (file) {
                if (removeInput) {
                    removeInput.value = '0';
                }

                if (preview) {
                    const reader = new FileReader();
                    reader.onload = (loadEvent) => {
                        preview.src = loadEvent.target.result;
                        preview.classList.add('is-visible');
                        syncRemoveButton();
                    };
                    reader.readAsDataURL(file);
                } else {
                    syncRemoveButton();
                }

                return;
            }

            if (window.CenterFormFile) {
                window.CenterFormFile.setFileLabel(
                    fileRoot,
                    resolveFileLabel(),
                    Boolean(existingImage)
                );
            }

            if (preview) {
                if (existingImage) {
                    preview.src = existingImage;
                    preview.classList.add('is-visible');
                } else {
                    preview.removeAttribute('src');
                    preview.classList.remove('is-visible');
                }
            }

            syncRemoveButton();
        });
    }

    removeBtn?.addEventListener('click', openDeleteModal);
    deleteCancel?.addEventListener('click', closeDeleteModal);
    deleteConfirm?.addEventListener('click', () => {
        clearMetaImage();
        closeDeleteModal();
    });
    deleteModal?.addEventListener('click', (event) => {
        if (event.target === deleteModal) {
            closeDeleteModal();
        }
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && deleteModal?.classList.contains('is-visible')) {
            closeDeleteModal();
        }
    });

    syncRemoveButton();
})();
</script>
@endsection
