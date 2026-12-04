<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Учусь.РФ — курсы повышения квалификации</title>
    <link rel="stylesheet" href="/bootstrap-5.3.9-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="/css/portal.css">
</head>
<body>
<header class="main-header">
    <nav class="container header-nav">
        <a class="brand" href="/">
            <span class="brand-mark">У</span>
            <span>Учусь.РФ</span>
        </a>
        <div class="nav-actions">
            @auth
                <a class="nav-link" href="{{ route('account') }}">Личный кабинет</a>
                <form method="POST" action="{{ route('logout') }}" class="d-inline">@csrf<button class="btn btn-outline-primary btn-sm">Выйти</button></form>
            @else
                <a class="nav-link" href="{{ route('login') }}">Войти</a>
                <a class="btn btn-primary btn-sm" href="{{ route('register') }}">Регистрация</a>
            @endauth
            <a class="admin-link" href="{{ route('admin.login') }}">Администратор</a>
        </div>
    </nav>
</header>

<main>
    <section class="hero">
        <div class="container hero-grid">
            <div>
                <span class="eyebrow">Образование для каждого</span>
                <h1>Развивайте навыки.<br><span>Меняйте профессию.</span></h1>
                <p>Онлайн-курсы повышения квалификации и профессиональной переподготовки с удобным графиком обучения.</p>
                <a href="{{ route('application.create') }}" class="btn btn-primary btn-lg">Подать заявку</a>
            </div>
            <div class="hero-art"><img src="/Прил_В5_КОД 09.02.07-3-2026-М1/assets/hero.png" alt="Онлайн обучение"></div>
        </div>
    </section>

    <section class="courses-section container">
        <div class="section-heading">
            <div><span class="eyebrow">Каталог</span><h2>Популярные направления</h2></div>
        </div>
        <div class="course-grid">
            @forelse($courses as $course)
                <article class="course-card">
                    <div class="course-icon">{{ mb_substr($course->title, 0, 1) }}</div>
                    <p class="course-duration">{{ $course->duration }}</p>
                    <h3>{{ $course->title }}</h3>
                    <p>{{ $course->description }}</p>
                    <a href="{{ route('application.create') }}?course={{ $course->id }}">Выбрать курс <span>→</span></a>
                </article>
            @empty
                <p>Курсы появятся после миграции и наполнения базы данных.</p>
            @endforelse
        </div>
    </section>
</main>
<footer><div class="container">© 2026 Учусь.РФ</div></footer>
</body>
</html>
