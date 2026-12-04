<section class="form-card form-card-wide">
    <span class="eyebrow">Новый пользователь</span>
    <h1>Регистрация</h1>
    @if($errors->any())
        <div class="alert alert-danger">@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>
    @endif
    <form method="POST" action="{{ route('register') }}" novalidate>
        @csrf
        <div class="form-grid">
            <div class="field"><label>Логин *</label><input name="login" value="{{ old('login') }}" minlength="6" pattern="[A-Za-z0-9]{6,}" required placeholder="latin6"></div>
            <div class="field"><label>ФИО *</label><input name="full_name" value="{{ old('full_name') }}" required placeholder="Иванов Иван Иванович"></div>
            <div class="field"><label>Номер телефона *</label><input name="phone" value="{{ old('phone') }}" required placeholder="+7 (000) 000-00-00"></div>
            <div class="field"><label>E-mail *</label><input type="email" name="email" value="{{ old('email') }}" required placeholder="name@example.ru"></div>
            <div class="field"><label>Пароль *</label><input type="password" name="password" minlength="8" required></div>
            <div class="field"><label>Повторите пароль *</label><input type="password" name="password_confirmation" minlength="8" required></div>
        </div>
        <button class="btn btn-primary w-100">Создать аккаунт</button>
    </form>
    <p class="form-footer">Уже есть аккаунт? <a href="{{ route('login') }}">Войти</a></p>
</section>
