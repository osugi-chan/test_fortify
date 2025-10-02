<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fortify_test</title>
    <link rel="stylesheet" href="https://unpkg.com/ress/dist/ress.min.css">
    <link rel="stylesheet" href="{{ asset('css/layouts/common.css') }}">
    @yield('css')
</head>
<body>
    <div class="app">
        <header class="header">
            <h1 class="header__heading">Fortify実装テスト</h1>
            <form  class="logout-form" action="/logout" method="POST">
                @csrf
                <button class="logout__button">ログアウト</button>
            </form>
        </header>
        <div class="content">
            @yield('content')
        </div>
    </div>
</body>
</html>
