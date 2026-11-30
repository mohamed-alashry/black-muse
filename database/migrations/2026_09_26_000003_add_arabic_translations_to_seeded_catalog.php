<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $translations = [
            'services' => [
                'name' => ['Bindery' => 'التجليد', 'Lab' => 'المعمل', 'Weddings' => 'حفلات الزفاف', 'Party' => 'الحفلات'],
            ],
            'packages' => [
                'name' => ['ELEGANT BOX' => 'صندوق أنيق', 'Album Package' => 'باقة الألبوم', 'Gold Package' => 'الباقة الذهبية', 'Silver Package' => 'الباقة الفضية', 'Basic Package' => 'الباقة الأساسية'],
            ],
            'features' => [
                'name' => [
                    'one photographer' => 'مصور واحد', 'Prints' => 'مطبوعات', 'video' => 'فيديو', 'drone' => 'تصوير بالطائرة المسيرة',
                    'Extra photographer' => 'مصور إضافي', '20 * 30 without carvings' => '20 × 30 بدون حفر',
                    '20 * 30 with carvings' => '20 × 30 مع حفر', 'USB box without carvings' => 'صندوق USB بدون حفر',
                    'USB box with carvings' => 'صندوق USB مع حفر', 'Photos box without carvings' => 'صندوق صور بدون حفر',
                    'Photos box with carvings' => 'صندوق صور مع حفر', '10 Pages' => '10 صفحات',
                    '15 Pages' => '15 صفحة', '20 Pages' => '20 صفحة',
                ],
            ],
            'questions' => [
                'text' => [
                    'Name of the Bride & Groom or client' => 'اسم العميل', 'Album size' => 'مقاس الألبوم',
                    'Pages count' => 'عدد الصفحات', 'Color' => 'اللون', 'Materials' => 'الخامات', 'Date' => 'التاريخ',
                    'Kind of service' => 'نوع الخدمة', 'Images' => 'الصور', 'Location' => 'الموقع', 'Time' => 'الوقت',
                    'Separate Hall for Men' => 'هل توجد قاعة منفصلة للرجال؟', 'Choose leather material' => 'اختر خامة الجلد',
                    'Choose linen material' => 'اختر خامة الكتان', 'Choose Catalog' => 'اختر الكتالوج',
                ],
            ],
        ];

        foreach ($translations as $table => $columns) {
            foreach ($columns as $column => $knownTranslations) {
                DB::table($table)->select(['id', $column])->orderBy('id')->chunk(100, function ($rows) use ($table, $column, $knownTranslations): void {
                    foreach ($rows as $row) {
                        $values = json_decode($row->{$column}, true);
                        if (! is_array($values)) {
                            $values = ['en' => $row->{$column}];
                        }
                        $arabic = $knownTranslations[$values['en'] ?? ''] ?? null;
                        if ($arabic === null) {
                            continue;
                        }
                        if ($table === 'questions' && $column === 'text' && $values['en'] === 'Name of the Bride & Groom or client') {
                            $values['en'] = 'Client name';
                        }
                        $values['ar'] ??= $arabic;

                        DB::table($table)->where('id', $row->id)->update([
                            $column => json_encode($values, JSON_UNESCAPED_UNICODE),
                        ]);
                    }
                });
            }
        }
    }

    public function down(): void
    {
        // Keep translations already added or edited in the admin panel.
    }
};
