<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

    <H1>Login</H1>
    <form action="{{ route('login.post') }}" method="POST">

        @csrf
        <label for="email">Email : </label>
        <div class ="">
            <input  
            type="email"
            placeholder="example@gmail.com"
            name="email"
            required
            value="{{ old('email') }}"
            >
        </div>

        <label for="password">Password : </label>
        <div class="">
            <input 
            type="password"
            name="password"
            required
            >
        </div>

        <button type="submit">Login</button>
        <a href="/">Home</a>
    </form>
</body>
</html>