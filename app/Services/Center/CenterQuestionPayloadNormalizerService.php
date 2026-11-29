<?php

namespace App\Services\Center;

class CenterQuestionPayloadNormalizerService
{
    /**
     * Normalize question type, options, matching pairs, and correct answer fields.
     *
     * @param array $data
     * @param object|null $existing
     *
     * @return array
     */
    public function normalize(array $data, ?object $existing = null): array
    {
        $rawLoai = (string)($data['loai'] ?? ($existing->loai ?? 'CHON_MOT'));
        $loaiMap = [
            'tu_luan_dai' => 'TL_DAI',
            'tu_luan_ngan' => 'TL_NGAN',
            'trac_nghiem' => 'CHON_MOT',
            'nhieu_dap_an' => 'CHON_NHIEU',
            'dung_sai' => 'DUNG_SAI',
            'noi_cap' => 'NOI',
            'matching' => 'NOI',
            'audio' => 'AUDIO_TRAC_NGHIEM',
            'audio_trac_nghiem' => 'AUDIO_TRAC_NGHIEM',
            'dien_khuyet' => 'DIEN_KHUYET',
        ];
        $loai = $loaiMap[strtolower($rawLoai)] ?? strtoupper($rawLoai);

        $letters = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H'];

        $dapAnA = isset($data['dap_an_a']) ? trim((string)$data['dap_an_a']) : ($existing->dap_an_a ?? null);
        $dapAnB = isset($data['dap_an_b']) ? trim((string)$data['dap_an_b']) : ($existing->dap_an_b ?? null);
        $dapAnC = isset($data['dap_an_c']) ? trim((string)$data['dap_an_c']) : ($existing->dap_an_c ?? null);
        $dapAnD = isset($data['dap_an_d']) ? trim((string)$data['dap_an_d']) : ($existing->dap_an_d ?? null);
        $dapAnDung = isset($data['dap_an_dung']) ? $data['dap_an_dung'] : ($existing->dap_an_dung ?? null);

        $optionsJson = $data['options_json'] ?? ($existing->options_json ?? null);
        $pairsJson = $data['pairs_json'] ?? ($existing->pairs_json ?? null);

        if (isset($data['options']) && is_array($data['options'])) {
            $parsedOptions = [];
            $correctLetters = [];

            foreach ($data['options'] as $idx => $opt) {
                if (!is_array($opt)) {
                    continue;
                }

                $txt = trim((string)($opt['text'] ?? ($opt['content'] ?? '')));
                $img = trim((string)($opt['image'] ?? ''));

                if ('' === $txt && '' === $img) {
                    continue;
                }

                $letter = $letters[$idx] ?? (string)($idx + 1);
                $isCorrect = !empty($opt['is_correct']);

                if ($isCorrect) {
                    $correctLetters[] = $letter;
                }

                $parsedOptions[] = [
                    'label' => $letter,
                    'text' => $txt,
                    'image' => $img ?: null,
                    'is_correct' => $isCorrect,
                ];
            }

            if (!empty($parsedOptions)) {
                $dapAnA = $parsedOptions[0]['text'] ?? null;
                $dapAnB = $parsedOptions[1]['text'] ?? null;
                $dapAnC = $parsedOptions[2]['text'] ?? null;
                $dapAnD = $parsedOptions[3]['text'] ?? null;
                $optionsJson = json_encode($parsedOptions, JSON_UNESCAPED_UNICODE);

                if (!empty($correctLetters)) {
                    $dapAnDung = ('CHON_NHIEU' === $loai) ? implode(',', $correctLetters) : ($correctLetters[0] ?? null);
                }
            }
        } elseif (isset($data['answers']) && is_array($data['answers'])) {
            $filteredAnswers = [];

            foreach ($data['answers'] as $ans) {
                $trimmed = trim((string)$ans);

                if ('' !== $trimmed) {
                    $filteredAnswers[] = $trimmed;
                }
            }

            if (!empty($filteredAnswers)) {
                $dapAnA = $filteredAnswers[0] ?? null;
                $dapAnB = $filteredAnswers[1] ?? null;
                $dapAnC = $filteredAnswers[2] ?? null;
                $dapAnD = $filteredAnswers[3] ?? null;

                $optionsList = [];

                foreach ($filteredAnswers as $idx => $ansText) {
                    $letter = $letters[$idx] ?? (string)($idx + 1);
                    $optionsList[] = [
                        'label' => $letter,
                        'text' => $ansText,
                        'is_correct' => false,
                    ];
                }
                $optionsJson = json_encode($optionsList, JSON_UNESCAPED_UNICODE);
            }
        }

        if (!empty($data['pairs']) && is_array($data['pairs'])) {
            $pairs = [];

            foreach ($data['pairs'] as $pair) {
                if (!is_array($pair)) {
                    continue;
                }

                $left = trim((string)($pair['left'] ?? ($pair['text_left'] ?? '')));
                $right = trim((string)($pair['right'] ?? ($pair['text_right'] ?? '')));

                if ('' !== $left || '' !== $right) {
                    $pairs[] = [
                        'left' => $left,
                        'right' => $right,
                    ];
                }
            }

            if (!empty($pairs)) {
                $pairsJson = json_encode($pairs, JSON_UNESCAPED_UNICODE);
            }
        } elseif (!empty($data['match_left']) && is_array($data['match_left']) && !empty($data['match_right']) && is_array($data['match_right'])) {
            $pairs = [];

            foreach ($data['match_left'] as $idx => $left) {
                $left = trim((string)$left);
                $right = trim((string)($data['match_right'][$idx] ?? ''));

                if ('' !== $left || '' !== $right) {
                    $pairs[] = [
                        'left' => $left,
                        'right' => $right,
                    ];
                }
            }

            if (!empty($pairs)) {
                $pairsJson = json_encode($pairs, JSON_UNESCAPED_UNICODE);
            }
        }

        if (in_array($loai, ['CHON_MOT', 'AUDIO_TRAC_NGHIEM'], true)) {
            if (is_numeric($dapAnDung) && isset($letters[(int)$dapAnDung])) {
                $dapAnDung = $letters[(int)$dapAnDung];
            } elseif (is_string($dapAnDung)) {
                $dapAnDung = strtoupper(trim($dapAnDung));
            }
        } elseif ('CHON_NHIEU' === $loai) {
            if (is_array($dapAnDung)) {
                $mapped = [];

                foreach ($dapAnDung as $val) {
                    if (is_numeric($val) && isset($letters[(int)$val])) {
                        $mapped[] = $letters[(int)$val];
                    } elseif (is_string($val)) {
                        $mapped[] = strtoupper(trim($val));
                    }
                }
                $dapAnDung = implode(',', array_values(array_unique(array_filter($mapped))));
            } elseif (is_string($dapAnDung)) {
                $dapAnDung = strtoupper(trim($dapAnDung));
            }
        } elseif ('DUNG_SAI' === $loai) {
            $dapAnA = 'Đúng';
            $dapAnB = 'Sai';
            $dapAnC = null;
            $dapAnD = null;

            if (isset($data['dap_an_dung_tf'])) {
                $dapAnDung = strtoupper(trim((string)$data['dap_an_dung_tf']));
            }

            if (!in_array(strtoupper((string)$dapAnDung), ['A', 'B'], true)) {
                $dapAnDung = 'A';
            }
        } elseif (in_array($loai, ['TL_NGAN', 'TL_DAI', 'GHI_AM'], true)) {
            if (isset($data['dap_an_dung_essay'])) {
                $dapAnDung = trim((string)$data['dap_an_dung_essay']);
            }
        } elseif ('DIEN_KHUYET' === $loai) {
            if (isset($data['dap_an_dung_blank'])) {
                $dapAnDung = trim((string)$data['dap_an_dung_blank']);
            }
        }

        return [
            'loai' => $loai,
            'dap_an_a' => $dapAnA,
            'dap_an_b' => $dapAnB,
            'dap_an_c' => $dapAnC,
            'dap_an_d' => $dapAnD,
            'dap_an_dung' => is_string($dapAnDung) ? $dapAnDung : (null !== $dapAnDung ? (string)$dapAnDung : null),
            'options_json' => $optionsJson,
            'pairs_json' => $pairsJson,
        ];
    }
}
