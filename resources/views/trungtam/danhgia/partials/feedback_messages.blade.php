@if(session('evaluation_success'))
    <div class="alert alert-success" role="status">{{ session('evaluation_success') }}</div>
@endif
@if($errors->any())
    <div class="alert alert-danger" role="alert">
        @foreach($errors->all() as $message)
            <p>{{ $message }}</p>
        @endforeach
    </div>
@endif
