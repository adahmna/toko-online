<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class CustomerController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    // Callback dari Google
    public function callback(Request $request)
    {
        try {
            $socialUser = Socialite::driver('google')->user();

            $user = DB::transaction(function () use ($socialUser) {
                $user = User::where('email', $socialUser->getEmail())->first();

                if (!$user) {
                    $user = User::create([
                        'nama'     => $socialUser->getName(),
                        'email'    => $socialUser->getEmail(),
                        'role'     => User::ROLE_CUSTOMER,
                        'status'   => 1,
                        'password' => Hash::make(Str::random(32)),
                    ]);
                }

                // Buat / tautkan data customer (juga untuk user lama)
                Customer::updateOrCreate(
                    ['user_id' => $user->id],
                    [
                        'google_id'    => $socialUser->getId(),
                        'google_token' => $socialUser->token,
                    ]
                );

                return $user;
            });

            Auth::login($user);
            $request->session()->regenerate();
            $request->session()->forget('url.intended');

            return redirect()->route('beranda')->with('toast', [
                'type'    => 'success',
                'message' => 'Berhasil login dengan Google. Selamat datang, ' . $user->nama . '!',
            ]);
        } catch (\Throwable $e) {
            Log::error('Login Google gagal: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            return redirect('/')
                ->with('error', 'Terjadi kesalahan saat login dengan Google.')
                ->with('toast', ['type' => 'error', 'message' => 'Terjadi kesalahan saat login dengan Google.']);
        }
    }

    // Logout customer
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('beranda');
    }

    public function akun($id)
    {
        $user = Auth::user();
        abort_if($user->id != $id, 403);

        $edit = Customer::firstOrCreate(['user_id' => $user->id]);
        $judul = 'Akun Saya';
        $subJudul = 'Edit Akun';

        return view('customer.akun', compact('user', 'edit', 'judul', 'subJudul'));
    }

    public function updateAkun(Request $request, $id)
    {
        $user = Auth::user();
        abort_if($user->id != $id, 403);

        $request->validate([
            'nama'   => 'required|string|max:255',
            'email'  => 'required|email|unique:user,email,' . $user->id,
            'hp'     => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
            'pos'    => 'nullable|string|max:10',
            'foto'   => 'nullable|image|max:2048',
        ]);

        $customer = Customer::firstOrCreate(['user_id' => $user->id]);

        $user->nama  = $request->nama;
        $user->email = $request->email;
        $user->hp    = $request->hp;

        if ($request->input('hapus_foto') == '1' && $user->foto) {
            Storage::disk('public')->delete('img-customer/' . $user->foto);
            $user->foto = null;
        }

        if ($request->hasFile('foto')) {
            if ($user->foto) {
                Storage::disk('public')->delete('img-customer/' . $user->foto);
            }
            $namaFile = time() . '_' . $request->file('foto')->hashName();
            $request->file('foto')->storeAs('img-customer', $namaFile, 'public');
            $user->foto = $namaFile;
        }

        $user->save();

        $customer->alamat = $request->alamat;
        $customer->pos    = $request->pos;
        $customer->save();

        return redirect()->route('customer.akun', $user->id)
            ->with('success', 'Akun berhasil diperbarui.');
    }
}