<?php

namespace App\Http\Controllers;

use App\Models\Enrollment;
use App\Models\Course;
use Illuminate\Http\Request;
use App\Http\Requests\EnrollmentRequest;

class EnrollmentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $enrollments = auth()->user()
                             ->enrollments()
                             ->with('course')
                             ->latest()
                             ->paginate(10);

        return view('enrollments.index', compact('enrollments'));
    }

    public function store(EnrollmentRequest $request)
    {
        $course = Course::findOrFail($request->course_id);

        if ($course->enrollments()->count() >= $course->capacity) {
            return back()->with('error', 'Course is full.');
        }

        $alreadyEnrolled = Enrollment::where('user_id', auth()->id())
                                     ->where('course_id', $course->id)
                                     ->exists();

        if ($alreadyEnrolled) {
            return back()->with('error', 'You are already enrolled in this course.');
        }

        Enrollment::create([
            'user_id' => auth()->id(),
            'course_id' => $course->id,
            'status' => 'enrolled',
            'enrolled_at' => now(),
        ]);

        return back()->with('success', 'Enrolled successfully.');
    }

    public function destroy(Enrollment $enrollment)
    {
        if (auth()->id() !== $enrollment->user_id) {
            return back()->with('error', 'لا يمكنك حذف هذا الاشتراك.');
        }

        $enrollment->delete();

        return back()->with('success', 'تم الغاء التسجيل بنجاح.');
    }
}
