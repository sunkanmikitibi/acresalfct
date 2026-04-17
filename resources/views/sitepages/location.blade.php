<x-site-layout>
    <div class="container py-5">
        <h1>{{ ucfirst(str_replace('-', ' ', $location)) }}</h1>
        <p>Welcome to the {{ ucfirst(str_replace('-', ' ', $location)) }} page. Content coming soon...</p>
        <a href="{{ route('where-we-work') }}" class="btn btn-primary">Back to Locations</a>
    </div>
</x-site-layout>
