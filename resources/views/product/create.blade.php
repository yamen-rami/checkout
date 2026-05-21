<x-layout>

  <form action="{{ route("product.store") }}" method="POST" enctype="multipart/form-data">
    @csrf
    {{-- ? image --}}
    <div class="my-3">
      <input name="image" class="mx-3 border rounded-3xl w-fit px-4 py-4" value="{{ old('image') }}" type="file"> <br/>
      @error("image")
        <p class="text-red-600  font-bold">
          {{ $message }}
        </p>
      @enderror
    </div>
    {{-- ? NAME --}}
    <div class="my-3">
      <label class="text-black text-2xl font-bold mx-2 my-1">Name</label>
      <input class="text-black font-bold text-lg w-full border py-2 pl-4 rounded-xl" value="{{ old('name') }}" placeholder="Name" type="text"
        name="name">
      @error("name")
        <p class="text-red-600 font-bold">
          {{ $message }}
        </p>
      @enderror
    </div>
    {{-- ? Price --}}
    <div class="my-3">

      <label class="text-black text-2xl font-bold">Price</label>
      <input class="text-black font-bold text-lg w-full  border py-2 pl-4 rounded-xl" value="{{ old('price') }}" placeholder="Price" type="number"
        name="price">

      @error("price")

        <p class="text-red-600  font-bold">
          {{ $message }}
        </p>
      @enderror
    </div>
    <button class="text-white bg-blue-600 rounded px-5 py-2" type="submit">Add Product</button>
  </form>
</x-layout>