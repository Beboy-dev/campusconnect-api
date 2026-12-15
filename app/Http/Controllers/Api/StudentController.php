<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StudentRequest;
use App\Http\Resources\StudentResource;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class StudentController extends Controller
{
    /**
     * GET /api/students?page=1&per_page=10&search=john
     */
    public function index(Request $request): JsonResponse
    {
        $perPage = min((int) $request->input('per_page', 10), 50); // cap at 50
        $search = $request->input('search');

        $students = Student::query()
            ->when($search, fn ($q) =>
                $q->where(fn ($inner) =>
                    $inner->whereLike('name', "%{$search}%")
                        ->orWhereLike('email', "%{$search}%")
                        ->orWhereLike('course', "%{$search}%")
                        ->orWhereLike('student_number', "%{$search}%")
                )
            )
            ->latest()
            ->paginate($perPage);

        $response = StudentResource::collection($students)->response()->getData(true);
        $response['total'] = $students->total();
        $response['last_page'] = $students->lastPage();

        return response()->json($response);
    }

    /**
     * POST /api/students
     */
    public function store(StudentRequest $request): JsonResponse
    {
        $user = $request->user();
        if ($user && !in_array($user->role, ['admin', 'faculty'])) {
            return response()->json([
                'message' => 'Unauthorized. Only faculty and admins can register students.',
            ], 403);
        }

        $student = Student::create($request->validated());

        return response()->json(['data' => new StudentResource($student)], 201);
    }

    /**
     * GET /api/students/{id}
     */
    public function show(Student $student): JsonResponse
    {
        return response()->json(new StudentResource($student));
    }

    /**
     * PUT /api/students/{id}
     */
    public function update(StudentRequest $request, Student $student): JsonResponse
    {
        $user = $request->user();
        if ($user) {
            $isStaff = in_array($user->role, ['admin', 'faculty']);
            $isOwnRecord = ($user->role === 'student') && (
                $user->email === $student->email ||
                (!empty($user->student_id) && $user->student_id === $student->student_number)
            );

            if (!$isStaff && !$isOwnRecord) {
                return response()->json([
                    'message' => 'Unauthorized. Students can only update their own record.',
                ], 403);
            }
        }

        $student->update($request->validated());

        return response()->json(['data' => new StudentResource($student)]);
    }

    /**
     * DELETE /api/students/{id}
     */
    public function destroy(Request $request, Student $student): JsonResponse
    {
        $user = $request->user();
        if ($user && !in_array($user->role, ['admin', 'faculty'])) {
            return response()->json([
                'message' => 'Unauthorized. Only faculty and admins can delete student records.',
            ], 403);
        }

        $student->delete();

        return response()->json(null, 204);
    }
}
