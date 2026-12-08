<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('school_settings', function (Blueprint $table) {
            $table->string('spmb_title')->nullable()->after('elearning_url');
            $table->text('spmb_wave_1')->nullable()->after('spmb_title');
            $table->text('spmb_wave_2')->nullable()->after('spmb_wave_1');
            $table->text('spmb_wave_3')->nullable()->after('spmb_wave_2');
            $table->text('spmb_requirements')->nullable()->after('spmb_wave_3');
            $table->string('spmb_form_url')->nullable()->after('spmb_requirements');
            $table->string('spmb_service_hours')->nullable()->after('spmb_form_url');
            $table->string('spmb_wa_1_name')->nullable()->after('spmb_service_hours');
            $table->string('spmb_wa_1_number')->nullable()->after('spmb_wa_1_name');
            $table->string('spmb_wa_2_name')->nullable()->after('spmb_wa_1_number');
            $table->string('spmb_wa_2_number')->nullable()->after('spmb_wa_2_name');
        });
    }

    public function down(): void
    {
        Schema::table('school_settings', function (Blueprint $table) {
            $table->dropColumn([
                'spmb_title',
                'spmb_wave_1',
                'spmb_wave_2',
                'spmb_wave_3',
                'spmb_requirements',
                'spmb_form_url',
                'spmb_service_hours',
                'spmb_wa_1_name',
                'spmb_wa_1_number',
                'spmb_wa_2_name',
                'spmb_wa_2_number',
            ]);
        });
    }
};
