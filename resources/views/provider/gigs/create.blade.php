@extends('layouts.app')
@section('title', 'Create gig — KaziHub')

@section('content')
<div class="container-xl py-4">
  <div class="row justify-content-center">
    <div class="col-lg-7">
      <h2 class="mb-4">Create a new gig</h2>
      <div class="card"><div class="card-body">
        <form method="POST" action="{{ route('provider.gigs.store') }}">
          @csrf
          @include('provider.gigs._form', ['gig' => null])
          <button type="submit" class="btn btn-teal w-100">Publish gig</button>
        </form>
      </div></div>
    </div>
  </div>
</div>
@endsection
