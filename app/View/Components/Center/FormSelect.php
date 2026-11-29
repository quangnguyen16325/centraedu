<?php

namespace App\View\Components\Center;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class FormSelect extends Component
{
    public function __construct(
        public readonly string $id,
        public readonly string $name,
        iterable $options = [],
        string|int|null $selected = null,
        public readonly string $placeholder = 'Chọn một mục',
        public readonly ?string $label = null,
        public readonly bool $required = false,
        ?bool $showPlaceholder = null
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
     * Render the center select component.
     *
     * @return View
     */
    public function render(): View
    {
        return view('components.center.form-select');
    }

    /**
     * Normalize select options for the component view.
     *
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
                'attributes' => (array)data_get($option, 'attributes', []),
            ];
        }

        return $normalizedOptions;
    }

    /**
     * Resolve the selected option label.
     *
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
