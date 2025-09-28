<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 h-screen flex items-center justify-center">

<div class="bg-white p-8 rounded shadow-md w-full max-w-sm">
    <h2 class="text-2xl font-semibold mb-6 text-gray-700">Sign In</h2>
    <p class="text-sm text-gray-500 mb-4">Hi there! Nice to see you again.</p>

    <form>
        <div class="mb-4">
            <label for="email" class="block text-gray-700 text-sm font-bold mb-2">Email</label>
            <input type="email" id="email" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" placeholder="example@email.com">
        </div>
        <div class="mb-6">
            <label for="password" class="block text-gray-700 text-sm font-bold mb-2">Password</label>
            <input type="password" id="password" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" placeholder="********">
        </div>
        <button class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline w-full" type="submit">
            Sign In
        </button>
    </form>

    <div class="mt-4 flex items-center justify-between">
        <a href="#" class="inline-block align-baseline font-bold text-sm text-red-500 hover:text-red-800">
            Forgot Password?
        </a>
        <a href="#" class="inline-block align-baseline font-bold text-sm text-red-500 hover:text-red-800">
            Sign Up
        </a>
    </div>

    <div class="mt-6">
        <p class="text-center text-gray-500 text-xs">
            Or use one of your social profiles
        </p>
        <div class="flex justify-center mt-3">
            <button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline mr-2">
                Twitter
            </button>
            <button class="bg-blue-700 hover:bg-blue-900 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                Facebook
            </button>
        </div>
    </div>
</div>

</body>
</html>
