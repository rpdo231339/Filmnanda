<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\User;
class AuthController extends Controller
{
    public function registerForm(){
        return view('auth.register');
    }

    public function register(Request $request){
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'phone' => 'required',
            'password' => 'required|confirmed|min:8',
        ]);
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'is_admin' => $request->has('is_admin')
        ]);
        Auth::login($user);
        return redirect()->route('paquetes.index')->with('success', 'Usuario registrado correctamente');
    }
    public function loginForm(){
        return view('auth.login');
    }
    public function login(Request $request){
    $data = $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    if(Auth::attempt($data)){
        $request->session()->regenerate();

        if(Auth::user()->is_admin){
            return redirect()->route('admindashboard');
        }

        return redirect()->route('reservaciones.index');
    }

    return back()->with('error', 'Datos incorrectos');
    }

    public function logout(Request $request){
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/acceso');
    }
    //Vista del panel de administrador 
    public function adminDashboard(){
    if(!Auth::check() || !Auth::user()->is_admin){
        return redirect()->route('reservaciones.index');
    }

    return view('admin.dashboard');
}

public function adminRegisterForm(){
    if(!Auth::check() || !Auth::user()->is_admin){
        return redirect()->route('reservaciones.index');
    }

    return view('auth.registraradmin');
}

public function adminRegister(Request $request){
    if(!Auth::check() || !Auth::user()->is_admin){
        return redirect()->route('reservaciones.index');
    }

    $request->validate([
        'name' => 'required',
        'email' => 'required|email|unique:users',
        'phone' => 'required',
        'password' => 'required|confirmed|min:8',
    ]);

    User::create([
        'name' => $request->name,
        'email' => $request->email,
        'phone' => $request->phone,
        'password' => Hash::make($request->password),
        'is_admin' => true,
    ]);

    return redirect()->route('admindashboard');
}
}