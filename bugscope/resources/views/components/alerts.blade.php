@if(session('success'))
    <div class="alert alert-success alert-dismissible" role="status">{{ session('success') }}<button class="btn-close" aria-label="Fechar" data-bs-dismiss="alert"></button></div>
@endif
@if($errors->any())
    <div class="alert alert-danger" role="alert">
        @foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
    </div>
@endif
