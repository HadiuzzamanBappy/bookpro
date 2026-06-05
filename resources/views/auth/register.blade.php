<x-guest-layout>
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div>
            <label for="name" class="block font-medium text-sm text-gray-700">Name</label>
            <input id="name" class="block mt-1 w-full text-gray-600 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name">
            <?php $messages = $errors->get('name'); ?>
            @if ($messages)
                <ul class="text-sm text-red-600 space-y-1 mt-2">
                    @foreach ((array) $messages as $message)
                        <li>{{ $message }}</li>
                    @endforeach
                </ul>
            @endif
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <label for="email" class="block font-medium text-sm text-gray-700">Email</label>
            <input id="email" class="block mt-1 w-full text-gray-600 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" type="email" name="email" value="{{ old('email') }}" required autocomplete="username">
            <?php $messages = $errors->get('email'); ?>
            @if ($messages)
                <ul class="text-sm text-red-600 space-y-1 mt-2">
                    @foreach ((array) $messages as $message)
                        <li>{{ $message }}</li>
                    @endforeach
                </ul>
            @endif
        </div>

        <!-- Phone Number -->
        <div class="mt-4">
            <label for="phone" class="block font-medium text-sm text-gray-700">Phone</label>
            <input id="phone" class="block mt-1 w-full text-gray-600 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" type="number" name="phone" value="{{ old('phone') }}" required autocomplete="username">
            <?php $messages = $errors->get('phone'); ?>
            @if ($messages)
                <ul class="text-sm text-red-600 space-y-1 mt-2">
                    @foreach ((array) $messages as $message)
                        <li>{{ $message }}</li>
                    @endforeach
                </ul>
            @endif
        </div>

        <!-- Address -->
        <div class="mt-4">
            <label for="address" class="block font-medium text-sm text-gray-700">Address</label>
            <input id="address" class="block mt-1 w-full text-gray-600 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" type="text" name="address" value="{{ old('address') }}" required autocomplete="username">
            <?php $messages = $errors->get('address'); ?>
            @if ($messages)
                <ul class="text-sm text-red-600 space-y-1 mt-2">
                    @foreach ((array) $messages as $message)
                        <li>{{ $message }}</li>
                    @endforeach
                </ul>
            @endif
        </div>

        <!-- Password -->
        <div class="mt-4">
            <label for="password" class="block font-medium text-sm text-gray-700">Password</label>
            <input id="password" class="block mt-1 w-full text-gray-600 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" type="password" name="password" required autocomplete="new-password">
            <?php $messages = $errors->get('password'); ?>
            @if ($messages)
                <ul class="text-sm text-red-600 space-y-1 mt-2">
                    @foreach ((array) $messages as $message)
                        <li>{{ $message }}</li>
                    @endforeach
                </ul>
            @endif
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <label for="password_confirmation" class="block font-medium text-sm text-gray-700">Confirm Password</label>
            <input id="password_confirmation" class="block mt-1 w-full text-gray-600 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" type="password" name="password_confirmation" required autocomplete="new-password">
            <?php $messages = $errors->get('password_confirmation'); ?>
            @if ($messages)
                <ul class="text-sm text-red-600 space-y-1 mt-2">
                    @foreach ((array) $messages as $message)
                        <li>{{ $message }}</li>
                    @endforeach
                </ul>
            @endif
        </div>

        <div class="flex items-center justify-between mt-6">
            <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('login') }}">
                Already registered?
            </a>

            <button type="submit" class="ms-4 inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                Register
            </button>
        </div>

        <div class="flex flex-column items-center justify-stretch mt-6">
            <hr class="mt-4">
            <a class="ms-3 mt-4 inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-indigo-700 focus:outline-none focus:border-indigo-700 focus:ring focus:ring-indigo-200 disabled:opacity-25 transition" href="{{ route('google-auth') }}">
                <i class="fa fa-google mr-2" aria-hidden="true"></i>Continue with Google
            </a>
        </div>
    </form>
</x-guest-layout>
