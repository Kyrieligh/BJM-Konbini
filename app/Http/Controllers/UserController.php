<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index()
    {
        $users = User::all();
        return view('users.index', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email'
        ]);

        if (!$request->id) {
            $password = Hash::make('12345678');
            User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => $password
            ]);
            toast('Data berhasil disimpan', 'success');
        } else {
            User::find($request->id)->update([
                'name' => $request->name,
                'email' => $request->email,
            ]);
            toast('Data berhasil diupdate', 'success');
        }

        return redirect()->route('users.index');
    }

    public function gantiPassword(Request $request)
    {
        $request->validate([
            'old_password' => 'required',
            'password' => 'required|min:8|confirmed',
        ]);

        $user = User::find(Auth::id());

        if (!Hash::check($request->old_password, $user->password)) {
            toast('Password lama tidak sesuai', 'error');
            return redirect()->back();
        }

        $user->update([
            'password' => Hash::make($request->password)
        ]);

        toast('Password berhasil diganti', 'success');
        return redirect()->route('dashboard');
    }

    public function destroy($id)
    {
        if (Auth::id() == $id) {
            toast('Tidak dapat menghapus akun yang sedang login', 'error');
            return redirect()->route('users.index');
        }

        User::find($id)->delete();
        toast('Data berhasil dihapus', 'success');
        return redirect()->route('users.index');
    }

    public function resetPassword($id)
    {
        User::find($id)->update([
            'password' => Hash::make('12345678')
        ]);

        toast('Password berhasil direset', 'success');
        return redirect()->route('users.index');
    }
}