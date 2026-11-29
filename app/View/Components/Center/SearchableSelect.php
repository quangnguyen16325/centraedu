<?php

namespace App\View\Components\Center;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class SearchableSelect extends Component
{
    public function __construct(
        public readonly string $id,
        public readonly string $name,
        iterable $options = [],
        string|int|null $selected = null,
        public readonly string $placeholder = 'Chọn một mục',
        public readonly ?string $label = null,
        public readonly bool $required = false,
        ?bool $showPlaceholder = null,
        public readonly string $searchPlaceholder = 'Gõ để tìm kiếm...',
        public readonly string $emptyText = 'Không tìm thấy kết quả phù hợp'
    ) {
        $this->selected = (string)($selected ?? '');
        $this->options = $this->normalizeOptions($options);

        $hasEmptyValueOption = false;
        foreach ($this->options as $option) {
            if ($option['value'] === '') {
                $hasEmptyValueOption = true;
                break;
            }
        }

        $this->showPlaceholder = $showPlaceholder ?? !$hasEmptyValueOption;
        $this->selectedLabel = $this->resolveSelectedLabel();
    }

    public string $selected;

    public array $options;

    public bool $showPlaceholder;

    public string $selectedLabel;

    /**
     * @return View
     */
    public function render(): View
    {
        return view('components.center.searchable-select');
    }

    /**
     * @param iterable $options
     *
     * @return array
     */
    private function normalizeOptions(iterable $options): array
    {
        $normalizedOptions = [];

        foreach ($options as $option) {
            $value = (string)data_get($option, 'value', '');
            $label = (string)data_get($option, 'label', '');

            $normalizedOptions[] = [
                'value' => $value,
                'label' => $label,
                'title' => (string)data_get($option, 'title', $label),
                'keywords' => (string)data_get($option, 'keywords', $label),
                'attributes' => (array)data_get($option, 'attributes', []),
            ];
        }

        return $normalizedOptions;
    }

    /**
     * @return string
     */
    private function resolveSelectedLabel(): string
    {
        foreach ($this->options as $option) {
            if ($option['value'] === $this->selected) {
                return $option['label'];
            }
        }

        return $this->placeholder;
    }
}
