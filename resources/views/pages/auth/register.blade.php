<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">

    <div class="bg-white p-8 rounded-2xl shadow-md w-full max-w-md">
        <h2 class="text-2xl font-bold text-center mb-6">Create Account</h2>
      
        <form method="post" action="{{route('admin.register')}}">
            @csrf

            <input type="text" name="username" placeholder="Full Name" 
                class="w-full mb-4 px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400">
                <span class="text-red-500 text-sm">
                    @error('username')
                        {{$message}}
                    @enderror
                </span>
            <input type="email" name="email" placeholder="Email" 
                class="w-full mb-4 px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400">
                <span class="text-red-500 text-sm">
                    @error('email')
                        {{$message}}
                    @enderror
                </span>
            <input type="password" name="password" placeholder="Password" 
                class="w-full mb-6 px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400">
                <span class="text-red-500 text-sm">
                    @error('password')
                        {{$message}}
                    @enderror
                </span>
            <button type="submit"
                class="w-full bg-blue-500 text-white py-2 rounded-lg hover:bg-blue-600 transition">
                Register
            </button>
        </form>

        <p class="text-center mt-4 text-sm">
            Already have an account?
            <a href="/login" class="text-blue-500 hover:underline">Login</a>
        </p>
    </div>

</body>
</html>