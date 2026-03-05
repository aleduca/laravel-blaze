@blaze(fold:true,safe:['name'])
@props(['name','icon'])
<div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition-shadow duration-300 relative">
  <!-- Ícone no topo direito -->
  @if($icon)
  <div class="absolute top-4 right-4 text-gray-400 hover:text-gray-600 transition-colors">
    <x-heroicon :icon="$icon" />
  </div>
  @endif

  <div class="p-4">
    <h2 class="text-xl font-semibold mb-2">{{ $name }}</h2>
    <p class="text-gray-600">Lorem ipsum dolor sit.</p>
  </div>
</div>
