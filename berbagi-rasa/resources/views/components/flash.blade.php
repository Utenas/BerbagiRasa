@if (session('success'))
    <div class="mb-4 rounded-md border border-hijau bg-green-100 px-4 py-3 text-hijau-tua">{{ session('success') }}</div>
@endif
@if (session('error'))
    <div class="mb-4 rounded-md border border-red-300 bg-red-100 px-4 py-3 text-red-800">{{ session('error') }}</div>
@endif
