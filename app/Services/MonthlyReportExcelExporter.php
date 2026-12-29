<?php

namespace App\Services;

use App\Models\MonthlyReport;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MonthlyReportExcelExporter
{
    public function download(MonthlyReport $report): StreamedResponse
    {
        $report->load(['events', 'challenges', 'priorities']);

        $templatePath = storage_path('app/templates/monthly_report_template.xlsx');
        if (! is_file($templatePath)) {
            throw new RuntimeException('ملف قالب التقرير غير موجود في المسار: ' . $templatePath);
        }

        $spreadsheet = IOFactory::load($templatePath);
        $sheet = $spreadsheet->getSheetByName('ورقة1') ?? $spreadsheet->getActiveSheet();
        $sheet->setRightToLeft(true);

        // 1. البيانات الأساسية (B2:B6)
        $sheet->setCellValue('B2', $report->department_name ?: '');
        $sheet->setCellValue('B3', $report->report_period ?: '');
        $sheet->setCellValue('B4', $report->prepared_by ?: '');
        $sheet->setCellValue('B5', $report->submitted_to ?: '');
        $sheet->setCellValue('B6', $report->overall_progress ?: '');
        $sheet->getStyle('B6')->getAlignment()->setWrapText(true);

        // 2. التواقيع بالأسفل (تُعبّأ أولاً قبل أي إدراج صفوف حتى تنزاح تلقائياً)
        if ($report->prepared_by) {
            $sheet->setCellValue('B52', $report->prepared_by);
        }
        if ($report->director_name) {
            $sheet->setCellValue('H54', $report->director_name);
        }

        $activities = $report->events->where('type', 'activity')->values();
        $meetings   = $report->events->where('type', 'meeting')->values();
        $challenges = $report->challenges->values();
        $priorities = $report->priorities->values();

        $impactLabels = [
            'high'   => 'مرتفع',
            'medium' => 'متوسط',
            'low'    => 'منخفض',
        ];

        $priorityLabels = [
            'urgent'    => 'عاجل',
            'important' => 'هام',
            'medium'    => 'متوسط',
        ];

        // 3. تعبئة الأقسام من الأسفل للأعلى حتى لا تتغير أرقام صفوف الأقسام العلوية عند إضافة صفوف زائدة

        // القسم الرابع: أولويات الشهر التالي (الصفوف 40 إلى 46 = 7 صفوف افتراضية)
        $this->fillSection(
            $sheet,
            startRow: 40,
            templateCapacity: 7,
            rows: $priorities->map(fn($item, $i) => [
                'A' => $i + 1,
                'B' => $item->title,
                'C' => $priorityLabels[$item->priority] ?? ($item->priority ?: ''),
                'D' => $item->start_date?->format('Y-m-d') ?? '',
                'E' => $item->end_date?->format('Y-m-d') ?? '',
                'F' => $item->assignee ?: '',
                'G' => $item->expected_output ?: '',
                'H' => ((int) $item->progress) . '%',
                'I' => $item->supporting_entities ?: '',
            ])->all(),
            mergeNotesHI: false
        );

        // القسم الثالث: التحديات والمعوقات (الصفوف 31 إلى 37 = 7 صفوف افتراضية)
        $this->fillSection(
            $sheet,
            startRow: 31,
            templateCapacity: 7,
            rows: $challenges->map(fn($item, $i) => [
                'A' => $i + 1,
                'B' => $item->challenge,
                'C' => $item->category ?: '',
                'D' => $impactLabels[$item->impact_level] ?? ($item->impact_level ?: ''),
                'E' => $item->causes ?: '',
                'F' => $item->expected_impact ?: '',
                'G' => $item->responsible_entity ?: '',
                'H' => $item->current_status ?: '',
                'I' => $item->proposed_solutions ?: '',
            ])->all(),
            mergeNotesHI: false
        );

        // القسم الثاني: الاجتماعات وورش العمل (الصفوف 18 إلى 28 = 11 صفاً افتراضياً، H:I مدمجة)
        $this->fillSection(
            $sheet,
            startRow: 18,
            templateCapacity: 11,
            rows: $meetings->map(fn($item, $i) => [
                'A' => $i + 1,
                'B' => $item->title,
                'C' => $item->event_date?->format('Y-m-d') ?? '',
                'D' => $item->target_audience ?: '',
                'E' => $item->expected_output ?: '',
                'F' => $item->location ?: '',
                'G' => $item->attendees_count ?? 0,
                'H' => $item->notes ?: '',
            ])->all(),
            mergeNotesHI: true
        );

        // القسم الأول: الأنشطة والفعاليات (الصفوف 9 إلى 15 = 7 صفوف افتراضية، H:I مدمجة)
        $this->fillSection(
            $sheet,
            startRow: 9,
            templateCapacity: 7,
            rows: $activities->map(fn($item, $i) => [
                'A' => $i + 1,
                'B' => $item->title,
                'C' => $item->event_date?->format('Y-m-d') ?? '',
                'D' => $item->target_audience ?: '',
                'E' => $item->expected_output ?: '',
                'F' => $item->location ?: '',
                'G' => $item->attendees_count ?? 0,
                'H' => $item->notes ?: '',
            ])->all(),
            mergeNotesHI: true
        );

        $fileName = 'التقرير-الشهري-' . preg_replace('/[^A-Za-z0-9\-_]/', '_', $report->report_period) . '.xlsx';

        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, $fileName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    private function fillSection(
        Worksheet $sheet,
        int $startRow,
        int $templateCapacity,
        array $rows,
        bool $mergeNotesHI
    ): void {
        $count = count($rows);
        $lastTemplateRow = $startRow + $templateCapacity - 1;

        // إذا كانت البيانات أكثر من صفوف القالب، نُدرج صفوفاً إضافية بنفس التنسيق
        if ($count > $templateCapacity) {
            $extra = $count - $templateCapacity;
            $sheet->insertNewRowBefore($lastTemplateRow + 1, $extra);

            for ($r = $lastTemplateRow + 1; $r <= $lastTemplateRow + $extra; $r++) {
                $sheet->duplicateStyle(
                    $sheet->getStyle("A{$lastTemplateRow}:I{$lastTemplateRow}"),
                    "A{$r}:I{$r}"
                );
                if ($mergeNotesHI) {
                    $sheet->mergeCells("H{$r}:I{$r}");
                }
            }
        }

        $totalRowsToProcess = max($count, $templateCapacity);
        $cols = $mergeNotesHI
            ? ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H']
            : ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I'];

        for ($i = 0; $i < $totalRowsToProcess; $i++) {
            $rowNum = $startRow + $i;

            if ($i < $count) {
                foreach ($cols as $col) {
                    $sheet->setCellValue("{$col}{$rowNum}", $rows[$i][$col] ?? '');
                }
            } else {
                // تنظيف أي بقايا في صفوف القالب الفارغة (مثل "-" أو "ال") مع الإبقاء على التسلسل
                $sheet->setCellValue("A{$rowNum}", $i + 1);
                foreach ($cols as $col) {
                    if ($col !== 'A') {
                        $sheet->setCellValue("{$col}{$rowNum}", '');
                    }
                }
            }
        }
    }
}
