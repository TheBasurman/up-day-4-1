<section class="form-card">
    <span class="eyebrow">Служебный вход</span>
    <h1>Администрирование</h1>
    @if($errors->any())<div class="alert alert-danger">@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>@endif
    <form method="POST" action="{{ route('admin.login') }}">
        @csrf
        <div class="field"><label>Логин</label><input name="login" value="{{ old('login') }}" required></div>
        <div class="field"><label>Пароль</label><input type="password" name="password" required></div>
        <button class="btn btn-primary w-100">Войти в панель</button>
    </form>
</section>
