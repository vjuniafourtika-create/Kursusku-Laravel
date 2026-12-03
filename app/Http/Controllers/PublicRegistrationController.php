<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Participant;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PublicRegistrationController extends Controller
{
    /**
     * Menampilkan formulir pendaftaran pengunjung.
     */
    public function create()
    {
        $courses = Course::where('status', 'open')
            ->orderBy('name')
            ->get();

        return view('public-registration.create', compact('courses'));
    }

    /**
     * Menyimpan pendaftaran pengunjung.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'course_id' => ['required', 'exists:courses,id'],
            'name' => ['required', 'string', 'min:3', 'max:100'],
            'email' => ['required', 'email', 'max:120'],
            'phone' => ['nullable', 'string', 'max:20'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $course = Course::findOrFail($data['course_id']);

        // Memastikan kursus masih dibuka.
        if ($course->status !== 'open') {
            return back()
                ->withInput()
                ->with('error', 'Maaf, kursus ini sudah ditutup.');
        }

        // Memeriksa apakah email peserta sudah terdaftar.
        $participant = Participant::where('email', $data['email'])
            ->first();

        // Mencegah pendaftaran kursus yang sama.
        if ($participant) {
            $alreadyRegistered = Enrollment::where(
                'participant_id',
                $participant->id
            )
                ->where('course_id', $course->id)
                ->exists();

            if ($alreadyRegistered) {
                return back()
                    ->withInput()
                    ->with('error', 'Email ini sudah terdaftar pada kursus tersebut.');
            }
        }

        // Menyimpan peserta dan pendaftaran.
        DB::transaction(function () use ($data, $course, $participant) {

            // Membuat peserta jika email belum terdaftar.
            if (!$participant) {

                $photoPath = null;

                if (isset($data['photo'])) {
                    $photoPath = $data['photo']->store(
                        'participants',
                        'public'
                    );
                }

                $participant = Participant::create([
                    'name' => $data['name'],
                    'email' => $data['email'],
                    'phone' => $data['phone'] ?? null,
                    'photo' => $photoPath,
                ]);
            }

            // Menyimpan data pendaftaran kursus.
            Enrollment::create([
                'participant_id' => $participant->id,
                'course_id' => $course->id,
                'status' => 'registered',
            ]);
        });

        return redirect()
            ->route('home')
            ->with(
                'success',
                'Pendaftaran kursus berhasil! Terima kasih telah mendaftar di KursusKu.'
            );
    }
}
