<?php

namespace App\Services;

use App\Models\MonthlyReport;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Throwable;

class ReportAiService
{
    /**
     * يولّد نص "حالة التقدم العام للشهر" اعتماداً على أرقام التقرير الفعلية بالكامل.
     *
     * @return array{summary: string, source: 'ai'|'fallback'}
     */



    public function generateOverallProgress(MonthlyReport $report): array
    {
        $report->loadMissing(['events', 'challenges', 'priorities']);

        $stats = $this->buildStats($report);

        // تجنّب استدعاء الـ API إذا كان التقرير فارغاً تماماً
        if (
            $stats['activities']['count'] === 0
            && $stats['meetings']['count'] === 0
            && $stats['challenges']['count'] === 0
            && $stats['priorities']['count'] === 0
        ) {
            return [
                'summary' => 'لا توجد أنشطة أو اجتماعات أو تحديات أو أولويات مسجلة في هذا التقرير حتى الآن.',
                'source'  => 'fallback',
            ];
        }

        try {
            $cleaned = trim($this->callGemini(
                $this->systemPrompt(),
                $this->buildUserPrompt($stats)
            ));

            if ($cleaned !== '') {
                return [
                    'summary' => $cleaned,
                    'source'  => 'ai',
                ];
            }
        } catch (Throwable $e) {
            Log::warning('ReportAiService (Gemini) failed: ' . $e->getMessage(), [
                'report_id' => $report->id,
                'period'    => $report->report_period,
            ]);
        }

        // خطة بديلة دقيقة تغطي الأقسام الأربعة في حال فشل الاتصال أو بلوغ الحد المؤقت
        return [
            'summary' => $this->buildFallbackSummary($stats),
            'source'  => 'fallback',
        ];
    }

    /**
     * يحسب كل الإحصائيات بدقة في Laravel بدون إرسال أي أسماء أشخاص أو بيانات حساسة.
     */
    private function buildStats(MonthlyReport $report): array
    {
        $activities = $report->events->where('type', 'activity')->values();
        $meetings   = $report->events->where('type', 'meeting')->values();
        $challenges = $report->challenges->values();
        $priorities = $report->priorities->values();

        $activityAttendees = (int) $activities->sum('attendees_count');
        $meetingAttendees  = (int) $meetings->sum('attendees_count');

        return [
            'department_name' => $report->department_name,
            'report_period'   => $report->report_period,
            'total_attendees' => $activityAttendees + $meetingAttendees,

            'activities' => [
                'count'           => $activities->count(),
                'attendees_total' => $activityAttendees,
                'items'           => $activities->map(fn($e) => [
                    'title'     => $e->title,
                    'date'      => $e->event_date?->format('Y-m-d'),
                    'attendees' => $e->attendees_count,
                    'output'    => $e->expected_output,
                ])->all(),
            ],

            'meetings' => [
                'count'           => $meetings->count(),
                'attendees_total' => $meetingAttendees,
                'items'           => $meetings->map(fn($e) => [
                    'title'     => $e->title,
                    'date'      => $e->event_date?->format('Y-m-d'),
                    'attendees' => $e->attendees_count,
                    'output'    => $e->expected_output,
                ])->all(),
            ],

            'challenges' => [
                'count'        => $challenges->count(),
                'high_count'   => $challenges->where('impact_level', 'high')->count(),
                'medium_count' => $challenges->where('impact_level', 'medium')->count(),
                'low_count'    => $challenges->where('impact_level', 'low')->count(),
                'items'        => $challenges->map(fn($c) => [
                    'challenge'          => $c->challenge,
                    'category'           => $c->category,
                    'impact_level'       => $c->impact_level,
                    'current_status'     => $c->current_status,
                    'proposed_solutions' => $c->proposed_solutions,
                ])->all(),
            ],

            'priorities' => [
                'count'           => $priorities->count(),
                'urgent_count'    => $priorities->where('priority', 'urgent')->count(),
                'important_count' => $priorities->where('priority', 'important')->count(),
                'medium_count'    => $priorities->where('priority', 'medium')->count(),
                'avg_progress'    => $priorities->count() > 0
                    ? (int) round($priorities->avg('progress'))
                    : 0,
                'items'           => $priorities->map(fn($p) => [
                    'title'    => $p->title,
                    'priority' => $p->priority,
                    'progress' => (int) $p->progress,
                    'end_date' => $p->end_date?->format('Y-m-d'),
                ])->all(),
            ],
        ];
    }

    private function systemPrompt(): string
    {
        return implode("\n", [
            'أنت مساعد إداري متخصص في صياغة التقارير التنفيذية الشهرية باللغة العربية الفصحى الرسمية.',
            'اكتب فقرة "حالة التقدم العام للشهر" في صورة نص متماسك ومنظّم (من 4 إلى 6 جمل، دون عناوين أو نقاط أو رموز Markdown).',
            'القواعد الصارمة للدقة:',
            '1) استخدم الأرقام الإجمالية المحسوبة في JSON كما هي حرفياً دون تقريب أو تعديل أو إعادة جمع خاطئة.',
            '2) يُمنع منعاً باتاً اختراع أي معلومة أو فعالية أو رقم أو سبب غير مذكور في البيانات.',
            '3) اذكر بوضوح كل الأقسام الأربعة المتوفرة دون إغفال: عدد الأنشطة والفعاليات وحضورها، عدد الاجتماعات وورش العمل وحضورها، عدد التحديات مع إبراز التحديات ذات الأثر المرتفع (high)، وعدد أولويات الشهر التالي مع العاجلة (urgent) ومتوسط الإنجاز.',
            '4) إذا كان أحد الأقسام قيمته 0 فاذكر ذلك باختصار أو وضّح عدم تسجيل بنود فيه خلال الفترة.',
        ]);
    }

    private function buildUserPrompt(array $stats): string
    {
        $json = json_encode($stats, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

        return "البيانات الكاملة والمحسوبة للتقرير الشهري:\n{$json}\n\nاكتب فقرة حالة التقدم العام للشهر بدقة كاملة دون زيادة أو نقصان.";
    }

    private function callGemini(string $system, string $prompt): string
    {
        $apiKey = (string) config('services.report_ai.gemini.key');
        if ($apiKey === '') {
            throw new RuntimeException('GEMINI_API_KEY is not configured in .env.');
        }

        $model = (string) config('services.report_ai.gemini.model', 'gemini-helium');

        $response = Http::timeout(30)
            ->retry(2, 1500, throw: false)
            ->withHeaders([
                'x-goog-api-key' => $apiKey,
                'Content-Type'   => 'application/json',
            ])
            ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent", [
                'systemInstruction' => [
                    'parts' => [['text' => $system]],
                ],
                'contents' => [
                    [
                        'role'  => 'user',
                        'parts' => [['text' => $prompt]],
                    ],
                ],
                'generationConfig' => [
                    // low توازن ممتاز بين الدقة والسرعة، مع مساحة كافية للتوكنز
                    'thinkingConfig'  => ['thinkingLevel' => 'low'],
                    'maxOutputTokens' => 2048,
                ],
            ]);

        $response->throw();

        $parts = $response->json('candidates.0.content.parts', []);

        return collect($parts)
            ->filter(fn($part) => empty($part['thought']) && isset($part['text']))
            ->pluck('text')
            ->implode("\n");
    }

    /**
     * ملخص احتياطي مضبوط يغطي الأقسام الأربعة بالأرقام الدقيقة دون نقص.
     */
    private function buildFallbackSummary(array $stats): string
    {
        $a = $stats['activities'];
        $m = $stats['meetings'];
        $c = $stats['challenges'];
        $p = $stats['priorities'];

        return sprintf(
            'خلال فترة (%s)، نفّذت %s عدد %d من الأنشطة والفعاليات (%d مشاركاً) و%d من الاجتماعات وورش العمل (%d مشاركاً)، بإجمالي حضور بلغ %d مشاركاً. كما تم رصد %d تحديات ومعوقات (مرتفع: %d، متوسط: %d، منخفض: %d). وعلى صعيد أولويات الشهر التالي، أُدرجت %d مهمة (عاجل: %d، هام: %d، متوسط: %d) بمتوسط إنجاز حالي قدره %d%%.',
            $stats['report_period'],
            $stats['department_name'],
            $a['count'],
            $a['attendees_total'],
            $m['count'],
            $m['attendees_total'],
            $stats['total_attendees'],
            $c['count'],
            $c['high_count'],
            $c['medium_count'],
            $c['low_count'],
            $p['count'],
            $p['urgent_count'],
            $p['important_count'],
            $p['medium_count'],
            $p['avg_progress']
        );
    }
}
