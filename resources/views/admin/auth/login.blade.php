@extends('admin.index')
@section('title', 'Login Admin Logistik')
@section('style')
<style>
    *{
        font-family: 'Poppins', serif;
    }
    .container {
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
    }

    .card {
        width: 500px;
    }
    .card-header{
        background-color: #0d6efd;
        color: white;
        text-align: center;
    }
    .card-header h5{
        margin: 0;
    }
</style>
@endsection
@section('content')
    <div class="container">
        <div class="card">
            <div class="card-header">
                <h5>Halaman Login</h5>
            </div>
            {{-- /loginproses --}}
            <div class="card-body">
                <form action="/loginproses" method="post">
                    @csrf
                    <div class="mb-3">
                        <label for="email" class="form-label">email</label>
                        <input type="text" name="email" id="email" class="form-control">
                    </div>
                    <div class="mb-3" class="form-label">
                        <label for="">Password</label>
                        <input type="text" name="password" id="password" class="form-control">
                    </div>
                    <button type="submit" class="btn btn-primary mt-3">Login</button>
                </form>
            </div>
        </div>
    </div>
@endsection
