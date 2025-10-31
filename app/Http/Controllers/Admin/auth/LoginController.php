<?php
namespace App\Http\Controllers\Admin\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{ 
    public function showLoginForm(){
        return view('admin.auth.login');
    }

    public function login(Request $request){
        

        $credentials = $request->only('email','password');

        if (Auth::attempt(array_merge($credentials, ['is_admin' => 1]))){
            
            $request->session()->regenerate();
            
            return redirect()->intended('/Admin/Admin_dashboard'); 

        }

        return back()->withErrors([
            'email' => 'Kredensial yang diberikan tidak cocok dengan data kami atau Anda bukan Admin.',
        ])->onlyInput('email');

    }
    
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
