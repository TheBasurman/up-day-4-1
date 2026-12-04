@include('layouts.base', [
    'title' => 'Личный кабинет',
    'body' => view('partials.account', compact('applications', 'courses', 'reviews'))
])
