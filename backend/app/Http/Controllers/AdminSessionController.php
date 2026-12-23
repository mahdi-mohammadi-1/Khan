<?php
namespace App\Http\Controllers;use Illuminate\Http\JsonResponse;use Illuminate\Http\Request;use Illuminate\Support\Facades\Auth;
class AdminSessionController extends Controller
{
    public function show(Request $request): JsonResponse
    {
        return response()->json([
            'authenticated' => (bool) $request->user(),
            'user' => $request->user()?->only('id', 'name', 'email'),
            'csrfToken' => $request->session()->token(),
        ]);
    }

    public function login(Request $request): JsonResponse
    {
        if (is_string($request->input('email'))) {
            $request->merge(['email' => trim($request->input('email'))]);
        }

        $data = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string', 'max:72'],
        ]);

        $credentials = ['email' => mb_strtolower(trim($data['email'])), 'password' => $data['password']];
        if (! Auth::attempt($credentials) || ! $request->user()?->can('manage-content')) {
            Auth::logout();

            return response()->json(['message' => 'ایمیل یا رمز عبور نادرست است.'], 422);
        }

        $request->session()->regenerate();

        return $this->show($request);
    }

    public function logout(Request $request): JsonResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return $this->show($request);
    }
}
