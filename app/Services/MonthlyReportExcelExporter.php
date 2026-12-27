use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

$templatePath = storage_path('app/templates/monthly_report_template.xlsx');
if (! is_file($templatePath)) {
throw new \RuntimeException('ملف قالب Excel غير موجود: ' . $templatePath);
}

$spreadsheet = IOFactory::load($templatePath);

// مثال تعبئة ورقة الملخص حسب إحداثيات القالب
$summary = $spreadsheet->getSheetByName('ملخص التقرير') ?? $spreadsheet->getActiveSheet();
$summary->setRightToLeft(true);
$summary->setCellValue('B1', $report->department_name);
$summary->setCellValue('B2', $report->report_period);
$summary->setCellValue('B3', $report->prepared_by ?: '—');
$summary->setCellValue('B4', $report->submitted_to ?: '—');
$summary->setCellValue('B5', $report->director_name ?: '—');
$summary->setCellValue('B6', $report->status === 'approved' ? 'معتمد' : 'مسودة');
$summary->setCellValue('B7', $report->overall_progress ?: '—');