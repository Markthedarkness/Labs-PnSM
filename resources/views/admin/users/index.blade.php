@extends('layouts.app')

@section('title', 'Керування користувачами')

@section('content')
    <h1>Керування користувачами</h1>

    @if (session('success'))
        <div style="background-color: #e6f4ec; color: #1e7a4d; padding: 12px; border-radius: 6px; margin-bottom: 16px;">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div style="background-color: #fdecea; color: #7a2418; padding: 12px; border-radius: 6px; margin-bottom: 16px;">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <table>
        <thead>
        <tr>
            <th>#</th>
            <th>Ім'я</th>
            <th>Email</th>
            <th>Ролі</th>
            <th>Дії</th>
        </tr>
        </thead>
        <tbody>
        @foreach ($users as $i => $user)
            <tr>
                <td>{{ $users->firstItem() + $i }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>
                    <form method="POST" action="{{ route('admin.users.update', $user) }}">
                        @csrf
                        @method('PUT')
                        @foreach ($roles as $role)
                            <label style="display: inline-block; margin-right: 8px;">
                                <input type="checkbox" name="roles[]" value="{{ $role }}"
                                    @checked($user->hasRole($role))>
                                {{ $role }}
                            </label>
                        @endforeach
                        <button type="submit" style="margin-left: 8px;">Зберегти</button>
                    </form>
                </td>
                <td>
                    @if ($user->id === auth()->id())
                        <span style="color: #7a8a99;">(ви)</span>
                    @endif
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    {{ $users->links() }}
@endsection
