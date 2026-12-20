<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\CourseCategory;
use Illuminate\Database\Seeder;

/**
 * Adds the "Human Resource Excellence" category (shown first) and its courses.
 * Safe to run more than once: existing rows (matched by slug) are left untouched.
 *
 *   php artisan db:seed --class=HrCoursesSeeder
 */
class HrCoursesSeeder extends Seeder
{
    public function run(): void
    {
        $category = CourseCategory::where('slug', 'human-resource-excellence')->first();

        if (!$category) {
            // Push existing categories down so HR is the first category.
            CourseCategory::query()->increment('sort');
            $category = CourseCategory::create([
                'name'        => 'Human Resource Excellence',
                'slug'        => 'human-resource-excellence',
                'icon'        => 'bi-people',
                'description' => 'Practical HR, administration, payroll, labour law and talent management courses for HR professionals.',
                'sort'        => 0,
                'status'      => true,
            ]);

            // Web Development goes to the end of the list.
            CourseCategory::where('slug', 'web-development')
                ->update(['sort' => (int) CourseCategory::max('sort') + 1]);
        }

        $courses = [
            [
                'title'    => 'HR & Admin Fundamentals',
                'subtitle' => 'Build a strong foundation in human resource and office administration practices.',
                'level'    => 'Beginner', 'price' => 3000, 'old_price' => 5000, 'duration' => '20h',
                'learn'    => ['Core HR functions and the HR lifecycle', 'Personnel files, HR documentation and policies', 'Leave, attendance and basic admin processes', 'Role of HR & Admin in an organization'],
            ],
            [
                'title'    => 'Professional HR Management',
                'subtitle' => 'End-to-end HR management skills for working HR professionals.',
                'level'    => 'Intermediate', 'price' => 5000, 'old_price' => 8000, 'duration' => '30h',
                'learn'    => ['HR planning and organization structure', 'Policy design and HR operations', 'Employee relations and engagement', 'HR metrics and reporting'],
            ],
            [
                'title'    => 'Recruitment & Talent Acquisition',
                'subtitle' => 'Attract, assess and hire the right people efficiently.',
                'level'    => 'All Levels', 'price' => 3500, 'old_price' => 6000, 'duration' => '18h',
                'learn'    => ['Job analysis, JD and JS writing', 'Sourcing channels and employer branding', 'Structured interviews and assessments', 'Offer, onboarding and hiring metrics'],
            ],
            [
                'title'    => 'Payroll, Compensation & Benefits',
                'subtitle' => 'Design salary structures and run accurate payroll.',
                'level'    => 'Intermediate', 'price' => 4000, 'old_price' => 6500, 'duration' => '22h',
                'learn'    => ['Salary structure and grade design', 'Payroll processing, deductions and tax basics', 'Benefits, allowances and incentives', 'Final settlement and payroll compliance'],
            ],
            [
                'title'    => 'Labour Law & Industrial Relations',
                'subtitle' => 'Understand Bangladesh Labour Act and manage workplace relations.',
                'level'    => 'All Levels', 'price' => 4000, 'old_price' => 6500, 'duration' => '20h',
                'learn'    => ['Key provisions of the Bangladesh Labour Act & Rules', 'Disciplinary process, show cause and domestic enquiry', 'Termination, dismissal and benefits', 'Trade unions, grievances and dispute resolution'],
            ],
            [
                'title'    => 'Performance Management System (PMS)',
                'subtitle' => 'Set goals, measure performance and drive results.',
                'level'    => 'Intermediate', 'price' => 3500, 'old_price' => 6000, 'duration' => '16h',
                'learn'    => ['KPI and KRA setting', 'Appraisal methods and rating systems', 'Feedback, coaching and PIP', 'Linking performance to reward'],
            ],
            [
                'title'    => 'Strategic HR Business Partner (HRBP)',
                'subtitle' => 'Align HR with business strategy as a trusted partner.',
                'level'    => 'Advanced', 'price' => 6000, 'old_price' => 10000, 'duration' => '24h',
                'learn'    => ['The HRBP role and business acumen', 'Workforce planning and organization design', 'Change management and culture', 'HR analytics for decision making'],
            ],
            [
                'title'    => 'Office Administration & Facility Management',
                'subtitle' => 'Run offices, assets, vendors and facilities smoothly.',
                'level'    => 'All Levels', 'price' => 3000, 'old_price' => 5000, 'duration' => '16h',
                'learn'    => ['Office management and admin SOPs', 'Asset, inventory and vendor management', 'Facility, security and maintenance', 'Travel, events and admin budgeting'],
            ],
            [
                'title'    => 'PGD in Human Resource Management',
                'subtitle' => 'A comprehensive post-graduate diploma programme in HRM.',
                'level'    => 'Beginner to Advanced', 'price' => 25000, 'old_price' => 35000, 'duration' => '6 months',
                'learn'    => ['Complete HRM: recruitment to separation', 'Compensation, payroll and labour law', 'PMS, training and development', 'Strategic HRM and HR analytics'],
            ],
        ];

        $sort = (int) Course::max('sort');
        foreach ($courses as $c) {
            $slug = \Illuminate\Support\Str::slug($c['title']);
            if (Course::where('slug', $slug)->exists()) {
                continue;
            }
            Course::create([
                'category_id'      => $category->id,
                'title'            => $c['title'],
                'slug'             => $slug,
                'subtitle'         => $c['subtitle'],
                'description'      => '<p>' . e($c['subtitle']) . '</p>',
                'type'             => 'paid',
                'price'            => $c['price'],
                'old_price'        => $c['old_price'],
                'level'            => $c['level'],
                'language'         => 'Bangla',
                'duration'         => $c['duration'],
                'learn_points'     => $c['learn'],
                'requirements'     => ['Basic computer and internet skills', 'Interest in building a career in HR & Admin'],
                'featured'         => false,
                'status'           => 'active',
                'meta_title'       => $c['title'] . ' | Gazi Online School',
                'meta_description' => $c['subtitle'],
                'sort'             => ++$sort,
            ]);
        }
    }
}
