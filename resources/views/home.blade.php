@extends('layout')

@section('content')

<h1 class="text-3xl font-bold mb-8 text-center">Lista de Users</h1>

<!-- Grid responsivo -->
<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
  @foreach($users as $user)
  <x-user :name="$user->name" icon="c-academic-cap" />
  @endforeach
</div>
@endsection
