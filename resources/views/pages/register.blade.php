<x-layouts.app>
    <div class="container my-5">
        <h2 class="mb-4">Registrati</h2>
        <form method="POST" action="{{ route('register.submit') }}" class="w-50 mx-auto">
            @csrf
            <div class="mb-3">
                <label for="name" class="form-label">Nome:</label>
                <input type="text" name="name" id="name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email:</label>
                <input type="email" name="email" id="email" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password:</label>
                <input type="password" name="password" id="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-success w-100">Registrati</button>
        </form>
    </div>
</x-layouts.app>