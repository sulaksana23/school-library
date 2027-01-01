@if(session('success'))
    <p role="status" class="mb-4 rounded-lg bg-tint px-4 py-2.5 text-sm font-medium">{{ session('success') }}</p>
@endif
@if(session('error') || $errors->any())
    <div role="alert" class="mb-4 rounded-lg border border-danger-text bg-surface px-4 py-2.5 text-sm font-medium text-danger-text">
        @if(session('error'))<p>{{ session('error') }}</p>@endif
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif
