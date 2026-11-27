<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdmissionApplication;
use App\Models\AdmissionInquiry;
use App\Models\CareerApplication;
use App\Models\ContactInquiry;
use App\Models\VisitRequest;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

/**
 * Website form submissions (read only list + view + delete):
 *  - admission-inquiries   : home page "Admissions Inquiry" form
 *  - admission-applications: Apply Admission "Application Form"
 *  - contact-inquiries     : Contact Us form
 */
class InquiryController extends Controller
{
    /** route key => [model, title, list columns, view fields, (optional) where conditions] */
    private const TYPES = [
        'admission-inquiries' => [
            AdmissionInquiry::class, 'Admission inquiries',
            ['parent_name' => "Parent's name", 'email' => 'Email', 'phone' => 'Primary Contact', 'child_name' => "Child's name", 'grade_apply' => 'Grade applying for'],
            ['parent_name' => "Parent's name", 'email' => 'Email', 'phone' => 'Primary Contact', 'secondary_contact' => 'Secondary contact', 'child_name' => "Child's name", 'grade_apply' => 'Grade applying for', 'message' => 'Message'],
        ],
        'admission-applications' => [
            AdmissionApplication::class, 'Apply For Admission',
            ['student_name' => 'Student name', 'grade_to_join' => 'Grade to join', 'father_name' => "Father's name", 'father_mobile' => "Primary Contact", 'mother_mobile' => "Secondary Contact"],
            ['student_name' => 'Student name', 'grade_to_join' => 'Grade to join', 'father_name' => "Father's name", 'mother_name' => "Mother's name", 'father_mobile' => "Primary Contact", 'mother_mobile' => "Secondary Contact"],
        ],
        'visit-requests' => [
            VisitRequest::class, 'Visit requests',
            ['student_name' => 'Student name', 'grade_to_join' => 'Grade to join', 'mother_name' => "Mother's name", 'mother_mobile' => "Mother's mobile", 'father_mobile' => "Father's mobile"],
            ['student_name' => 'Student name', 'grade_to_join' => 'Grade to join', 'mother_name' => "Mother's name", 'mother_mobile' => "Mother's mobile", 'father_name' => "Father's name", 'father_mobile' => "Father's mobile"],
        ],
        'career-teaching' => [
            CareerApplication::class, 'Career - teaching applications',
            ['full_name' => 'Name', 'email' => 'Email', 'mobile' => 'Mobile', 'current_city' => 'City', 'experience' => 'Experience'],
            ['full_name' => 'Full name', 'email' => 'Email', 'mobile' => 'Mobile', 'current_city' => 'Current city',
             'preferred_grades' => 'Preferred grades', 'specialisations' => 'Specialisations', 'other_specialisation' => 'Other specialisation',
             'qualifications' => 'Qualifications', 'experience' => 'Teaching experience', 'recent_organisation' => 'Most recent school', 'cv' => 'CV'],
            ['application_type' => 'teaching'],
        ],
        'career-non-teaching' => [
            CareerApplication::class, 'Career - non-teaching applications',
            ['full_name' => 'Name', 'email' => 'Email', 'mobile' => 'Mobile', 'preferred_department' => 'Department', 'preferred_role' => 'Role'],
            ['full_name' => 'Full name', 'email' => 'Email', 'mobile' => 'Mobile', 'current_city' => 'Current city',
             'preferred_department' => 'Preferred department', 'other_department' => 'Other department', 'preferred_role' => 'Preferred role',
             'qualifications' => 'Qualifications', 'experience' => 'Relevant experience', 'recent_organisation' => 'Most recent employer', 'cv' => 'CV'],
            ['application_type' => 'non_teaching'],
        ],
        'contact-inquiries' => [
            ContactInquiry::class, 'Contact inquiries',
            ['name' => 'Name', 'email' => 'Email', 'phone' => 'Phone', 'inquiry_type' => 'Type of inquiry'],
            ['name' => 'Name', 'email' => 'Email', 'phone' => 'Phone', 'inquiry_type' => 'Type of inquiry', 'message' => 'Message'],
        ],
        'admission-inquiries-popup' => [
            AdmissionApplication::class, 'Apply For Admission popup',
            ['student_name' => 'Student name', 'grade_to_join' => 'Grade to join', 'father_name' => "Father's name", 'father_mobile' => "Primary Contact", 'mother_mobile' => "Secondary Contact"],
            ['student_name' => 'Student name', 'grade_to_join' => 'Grade to join', 'father_name' => "Father's name", 'mother_name' => "Mother's name", 'father_mobile' => "Primary Contact", 'mother_mobile' => "Secondary Contact"],
        ],
    ];

    public function index(Request $request, string $type)
    {
        [$model, $title, $columns] = $this->config($type);

        $search = trim((string) $request->query('q'));
        $items = $this->query($type)
            ->when($search !== '', function ($q) use ($search, $columns) {
                $q->where(function ($q) use ($search, $columns) {
                    foreach (array_keys($columns) as $col) {
                        $q->orWhere($col, 'like', '%' . $search . '%');
                    }
                });
            })
            ->latest()
            ->paginate(\App\Support\ListPerPage::get())->withQueryString();

        return view('admin.inquiries.index', compact('items', 'type', 'title', 'columns', 'search'));
    }

    public function show(string $type, int $id)
    {
        [, $title, , $fields] = $this->config($type);
        $item = $this->query($type)->findOrFail($id);

        return view('admin.inquiries.show', compact('item', 'type', 'title', 'fields'));
    }

    public function destroy(string $type, int $id)
    {
        $item = $this->query($type)->findOrFail($id);

        if ($item instanceof CareerApplication && $item->cv) {
            Storage::disk('local')->delete($item->cv);   // private CV file
        }

        $item->delete();

        return redirect()->route('admin.inquiries.index', $type)->with('success', 'Inquiry deleted.');
    }

    /** Career application CV download (files are private, admin only). */
    public function cv(int $id)
    {
        $item = CareerApplication::findOrFail($id);
        abort_unless($item->cv && Storage::disk('local')->exists($item->cv), 404, 'CV file not found.');

        $name = $item->cv_original_name ?: ('CV-' . $item->full_name . '.' . pathinfo($item->cv, PATHINFO_EXTENSION));

        return Storage::disk('local')->download($item->cv, $name);
    }

    private function query(string $type)
    {
    $config = $this->config($type);

    $query = $config[0]::query()->where($config[4] ?? []);

    if ($type === 'admission-inquiries-popup') {
        $query->where('flag_popup', 1);
    } elseif ($type === 'admission-applications') {
        $query->where('flag_popup', 0);
    }

    return $query;
}

    private function config(string $type): array
    {
        abort_unless(isset(self::TYPES[$type]), 404);

        return self::TYPES[$type];
    }
}
