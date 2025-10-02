@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/admin.css') }}">
@endsection

@section('content')
<div class="users-data-contents">
    <div class="heading">
        <h2 class="heading__inner">登録者情報</h2>
    </div>
    <div class="users-data__table">
        <table class="user__table">
            <tr class="label__table-row">
                <th class="label__table-header">id</th>
                <th class="label__table-header">お名前</th>
                <th class="label__table-header">メールアドレス</th>
                <th class="label__table-header">パスワード</th>
            </tr>
            @foreach ( $users as $user )
            <tr class="data__table-row">
                <td class="data__table-data">{{ $user->id }}</td>
                <td class="data__table-data">{{ $user->name }}</td>
                <td class="data__table-data">{{ $user->email }}</td>
                <td class="data__table-data">{{ $user->password }}</td>
            </tr>
            @endforeach
        </table>
    </div>
</div>
@endsection
