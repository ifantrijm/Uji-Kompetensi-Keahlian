<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Login</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.css') }}">
    <style>
        body {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
    </style>
</head>
<body class="alert alert-info">
    <div class="col-4 w-40 ">
        <div class="card p-4 shadow-lg border-2">
            <h1 class="text-center">Login</h1>
            <form action="{{ route('login') }}" method="post" class="mt-2">
                @csrf
                <input class="form-control mb-3" type="text" name="username" placeholder="Username" required>
                <input class="form-control mb-3" type="password" name="password"  placeholder="Password" required>
                <button class="form-control btn btn-primary">Login</button>
            </form>
        </div>
    </div>
</body>
</html>