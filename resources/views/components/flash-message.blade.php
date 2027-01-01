@if(session('success'))
    <p role="status" class="mb-4 rounded-md border-l-4 border-cloth-green bg-white px-4 py-2.5 text-sm font-medium">{{ session('success') }}</p>
@endif
@if(session('error') || $errors->any())
    <div role="alert" class="mb-4 rounded-md border-l-4 border-cloth-red bg-white px-4 py-2.5 text-sm font-medium text-cloth-red">
        @if(session('error'))<p>{{ session('error') }}</p>@endif
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif
