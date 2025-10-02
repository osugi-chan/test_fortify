<?php

namespace App\Providers;
use Laravel\Fortify\Fortify;

use App\Actions\Fortify\CreateNewUser; //ユーザー登録時に必要
use App\Actions\Fortify\ResetUserPassword;
use App\Actions\Fortify\UpdateUserPassword;
use App\Actions\Fortify\UpdateUserProfileInformation;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use App\Models\User;


class FortifyServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */

    //登録画面とログイン画面に関する設定
    public function boot(): void
    {
        Fortify::createUsersUsing(CreateNewUser::class); //新規ユーザの登録処理

        Fortify::registerView(function () {
            return view('auth.register');
        }); //GETメソッドで/registerにアクセスしたときに表示するviewファイル

        Fortify::loginView(function () {
            return view('auth.login');
        }); //GETメソッドで/loginにアクセスしたときに表示するviewファイル

        //カスタム認証方法：メールアドレスとパスワードで認証
        Fortify::authenticateUsing(function (Request $request) {
            $user = User::where('email', $request->email)->first();
            if ($user && Hash::check($request->password, $user->password)) {
                return $user;
            }
        });

        RateLimiter::for('login', function (Request $request) {
            $email = (string) $request->email;

            return Limit::perMinute(10)->by($email.$request->ip());
        }); //1分間に10回までログイン試行可能

        $this->app->singleton(
        \Laravel\Fortify\Contracts\CreatesNewUsers::class,
        CreateNewUser::class
    );
    }
}
