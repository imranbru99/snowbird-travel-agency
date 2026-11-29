@extends('layouts.app')
@section('title', 'Contact Palmspan')
@section('content')
<section class="section">
    <div class="wrap grid-2">
        <div>
            <h2>Contact</h2>
            <p class="lede">Call (480) 555-2901, WhatsApp, or send a note — Phoenix, AZ crews are ready.</p>
            <div class="panel">
                <p><strong>Phone:</strong> (480) 555-2901</p>
                <p><strong>Email:</strong> hello@palmspan.example</p>
                <p><strong>Address:</strong> 2425 E Camelback Road, Suite 520, Phoenix, AZ 85016</p>
                <p><strong>Hours:</strong> Mon-Fri 9am-5pm · Saturday seasonal desks 10am-1pm · Peak-winter support by chat</p>
            </div>
        </div>
        <div>
            @if(session('success'))
                <div class="flash">{{ session('success') }}</div>
            @endif
            <form class="stack" method="post" action="{{ route('contact.store') }}">
                @csrf
                <div>
                    <label>Name</label>
                    <input name="name" value="{{ old('name') }}" required>
                </div>
                <div>
                    <label>Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required>
                </div>
                <div>
                    <label>Phone</label>
                    <input name="phone" value="{{ old('phone') }}">
                </div>
                <div>
                    <label>Subject</label>
                    <input name="subject" value="{{ old('subject') }}">
                </div>
                <div>
                    <label>Message</label>
                    <textarea name="message" rows="5" required>{{ old('message') }}</textarea>
                </div>
                <button class="btn btn-primary" type="submit">Send message</button>
            </form>
        </div>
    </div>
</section>
@endsection
