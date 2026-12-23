<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class GenerateMonthlyReportCommand extends Command
{
    protected $signature = 'reports:generate-monthly
                            {--period= : فترة التقرير بصيغة YYYY-MM (افتراضياً الشهر الحالي)}
                            {--force : إعادة توليد ملخص الذكاء الاصطناعي حتى لو كان مكتوباً مسبقاً}';

    protected $description = 'إنشاء مسودة التقرير الشهري وتوليد ملخص حالة التقدم العام عبر الذكاء الاصطناعي تلقائياً';

    public function handle(ReportAiService $aiService): int
    {
        $period = $this->option('period') ?: now()->format('Y-m');

        if (! preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $period)) {
            $this->error("صيغة الفترة غير صحيحة ({$period}). استخدم الصيغة YYYY-MM مثل 2026-12.");
            return self::FAILURE;
        }

        // إذا التقرير موجود مسبقاً ما بيتكرر، وإذا مو موجود بينشئ مسودة مجدولة
        $report = MonthlyReport::firstOrCreate(
            ['report_period' => $period],
            [
                'department_name' => 'دائرة التنمية الثقافية - حمص',
                'prepared_by'     => 'النظام التلقائي (مجدول)',
                'generation_type' => 'scheduled',
                'status'          => 'draft',
            ]
        );

        $wasCreated = $report->wasRecentlyCreated;
        $this->info(
            $wasCreated
                ? "تم إنشاء مسودة تقرير جديدة للفترة {$period} (ID: {$report->id})."
                : "تم العثور على تقرير موجود للفترة {$period} (ID: {$report->id})."
        );

        // لا تلمس الملخص المكتوب مسبقاً أو المعتمد إلا إذا استُخدم --force
        if (! $this->option('force') && ($report->status === 'approved' || filled($report->overall_progress))) {
            $this->comment('تم تخطي توليد الملخص لأن التقرير معتمد أو يحتوي على ملخص مسبق. استخدم --force للتحديث.');
            return self::SUCCESS;
        }

        $result = $aiService->generateOverallProgress($report);

        $report->update([
            'overall_progress' => $result['summary'],
        ]);

        if ($result['source'] === 'ai') {
            $this->info('تم توليد حالة التقدم العام عبر الذكاء الاصطناعي وحفظها بنجاح.');
        } else {
            $this->warn('تم استخدام الملخص الإحصائي الاحتياطي (البيانات غير كافية أو تعذّر الاتصال بالـ AI).');
        }

        return self::SUCCESS;
    }
}
