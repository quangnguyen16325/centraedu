@props([
    'icon' => 'fa-folder-open-o',
    'title' => 'Không tìm thấy dữ liệu',
    'description' => 'Thử thay đổi từ khóa hoặc điều kiện lọc để tìm kiếm.',
    'id' => 'noResultFound',
])

<div id="{{ $id }}" {{ $attributes->class(['ctr-empty-state'])->merge(['style' => 'display: none; width: 100%; text-align: center; padding: 48px 24px; background: #FFFFFF; border: 1px dashed #CBD5E1; border-radius: 16px; margin: 18px 0;']) }}>
    <div style="width: 56px; height: 56px; margin: 0 auto 14px; border-radius: 14px; background: #F1F5F9; color: #64748B; display: inline-flex; align-items: center; justify-content: center; font-size: 22px;">
        <i class="fa {{ $icon }}" aria-hidden="true"></i>
    </div>
    <h4 style="font-size: 15.5px; font-weight: 700; color: #0F172A; margin: 0 0 6px;">{{ $title }}</h4>
    <p style="font-size: 13.5px; color: #64748B; margin: 0 auto; max-width: 420px; line-height: 1.55;">{{ $description }}</p>
</div>
