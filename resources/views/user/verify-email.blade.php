@extends('layouts.app')

@section('content')
<div class="alert alert-info" role="alert">
    Thank you for registering! A link to confirm your registration has been sent to your email.
</div>
<div>
    <p>Didn't receive the link?</p>

    <form method="POST" action="{{route('verification.send')}}">
        @csrf
        <button type="submit" class="btn btn-link ps-0">Send link</button>
    </form>
</div>
@endsection
