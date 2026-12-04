@include('layouts.base', [
    'title' => 'Панель администратора',
    'body' => view('partials.admin-panel', compact('applications'))
])
