<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="mx-auto flex min-h-screen max-w-6xl items-center px-4 py-12">
        <div class="grid w-full gap-8 lg:grid-cols-2">
            <div>
                <h1 class="text-4xl font-semibold text-gray-800">User Designation Management System</h1>
                <p class="mt-4 text-base text-gray-600">
                    A simple Laravel application to manage designations, users, and user status from a single dashboard.
                </p>

                <div class="mt-6 flex gap-3">
                    <a href="{{ route('login') }}" class="btn-primary">Sign In</a>
                    <a href="{{ route('register') }}" class="btn-secondary">Sign Up</a>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <h2 class="text-lg font-semibold text-gray-800">Included Features</h2>
                    <ul class="mt-4 list-disc space-y-2 pl-5 text-sm text-gray-600">
                        <li>Dashboard with designation and user counts</li>
                        <li>Designation add and edit with Ajax submission</li>
                        <li>User add and edit with Ajax submission</li>
                        <li>Filter users by designation and status</li>
                        <li>Laravel authentication for sign up, sign in, and logout</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
