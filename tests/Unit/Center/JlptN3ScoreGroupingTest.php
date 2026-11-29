<?php

namespace Tests\Unit\Center;

use App\Handler\Center\KiemTraCuoiHocPhan\KiemTraCuoiHocPhanHandler;
use ReflectionClass;
use ReflectionMethod;
use Tests\TestCase;

class JlptN3ScoreGroupingTest extends TestCase
{
    /**
     * Assign N3 grammar points to language knowledge and keep reading within its limit.
     *
     * @return void
     */
    public function testN3GrammarAndReadingMondaisUseSeparateScoreGroups(): void
    {
        $handler = (new ReflectionClass(KiemTraCuoiHocPhanHandler::class))->newInstanceWithoutConstructor();
        $resolveSkill = new ReflectionMethod(KiemTraCuoiHocPhanHandler::class, 'resolveJlptSkillKey');
        $buildSummary = new ReflectionMethod(KiemTraCuoiHocPhanHandler::class, 'buildJlptSkillSummary');

        foreach ([
            ['jlpt_bunpou_dokkai', 'Ngữ pháp - Đọc hiểu', 'reading'],
            ['custom_section', '文法–読解', 'custom'],
        ] as [$sectionCode, $sectionName, $sectionSkillCode]) {
            $rows = [
                ['skill_key' => 'knowledge', 'total_points' => 35, 'earned_points' => 28],
            ];

            foreach ([
                [1, '文法 問題1', 8],
                [2, '文法 問題2', 8],
                [3, '文法 問題3', 9],
                [4, '問題4 内容理解', 20],
                [5, '問題5 内容理解', 20],
                [6, '問題6 情報検索', 20],
            ] as [$order, $label, $points]) {
                $rows[] = [
                    'skill_key' => $resolveSkill->invoke($handler, $sectionCode, $label, $order, 'n3', $sectionSkillCode, $sectionName),
                    'total_points' => $points,
                    'earned_points' => $points,
                ];
            }

            $rows[] = ['skill_key' => 'listening', 'total_points' => 60, 'earned_points' => 29.75];
            $summary = collect($buildSummary->invoke($handler, $rows))->keyBy('skill_key');

            $this->assertSame(60.0, $summary['knowledge']['total_points']);
            $this->assertSame(53.0, $summary['knowledge']['earned_points']);
            $this->assertSame(60.0, $summary['reading']['total_points']);
            $this->assertSame(60.0, $summary['reading']['earned_points']);
            $this->assertSame(29.75, $summary['listening']['earned_points']);
        }
    }

    /**
     * Keep other JLPT levels and separate N3 sections on their existing paths.
     *
     * @return void
     */
    public function testN3RuleDoesNotChangeOtherSectionsOrLevels(): void
    {
        $handler = (new ReflectionClass(KiemTraCuoiHocPhanHandler::class))->newInstanceWithoutConstructor();
        $resolveSkill = new ReflectionMethod(KiemTraCuoiHocPhanHandler::class, 'resolveJlptSkillKey');

        foreach ([
            ['jlpt_moji_goi', 'Mondai 3', 3, 'n3', 'vocabulary', 'Chữ - Từ vựng', 'knowledge'],
            ['jlpt_dokkai', 'Mondai 1', 1, 'n3', 'reading', 'Đọc hiểu', 'reading'],
            ['jlpt_choukai', 'Mondai 1', 1, 'n3', 'listening', 'Nghe hiểu', 'listening'],
            ['jlpt_bunpou_dokkai', 'Mondai 3', 3, 'n4', 'reading', 'Ngữ pháp - Đọc hiểu', 'reading'],
            ['jlpt_bunpou_dokkai', 'Mondai 3', 3, 'n5', 'reading', 'Ngữ pháp - Đọc hiểu', 'reading'],
            ['jlpt_knowledge_reading', 'Mondai 3', 3, 'n2', 'reading', '文法–読解', 'knowledge'],
            ['jlpt_knowledge_reading', 'Mondai 8', 8, 'n1', 'reading', '文法–読解', 'reading'],
        ] as [$sectionCode, $label, $order, $level, $skillCode, $sectionName, $expected]) {
            $this->assertSame(
                $expected,
                $resolveSkill->invoke($handler, $sectionCode, $label, $order, $level, $skillCode, $sectionName)
            );
        }
    }
}
