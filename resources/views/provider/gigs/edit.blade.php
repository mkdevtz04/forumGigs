@extends('layouts.app')
@section('title', 'Edit gig — KaziHub')

@section('content')
<div class="container-xl py-4">
  <div class="row justify-content-center">
    <div class="col-lg-7">
      <h2 class="mb-4">Edit gig</h2>
      <div class="card"><div class="card-body">
        <form method="POST" action="{{ route('provider.gigs.update', $gig) }}">
          @csrf @method('PUT')
          @include('provider.gigs._form')
          <button type="submit" class="btn btn-teal w-100">Save changes</button>
        </form>
      </div></div>
    </div>
  </div>
</div>
@endsection
