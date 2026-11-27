<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Mail\ContactInquiryMail;
use App\Models\AdmissionApplication;
use App\Models\AdmissionInquiry;
use App\Models\CareerApplication;
use App\Models\ContactInquiry;
use App\Models\MailSetting;
use App\Models\VisitRequest;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

/**
 * Website forms. Pages send them with JavaScript (fetch) and show a
 * SweetAlert message. Without JavaScript the form posts normally and
 * the page reloads with the same message.
 */
class FormController extends Controller
{
    private const PHONE = ['required', 'string', 'min:7', 'max:20', 'regex:/^[0-9+\-\s()]+$/'];

    /** Home page "Admissions Inquiry" form */
    public function admissionInquiry(Request $request)
    {
       
        $data = $request->validate([
            'parent_name' => 'required|string|max:150',
            'email'       => 'required|email|max:190',
            'Secondary_Contact' => 'nullable|string|max:20',
            'phone'       => self::PHONE,
            'child_name'  => 'required|string|max:150',
            'grade'       => 'required|string|max:50',
            'message'     => 'nullable|string|max:3000',
        ], [], $this->labels());

        AdmissionInquiry::create([
            'parent_name' => $data['parent_name'],
            'email'       => $data['email'],
            'phone'       => $data['phone'],
            'secondary_contact' => $data['Secondary_Contact'] ?? null,
            'child_name'  => $data['child_name'],
            'grade_apply' => $data['grade'],
            'message'     => $data['message'] ?? null,
        ]);

        return $this->done($request, 'Thank you.Your inquiry has reached our admissions team. Our team will contact you soon.
 ');
    }

    /** Apply Admission "Application Form" */
    public function admissionApplication(Request $request)
    {
        $data = $request->validate([
            'student_name'  => 'required|string|max:150',
            'grade_to_join' => 'required|string|max:50',
            'father_name'   => 'required|string|max:150',
            'mother_name'   => 'required|string|max:150',
            'mother_mobile' => self::PHONE,
            'father_mobile' => self::PHONE,
        ], [], $this->labels());

        AdmissionApplication::create($data);

        return $this->done($request, 'Thank you! Your application has been submitted successfully. Our admissions team will contact you soon.');
    }

    /** Contact Us form: save + e-mail to CONTACT_US_MAIL */
    public function contact(Request $request)
    {
        $data = $request->validate([
            'name'         => 'required|string|max:150',
            'email'        => 'required|email|max:190',
            'phone'        => self::PHONE,
            'enquiry_type' => 'required|string|max:50',
            'message'      => 'required|string|max:5000',
        ], [], $this->labels());

        $inquiry = ContactInquiry::create([
            'name'         => $data['name'],
            'email'        => $data['email'],
            'phone'        => $data['phone'],
            'inquiry_type' => ucfirst($data['enquiry_type']),
            'message'      => $data['message'],
        ]);

        // the inquiry is saved even if the e-mail cannot be sent
        $to = config('mail.contact_us');
        if ($to) {
            try {   
                MailSetting::applyToConfig();
                Mail::to($to)->send(new ContactInquiryMail($inquiry));
                $inquiry->update(['mail_sent' => true]);
            } catch (Throwable $e) {
                Log::error('Contact inquiry mail failed: ' . $e->getMessage());
            }
        }

        return $this->done($request, 'Thank you for contacting us! We have received your message and will get back to you soon.');
    }

    /** Schedule a Visit form */
    public function visit(Request $request)
    {
        $data = $request->validate([
            'student_name'  => 'required|string|max:150',
            'grade_to_join' => 'required|string|max:50',
            'mother_name'   => 'required|string|max:150',
            'mother_mobile' => self::PHONE,
            'father_name'   => 'required|string|max:150',
            'father_mobile' => self::PHONE,
        ], [], $this->labels());

        VisitRequest::create($data);

        return $this->done($request, 'Thank you! Your campus visit request has been received. Our team will contact you to confirm the date and time.');
    }

    /** Career page: Teaching + Non-Teaching forms (application_type decides which fields are required) */
    public function career(Request $request)
    {
        $teaching = $request->input('application_type') === 'teaching';

        $data = $request->validate([
            'application_type'     => ['required', Rule::in(array_keys(CareerApplication::TYPES))],
            'full_name'            => 'required|string|max:150',
            'email'                => 'required|email|max:190',
            'mobile'               => self::PHONE,
            'current_city'         => 'required|string|max:120',
            // teaching
            'preferred_grades'     => [$teaching ? 'required' : 'nullable', 'array'],
            'preferred_grades.*'   => 'string|max:50',
            'specialisations'      => [$teaching ? 'required' : 'nullable', 'array'],
            'specialisations.*'    => 'string|max:80',
            'other_specialisation' => [Rule::requiredIf($teaching && in_array('Other', (array) $request->input('specialisations'), true)), 'nullable', 'string', 'max:150'],
            'most_recent_school'   => 'nullable|string|max:190',
            // non-teaching
            'preferred_department' => [$teaching ? 'nullable' : 'required', 'string', 'max:150'],
            'other_department'     => [Rule::requiredIf(! $teaching && $request->input('preferred_department') === 'Other'), 'nullable', 'string', 'max:150'],
            'preferred_role'       => [$teaching ? 'nullable' : 'required', 'string', 'max:150'],
            'most_recent_employer' => 'nullable|string|max:190',
            // both
            'qualifications'       => 'required|string|max:255',
            'experience'           => 'required|string|max:50',
            'cv'                   => 'required|file|mimes:pdf,doc,docx|max:5120',
            'recruitment_consent'  => 'accepted',
        ], [
            'preferred_grades.required' => 'Please select at least one preferred grade.',
            'specialisations.required'  => 'Please select at least one specialisation.',
            'cv.mimes'                  => 'The CV must be a PDF, DOC or DOCX file.',
            'cv.max'                    => 'The CV must not be larger than 5 MB.',
            'recruitment_consent.accepted' => 'Please accept the consent to submit your application.',
        ], $this->labels());

        $file = $request->file('cv');

        CareerApplication::create([
            'application_type'     => $data['application_type'],
            'full_name'            => $data['full_name'],
            'email'                => $data['email'],
            'mobile'               => $data['mobile'],
            'current_city'         => $data['current_city'],
            'preferred_grades'     => $teaching ? implode(', ', $data['preferred_grades'] ?? []) : null,
            'specialisations'      => $teaching ? implode(', ', $data['specialisations'] ?? []) : null,
            'other_specialisation' => $teaching ? ($data['other_specialisation'] ?? null) : null,
            'preferred_department' => $teaching ? null : ($data['preferred_department'] ?? null),
            'other_department'     => $teaching ? null : ($data['other_department'] ?? null),
            'preferred_role'       => $teaching ? null : ($data['preferred_role'] ?? null),
            'qualifications'       => $data['qualifications'],
            'experience'           => $data['experience'],
            'recent_organisation'  => $teaching ? ($data['most_recent_school'] ?? null) : ($data['most_recent_employer'] ?? null),
            // private storage (storage/app/private/career-cv) - downloaded only from the admin panel
            'cv'                   => $file->store('career-cv', 'local'),
            'cv_original_name'     => mb_substr($file->getClientOriginalName(), 0, 255),
        ]);

        return $this->done($request, 'Thank you for your interest in joining Avenir International School. We have received your application and will reach out if your profile matches an open role.');
    }

    private function done(Request $request, string $message)
    {
        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => $message]);
        }

        return back()->with('form_success', $message);
    }

    private function labels(): array
    {
        return [
            'parent_name'   => "parent's name",
            'child_name'    => "child's name",
            'grade'         => 'grade applying for',
            'student_name'  => 'student name',
            'grade_to_join' => 'grade to join',
            'father_name'   => "father's name",
            'mother_name'   => "mother's name",
            'mother_mobile' => "mother's mobile number",
            'father_mobile' => "father's mobile number",
            'enquiry_type'  => 'type of inquiry',
            'full_name'     => 'full name',
            'current_city'  => 'current city',
            'cv'            => 'CV',
            'preferred_department' => 'preferred department',
            'other_department'     => 'other department',
            'preferred_role'       => 'preferred role',
            'other_specialisation' => 'other specialisation',
        ];
    }
    
    
    public function admissionApplication_popup(Request $request)
    {
        $data = $request->validate([
            'student_name'             => 'required|string|max:150',
            'grade_to_join'            => 'required|string|max:50',
            'father_name'              => 'required|string|max:150',
            'mother_name'              => 'required|string|max:150',
            'primary_contact_number'   => self::PHONE,
            'secondary_contact_number' => self::PHONE,
        ], [], $this->labels());
    
        // Map popup fields to existing database columns
        $data['mother_mobile'] = $data['primary_contact_number'];
        $data['father_mobile'] = $data['secondary_contact_number'];
        $data['flag_popup'] = 1;

        unset(
            $data['primary_contact_number'],
            $data['secondary_contact_number']
        );
    
        AdmissionApplication::create($data);
    
        return $this->done(
            $request,
            'Thank you! Your application has been submitted successfully. Our admissions team will contact you soon.'
        );
    }

}
