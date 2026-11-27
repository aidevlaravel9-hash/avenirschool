<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * v2 changes. Same as database/sql/v2_update.sql.
 *
 * Every step checks first, so this is safe to run even if you already
 * ran the SQL file by hand (nothing is created twice).
 */
return new class extends Migration
{
    public function up(): void
    {
        // 1. Sliders: subtitle + button
        Schema::table('sliders', function (Blueprint $table) {
            if (! Schema::hasColumn('sliders', 'subtitle')) {
                $table->string('subtitle', 255)->nullable()->after('title');
            }
            if (! Schema::hasColumn('sliders', 'button_name')) {
                $table->string('button_name', 100)->nullable()->after('subtitle');
            }
            if (! Schema::hasColumn('sliders', 'button_link')) {
                $table->string('button_link', 255)->nullable()->after('button_name');
            }
        });

        // 2. FAQs: category
        if (! Schema::hasColumn('faqs', 'category')) {
            Schema::table('faqs', function (Blueprint $table) {
                $table->string('category', 50)->default('About Avenir')->after('id');
            });
        }

        // 3. News & events: new type "announcement"
        if (DB::getDriverName() === 'mysql' || DB::getDriverName() === 'mariadb') {
            DB::statement("ALTER TABLE `news_events` MODIFY `type` ENUM('news','event','announcement') NOT NULL DEFAULT 'news'");
        }

        // 4. Our Signature Programs
        if (! Schema::hasTable('signature_programs')) {
            Schema::create('signature_programs', function (Blueprint $table) {
                $table->id();
                $table->string('title', 200);
                $table->string('subtitle', 255)->nullable();
                $table->longText('description')->nullable();
                $table->string('image', 255)->nullable();
                $table->boolean('show_home')->default(false);
                $table->unsignedInteger('sort_order')->default(0);
                $table->boolean('status')->default(true);
                $table->timestamps();
            });
        }

        // 5. Home page "Admissions Inquiry" form
        if (! Schema::hasTable('admission_inquiries')) {
            Schema::create('admission_inquiries', function (Blueprint $table) {
                $table->id();
                $table->string('parent_name', 150);
                $table->string('email', 190);
                $table->string('phone', 30);
                $table->string('child_name', 150);
                $table->string('grade_apply', 50);
                $table->text('message')->nullable();
                $table->timestamps();
            });
        }

        // 6. Campus master
        if (! Schema::hasTable('campuses')) {
            Schema::create('campuses', function (Blueprint $table) {
                $table->id();
                $table->string('title', 200);
                $table->string('image', 255);
                $table->unsignedInteger('sort_order')->default(0);
                $table->boolean('status')->default(true);
                $table->timestamps();
            });
        }

        // 7. Apply-admission "Application Form"
        if (! Schema::hasTable('admission_applications')) {
            Schema::create('admission_applications', function (Blueprint $table) {
                $table->id();
                $table->string('student_name', 150);
                $table->string('grade_to_join', 50);
                $table->string('father_name', 150);
                $table->string('mother_name', 150);
                $table->string('mother_mobile', 30);
                $table->string('father_mobile', 30);
                $table->timestamps();
            });
        }

        // 8. CBSE mandatory disclosure master
        if (! Schema::hasTable('cbse_disclosures')) {
            Schema::create('cbse_disclosures', function (Blueprint $table) {
                $table->id();
                $table->string('category', 60);
                $table->string('information', 500);
                $table->text('detail')->nullable();
                $table->string('file', 255)->nullable();
                $table->unsignedInteger('sort_order')->default(0);
                $table->boolean('status')->default(true);
                $table->timestamps();
                $table->index('category');
            });
        }

        // 9. Contact us form
        if (! Schema::hasTable('contact_inquiries')) {
            Schema::create('contact_inquiries', function (Blueprint $table) {
                $table->id();
                $table->string('name', 150);
                $table->string('email', 190);
                $table->string('phone', 30);
                $table->string('inquiry_type', 50);
                $table->text('message');
                $table->boolean('mail_sent')->default(false);
                $table->timestamps();
            });
        }

        // 10. Blogs
        if (! Schema::hasTable('blogs')) {
            Schema::create('blogs', function (Blueprint $table) {
                $table->id();
                $table->string('title', 255);
                $table->string('slug', 255)->unique();
                $table->string('image', 255)->nullable();
                $table->longText('description');
                $table->string('meta_title', 255)->nullable();
                $table->string('meta_keyword', 500)->nullable();
                $table->text('meta_description')->nullable();
                $table->longText('head_code')->nullable();
                $table->longText('body_code')->nullable();
                $table->boolean('status')->default(true);
                $table->timestamps();
            });
        }

        // 11. Mail settings (single row)
        if (! Schema::hasTable('mail_settings')) {
            Schema::create('mail_settings', function (Blueprint $table) {
                $table->id();
                $table->string('mailer', 20)->default('smtp');
                $table->string('host', 190)->nullable();
                $table->unsignedInteger('port')->nullable();
                $table->string('username', 190)->nullable();
                $table->text('password')->nullable();
                $table->string('encryption', 10)->nullable();
                $table->string('from_address', 190)->nullable();
                $table->string('from_name', 190)->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        foreach (['mail_settings', 'blogs', 'contact_inquiries', 'cbse_disclosures', 'admission_applications',
                  'campuses', 'admission_inquiries', 'signature_programs'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
