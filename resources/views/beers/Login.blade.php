<x-Layout title="Sign in">
    <h2>Sign in</h2>
    @if($errors->any())
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif
    <form method="POST" action="{{ route('login.store') }}">
        @csrf
        <label for="email">Email:</label>
        <input type="email" id="email" name="email">

        <label for="password">Password:</label>
        <input type="password" id="password" name="password">

        <button type="submit">Sign in</button>
    </form>

    <h2>Create account</h2>
    <form method="POST" action="{{ route('register.store') }}">
        @csrf
        <label for="new-name">Name:</label>
        <input type="text" name="name" id="new-name" required>

        <label for="new-email">Email:</label>
        <input type="email" name="email" id="new-email" required>

        <label for="new-password">Password:</label>
        <input type="password" name="password" id="new-password" required>

        <button type="submit">Create account</button>
    </form>
</x-Layout>
