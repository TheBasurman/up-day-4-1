<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Course;
use App\Models\Review;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PortalController extends Controller
{
    public function showRegister(): View
    {
        return view('register');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'login' => ['required', 'regex:/^[A-Za-z0-9]{6,}$/', 'unique:users,login'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'full_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
        ], [
            'login.regex' => 'Логин должен содержать минимум 6 латинских букв или цифр.',
            'login.unique' => 'Этот логин уже зарегистрирован.',
            'password.min' => 'Пароль должен содержать минимум 8 символов.',
            'email.unique' => 'Этот e-mail уже используется.',
        ]);

        $user = User::create([
            'login' => $validated['login'],
            'full_name' => $validated['full_name'],
            'phone' => $validated['phone'],
            'email' => $validated['email'],
            'name' => $validated['full_name'],
            'password' => Hash::make($validated['password']),
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('account')->with('success', 'Регистрация завершена.');
    }

    public function showLogin(): View
    {
        return view('auth');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt(['login' => $credentials['login'], 'password' => $credentials['password']], $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->route('account');
        }

        return back()->withErrors(['login' => 'Неверный логин или пароль. Проверьте введенные данные.'])->withInput();
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }

    public function account(Request $request): View
    {
        $applications = Application::with('course')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();
        $courses = Course::orderBy('title')->get();
        $reviews = Review::with('course')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return view('account', compact('applications', 'courses', 'reviews'));
    }

    public function createApplication(): View
    {
        $courses = Course::orderBy('title')->get();
        return view('application', compact('courses'));
    }

    public function storeApplication(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'course_id' => ['required', 'exists:courses,id'],
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'payment_method' => ['required', Rule::in(['Банковская карта', 'Оплата по реквизитам', 'Безналичный расчет'])],
        ], [
            'start_date.after_or_equal' => 'Дата начала не может быть раньше сегодняшней.',
        ]);

        Application::create([
            'user_id' => $request->user()->id,
            'course_id' => $validated['course_id'],
            'start_date' => $validated['start_date'],
            'payment_method' => $validated['payment_method'],
            'status' => 'Новая',
        ]);

        return redirect()->route('account')->with('success', 'Заявка отправлена на согласование.');
    }

    public function storeReview(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'course_id' => ['required', 'exists:courses,id'],
            'text' => ['required', 'string', 'min:10', 'max:2000'],
            'rating' => ['required', 'integer', 'between:1,5'],
        ]);

        Review::create([
            'user_id' => $request->user()->id,
            'course_id' => $validated['course_id'],
            'text' => $validated['text'],
            'rating' => $validated['rating'],
        ]);

        return back()->with('success', 'Спасибо за отзыв!');
    }

    public function showAdminLogin(): View
    {
        return view('admin-login');
    }

    public function adminLogin(Request $request): RedirectResponse
    {
        $request->validate([
            'login' => ['required'],
            'password' => ['required'],
        ]);

        if ($request->login === 'Admin26' && $request->password === 'Demo20') {
            $request->session()->put('is_admin', true);
            $request->session()->regenerate();
            return redirect()->route('admin.panel');
        }

        return back()->withErrors(['login' => 'Неверный логин или пароль администратора.'])->withInput();
    }

    public function adminLogout(Request $request): RedirectResponse
    {
        $request->session()->forget('is_admin');
        return redirect()->route('admin.login');
    }

    public function adminPanel(): View
    {
        $applications = Application::with(['user', 'course'])->latest()->get();
        return view('admin-panel', compact('applications'));
    }

    public function updateApplicationStatus(Request $request, Application $application): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['Новая', 'Идет обучение', 'Обучение завершено'])],
        ]);
        $application->update(['status' => $validated['status']]);
        return back()->with('success', 'Статус заявки обновлен.');
    }
}
