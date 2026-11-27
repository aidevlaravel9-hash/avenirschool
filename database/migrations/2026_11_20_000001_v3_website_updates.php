<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * v3 changes. Same as database/sql/v3_update.sql.
 * Every step checks first, so it is safe to run after the SQL file.
 */
return new class extends Migration
{
    public function up(): void
    {
        // 0. Admission inquiry: secondary contact (you already added this column)
        if (! Schema::hasColumn('admission_inquiries', 'secondary_contact')) {
            Schema::table('admission_inquiries', function (Blueprint $table) {
                $table->string('secondary_contact', 20)->nullable()->after('phone');
            });
        }

        // 1. Alumni master
        if (! Schema::hasTable('alumni')) {
            Schema::create('alumni', function (Blueprint $table) {
                $table->id();
                $table->string('name', 150);
                $table->string('year_of_passing', 10);
                $table->string('photo', 255)->nullable();
                $table->longText('description')->nullable();
                $table->unsignedInteger('sort_order')->default(0);
                $table->boolean('status')->default(true);
                $table->timestamps();
            });
        }

        // 2. Career page: Teaching + Non-Teaching applications
        if (! Schema::hasTable('career_applications')) {
            Schema::create('career_applications', function (Blueprint $table) {
                $table->id();
                $table->string('application_type', 20);          // teaching | non_teaching
                $table->string('full_name', 150);
                $table->string('email', 190);
                $table->string('mobile', 20);
                $table->string('current_city', 120);
                $table->text('preferred_grades')->nullable();    // teaching
                $table->text('specialisations')->nullable();     // teaching
                $table->string('other_specialisation', 150)->nullable();
                $table->string('preferred_department', 150)->nullable(); // non-teaching
                $table->string('other_department', 150)->nullable();
                $table->string('preferred_role', 150)->nullable();
                $table->string('qualifications', 255);
                $table->string('experience', 50);
                $table->string('recent_organisation', 190)->nullable(); // most recent school / employer
                $table->string('cv', 255);
                $table->string('cv_original_name', 255)->nullable();
                $table->timestamps();
                $table->index('application_type');
            });
        }

        // 3. Schedule a visit
        if (! Schema::hasTable('visit_requests')) {
            Schema::create('visit_requests', function (Blueprint $table) {
                $table->id();
                $table->string('student_name', 150);
                $table->string('grade_to_join', 50);
                $table->string('mother_name', 150);
                $table->string('mother_mobile', 30);
                $table->string('father_name', 150);
                $table->string('father_mobile', 30);
                $table->timestamps();
            });
        }

        // 4. Page SEO master (edit only)
        if (! Schema::hasTable('page_metas')) {
            Schema::create('page_metas', function (Blueprint $table) {
                $table->id();
                $table->string('page_key', 100)->unique();
                $table->string('page_name', 150);
                $table->string('meta_title', 255)->nullable();
                $table->string('meta_keyword', 500)->nullable();
                $table->text('meta_description')->nullable();
                $table->longText('head_code')->nullable();
                $table->longText('body_code')->nullable();
                $table->unsignedInteger('sort_order')->default(0);
                $table->timestamps();
            });
        }

        $now = now();
        foreach (\App\Models\PageMeta::PAGES as $i => [$key, $name]) {
            DB::table('page_metas')->insertOrIgnore([
                'page_key' => $key, 'page_name' => $name, 'sort_order' => $i + 1,
                'created_at' => $now, 'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        foreach (['page_metas', 'visit_requests', 'career_applications', 'alumni'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
