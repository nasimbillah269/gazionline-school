<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

/**
 * Admin → Courses → Instructors was empty, so course pages showed Gazi Sharif from the code.
 * This adds him as a real instructor (same details and photo) and sets him on every course
 * that has no instructor yet, so it can all be edited from the admin panel.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (DB::table('instructors')->where('name', 'Gazi Sharif')->exists()) {
            return;
        }

        // Own copy of the photo: replacing it in the admin deletes the old file,
        // which must not be the site's message-section photo
        $photo = null;
        $source = public_path('frontend/gos/images/message-avatar.webp');
        if (File::exists($source)) {
            File::ensureDirectoryExists(public_path('medies/instructors'));
            File::copy($source, public_path('medies/instructors/gazi-sharif.webp'));
            $photo = 'medies/instructors/gazi-sharif.webp';
        }

        $id = DB::table('instructors')->insertGetId([
            'name'       => 'Gazi Sharif',
            'title'      => 'BA (Hons) English, MA in ELT, MA in TESOL, B.Ed., M.Ed.',
            'bio'        => "NTRCA Passed & Recommended\nExaminer - Dhaka Education Board\nMaster Trainer (English)",
            'photo'      => $photo,
            'status'     => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('courses')->whereNull('instructor_id')->update(['instructor_id' => $id]);
    }

    public function down(): void
    {
        $id = DB::table('instructors')->where('name', 'Gazi Sharif')->value('id');
        if ($id) {
            DB::table('courses')->where('instructor_id', $id)->update(['instructor_id' => null]);
            DB::table('instructors')->where('id', $id)->delete();
            File::delete(public_path('medies/instructors/gazi-sharif.webp'));
        }
    }
};
