<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <title>{{ config('app.name', 'Laravel') }}</title>

  @fonts
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-50 min-h-screen p-8 text-gray-800">

  <!-- Header / Actions Bar -->
  <header class="max-w-6xl mx-auto flex justify-between items-center mb-8 pb-4 border-b">
    <h1 class="text-2xl font-bold tracking-tight">Products Management</h1>
    <a href="{{ route('product.create') }}" class="text-white bg-blue-600 hover:bg-blue-700 px-4 py-2 text-sm font-semibold rounded-xl shadow-sm transition">
      Create Product
    </a>
  </header>

  <!-- Products Main Section -->
  <main class="max-w-6xl mx-auto">
    <!-- Fixed the typo 'gird' to 'grid' -->
    <section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      
      @foreach ($products as $product)
        <!-- Cleaned up card design with shadows and borders -->
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden flex flex-col justify-between p-5">
          
          <div>
            <!-- Image container with fixed aspect ratio to prevent stretching -->
            <div class="w-full h-48 bg-gray-100 rounded-xl overflow-hidden mb-4">
              <img class="w-full h-full object-cover" src="{{ $product->image }}" alt="{{ $product->name }}">
            </div>
            
            <h2 class="text-lg font-bold text-gray-900 mb-1">{{ $product->name }}</h2>
            <p class="text-xl font-semibold text-emerald-600 mb-4">${{ number_format($product->price, 2) }}</p>
          </div>

          <!-- Card Actions Layer -->
          <div class="flex items-center gap-2 mt-auto pt-2">
            <a class="inline-flex justify-center items-center flex-1 text-white text-sm font-medium bg-blue-600 hover:bg-blue-700 rounded-xl px-4 py-2.5 transition" href="{{ route('product.edit', $product->id) }}">
              Edit
            </a>
            
            <form action="{{ route('product.destroy', $product) }}" method="POST" class="flex-1">
              @csrf
              @method('DELETE') <!-- Best practice for Laravel destroy routes -->
              <button class="w-full inline-flex justify-center items-center text-white text-sm font-medium bg-red-600 hover:bg-red-700 rounded-xl px-4 py-2.5 transition">
                Delete
              </button>
            </form>
          </div>
          
        </div>
      @endforeach

    </section>

    <!-- Checkout Footer Section -->
    <footer class="mt-12 flex justify-end">
      <form action="{{ route('product.checkout') }}" method="POST">
        @csrf 
        <button class="bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-6 py-3 rounded-xl shadow-sm transition">
          Proceed to Checkout
        </button>
      </form>
    </footer>
  </main>

</body>
</html>