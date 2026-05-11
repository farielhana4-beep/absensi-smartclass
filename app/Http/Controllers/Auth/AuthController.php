<?php

namespace App\Http\Controllers\Auth;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function showStudentRegister(): View
    {
        return view('auth.register', [
            'role' => UserRole::Student,
            'classes' => SchoolClass::query()->orderBy('name')->get(),
        ]);
    }

    public function showTeacherRegister(): View
    {
        return view('auth.register', [
            'role' => UserRole::Teacher,
            'classes' => SchoolClass::query()->orderBy('name')->get(),
        ]);
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::query()->where('email', $credentials['email'])->first();

        if (! $user) {
            return back()->withErrors([
                'email' => 'Kredensial tidak valid.',
            ])->onlyInput('email');
        }

        if ($user->status !== UserStatus::Active) {
            return back()->withErrors([
                'email' => 'Akun belum disetujui superadmin.',
            ])->onlyInput('email');
        }

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors([
                'email' => 'Email atau password salah.',
            ])->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->intended($this->redirectPathFor($user->role));
    }

    public function registerStudent(Request $request): RedirectResponse
    {
        return $this->register($request, UserRole::Student);
    }

    public function registerTeacher(Request $request): RedirectResponse
    {
        return $this->register($request, UserRole::Teacher);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    private function register(Request $request, UserRole $role): RedirectResponse
    {
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ];

        if ($role === UserRole::Student) {
            $rules['nis'] = ['required', 'string', 'max:50', 'unique:users,nis'];
            $rules['class_id'] = ['required', 'integer', 'exists:classes,id'];
        }

        if ($role === UserRole::Teacher) {
            $rules['nip'] = ['required', 'string', 'max:50', 'unique:users,nip'];
        }

        $validated = $request->validate($rules);

        User::query()->create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $role,
            'status' => UserStatus::Pending,
            'nis' => $validated['nis'] ?? null,
            'nip' => $validated['nip'] ?? null,
            'class_id' => $validated['class_id'] ?? null,
        ]);

        return redirect()
            ->route('login')
            ->with('status', 'Registrasi berhasil. Akun Anda berstatus pending dan menunggu approval superadmin.');
    }

    private function redirectPathFor(UserRole $role): string
    {
        return match ($role) {
            UserRole::Superadmin => route('superadmin.dashboard'),
            UserRole::Teacher => route('teacher.dashboard'),
            UserRole::Student => route('student.dashboard'),
        };
    }
}
