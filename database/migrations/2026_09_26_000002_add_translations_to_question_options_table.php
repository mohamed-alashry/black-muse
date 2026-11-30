<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('question_options', function (Blueprint $table) {
            $table->json('label_translations')->nullable();
        });

        DB::table('question_options')
            ->join('questions', 'questions.id', '=', 'question_options.question_id')
            ->whereIn('questions.type', ['select', 'radio', 'checkbox'])
            ->select('question_options.id', 'question_options.label')
            ->orderBy('question_options.id')
            ->chunk(100, function ($options): void {
                foreach ($options as $option) {
                    $arabicLabels = [
                        '30 * 22 CM' => '30 × 22 سم',
                        '20 * 40 CM' => '20 × 40 سم',
                        '38 * 25 CM' => '38 × 25 سم',
                        '30 * 45 CM' => '30 × 45 سم',
                        '50 * 25 CM' => '50 × 25 سم',
                        '60 * 30 CM' => '60 × 30 سم',
                        '30 * 80 CM' => '30 × 80 سم',
                        '10' => '10',
                        '25' => '25',
                        'Plastice' => 'بلاستيك',
                        'Wood' => 'خشب',
                        'Leather' => 'جلد',
                        'Fabric' => 'قماش',
                        'photoshop only' => 'فوتوشوب فقط',
                        'photoshop and design' => 'فوتوشوب وتصميم',
                        'design only' => 'تصميم فقط',
                        'printing only' => 'طباعة فقط',
                        'yes' => 'نعم',
                        'no' => 'لا',
                        'leather' => 'جلد',
                        'linen' => 'كتان',
                    ];
                    $translations = ['en' => $option->label];
                    if (isset($arabicLabels[$option->label])) {
                        $translations['ar'] = $arabicLabels[$option->label];
                    }

                    DB::table('question_options')->where('id', $option->id)->update([
                        'label_translations' => json_encode($translations, JSON_UNESCAPED_UNICODE),
                    ]);
                }
            });
    }

    public function down(): void
    {
        Schema::table('question_options', function (Blueprint $table) {
            $table->dropColumn('label_translations');
        });
    }
};
