<section class="form-card">
    <span class="eyebrow">Добро пожаловать</span>
    <h1>Вход в личный кабинет</h1>
    @if($errors->any())
        <div class="alert alert-danger">@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>
    @endif
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="field"><label>Логин</label><input name="login" value="{{ old('login') }}" required></div>
        <div class="field"><label>Пароль</label><input type="password" name="password" required></div>
        <label class="check-label"><input type="checkbox" name="remember"> Запомнить меня</label>
        <button class="btn btn-primary w-100">Войти</button>
    </form>
    <p class="form-footer">Еще не зарегистрированы? <a href="{{ route('register') }}">Регистрация</a></p>
</section>
