<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;

class CourseApiController extends Controller
{
    public function index()
    {
        return response()->json(Course::select(['id', 'code', 'title', 'description', 'capacity', 'credits'])->get());
    }

    public function show(Course $course)
    {
        return response()->json($course->load('enrollments'));
    }
}
