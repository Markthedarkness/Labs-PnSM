@extends('layouts.app')

@section('title', 'Особистий кабінет')

@section('content')
    <h1>Вітаємо, {{ auth()->user()->name }}!</h1>
    <p>Ви увійшли як <strong>{{ auth()->user()->getRoleNames()->first() ?? 'без ролі' }}</strong>.</p>

    <p><strong>Email:</strong> {{ auth()->user()->email }}</p>
    <p><strong>Дата реєстрації:</strong> {{ auth()->user()->created_at->format('d.m.Y') }}</p>

    <hr>

    @if (auth()->user()->hasRole('admin'))
        {{-- ===== КАБІНЕТ АДМІНА ===== --}}
        <h2>Панель адміністратора</h2>

        <p><strong>Всього записів блогу:</strong> {{ \App\Models\Blog::count() }}</p>
        <p><strong>Всього авторів:</strong> {{ \App\Models\User::role('author')->count() }}</p>
        <p><strong>Всього користувачів:</strong> {{ \App\Models\User::count() }}</p>

        <h2>Швидкі дії</h2>
        <ul>
            <li><a href="{{ route('blog.admin') }}">Адміністрування блогу</a></li>
            <li><a href="{{ route('stats.pages') }}">Статистика</a></li>
            <li><a href="{{ route('admin.users.index') }}">Керування користувачами</a></li>
        </ul>
    @else
        {{-- ===== КАБІНЕТ АВТОРА ===== --}}
        <h2>Ваші записи блогу</h2>

        @php
            $myBlogs = \App\Models\Blog::where('user_id', auth()->id())
                ->orderByDesc('dt_created')
                ->limit(5)
                ->get();
        @endphp

        @forelse ($myBlogs as $blog)
            <div class="blog-card" style="margin-bottom: 16px;">
                <div class="blog-card-body">
                    <h3>
                        <a href="{{ route('blog.show', $blog) }}">{{ $blog->title }}</a>
                    </h3>
                    <p class="blog-meta">{{ $blog->dt_created->format('d.m.Y H:i') }}</p>
                </div>
            </div>
        @empty
            <p>У вас ще немає записів. <a href="{{ route('blog.create') }}">Створити перший</a></p>
        @endforelse

        <p><a href="{{ route('blog.create') }}">Додати новий запис</a></p>
    @endif

    <hr>

    <h2>Профіль</h2>
    <p><a href="{{ route('profile.edit') }}">Редагувати профіль</a></p>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Вийти</button>
    </form>
@endsection
