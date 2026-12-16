<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash; //①パスワードハッシュ化

class UserController extends Controller
{
    public function index()
    {
        //②全件取得ではなく、ページネーションを使用
        $users = User::latest()->paginate(15);
        return view('users.index', compact('users'));
    }

    public function store(Request $request)
    {
        //③バリデーションルールの追加
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
        ]);

        //④Mass Assignment(createメソッド)の活用とパスワードのハッシュ化
        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);
        //ルート名でのリダイレクト
        return redirect()->route('users.index')
            ->with('success', 'ユーザーを登録しました。');
    }
}
