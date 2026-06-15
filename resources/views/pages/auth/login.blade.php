<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    
    <style>
        body {
            background: linear-gradient(135deg, #667eea, #764ba2);
        }
    </style>
</head>

<body class="flex items-center justify-center h-screen">

<div class="bg-white/90 backdrop-blur-lg p-8 rounded-2xl shadow-2xl w-96">

    <!-- Heading -->
    <h2 class="text-3xl font-bold text-center text-purple-700 mb-2">
        Admin Panel 
    </h2>
    <p class="text-center text-gray-500 mb-6">Login to continue</p>

    <!-- Error Message -->
    @if(session('msg'))
        <p class="text-red-500 text-center mb-4">{{ session('msg') }}</p>
    @endif

    <!-- Form -->
    <form method="POST" action="{{ route('admin.login') }}" autocomplete="off">
        @csrf

        <input 
            type="text" 
            name="email" 
            autocomplete="off"
            placeholder="Email"
            class="w-full p-3 border border-gray-300 rounded-lg mb-4 focus:outline-none focus:ring-2 focus:ring-purple-400"
            required
        >

        <input 
            type="password" 
            name="password" 
            autocomplete="new-password"
            placeholder="Password"
            class="w-full p-3 border border-gray-300 rounded-lg mb-4 focus:outline-none focus:ring-2 focus:ring-purple-400"
            required
        >

        <button 
            class="w-full bg-purple-600 text-white p-3 rounded-lg hover:bg-purple-700 transition duration-300"
        >
            Login
        </button>
    </form>

    

</div>

</body>
</html>