@blaze(memo:true)
@props(['icon'])
<x-dynamic-component :component="'heroicon-'.$icon" class="w-5 h-5 text-black" />
