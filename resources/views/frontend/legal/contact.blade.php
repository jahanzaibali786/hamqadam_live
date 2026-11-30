@extends('frontend.layouts.app')
@section('meta_title', 'Contact Us | HamQadam')
@section('meta_description', 'Contact HamQadam — '.$c['name'].', '.$c['address'].'. Phone '.$c['phone'].', email '.$c['email'].'.')
@section('content')
@include('frontend.legal._style')
<section class="hql"><div class="wrap">
  <h1>Contact Us</h1>
  <p class="lead">HamQadam is owned and operated by <strong>{{ $c['name'] }}</strong>, a company registered with the Securities and Exchange Commission of Pakistan (SECP), CUIN {{ $c['cuin'] }}. We are happy to help with your account, verification, packages, payments, refunds or complaints.</p>

  <div class="grid">
    <div class="card"><div class="ic"><i class="las la-phone"></i></div><h2>Phone &amp; WhatsApp</h2>
      <p><a href="tel:+{{ $c['whatsapp'] }}">{{ $c['phone'] }}</a> ({{ $c['phone_local'] }})<br>
      <a href="https://wa.me/{{ $c['whatsapp'] }}" target="_blank" rel="noopener">Chat on WhatsApp</a></p>
      <p class="muted">{{ $c['hours'] }}</p></div>
    <div class="card"><div class="ic"><i class="las la-envelope"></i></div><h2>Email</h2>
      <p><a href="mailto:{{ $c['email'] }}">{{ $c['email'] }}</a></p>
      <p class="muted">General support, payments and complaints. We reply within 1 working day.</p></div>
    <div class="card"><div class="ic"><i class="las la-map-marker"></i></div><h2>Office Location</h2>
      <p>{{ $c['address'] }}</p>
      <p><a href="{{ $c['map'] }}" target="_blank" rel="noopener">Open in Google Maps</a></p>
      <p class="muted">HamQadam is an online service. Office visits are by appointment.</p></div>
  </div>

  <div class="card"><h2>Complaints</h2>
    <p>To make a complaint, call or WhatsApp <a href="tel:+{{ $c['whatsapp'] }}">{{ $c['phone'] }}</a> or email <a href="mailto:{{ $c['email'] }}">{{ $c['email'] }}</a> with the subject “Complaint”. We acknowledge every complaint within 24 hours and resolve it within 7 working days. Full details: <a href="{{ url('/complaints-policy') }}">Complaints Policy</a>.</p></div>

  <div class="card"><h2>Company Details</h2>
    <table>
      <tr><td>Legal name</td><td>{{ $c['name'] }}</td></tr>
      <tr><td>SECP registration (CUIN)</td><td>{{ $c['cuin'] }} — incorporated {{ $c['incorporated'] }} under the Companies Act, 2017 · <a href="{{ $c['secp_verify'] }}" target="_blank" rel="noopener">Verify on SECP</a></td></tr>
      <tr><td>FBR NTN</td><td>{{ $c['ntn'] }} ({{ $c['tax_office'] }}, income tax: active)</td></tr>
      <tr><td>Registered office</td><td>{{ $c['address'] }}</td></tr>
      <tr><td>Phone</td><td>{{ $c['phone'] }}</td></tr>
      <tr><td>Email</td><td>{{ $c['email'] }}</td></tr>
      <tr><td>Website</td><td>www.hamqadam.com</td></tr>
    </table></div>

  <div class="card"><h2>Our Team</h2>
    <table>
      <tr><td>Ubaid Zafar Iqbal</td><td>Founder &amp; CEO</td></tr>
      <tr><td>Muhammad Younis</td><td>Chief Technical Officer</td></tr>
      <tr><td>Syeda Hira Bukhari</td><td>Automation Engineer</td></tr>
      <tr><td>Rukhsar Aslam</td><td>Social Media Content Creator</td></tr>
    </table>
    <p class="muted" style="margin-top:10px"><a href="{{ url('/our-team') }}">Meet the team</a></p></div>

  <div class="card"><h2>Policies</h2>
    <p><a href="{{ url('/terms-conditions') }}">Terms &amp; Conditions</a> · <a href="{{ url('/privacy-policy') }}">Privacy Policy</a> · <a href="{{ url('/refund-policy') }}">Refund, Cancellation &amp; Exchange Policy</a> · <a href="{{ url('/complaints-policy') }}">Complaints Policy</a> · <a href="{{ url('/delivery-cancellation-policy') }}">Service Delivery &amp; Cancellation</a> · <a href="{{ url('/packages') }}">Packages &amp; Prices</a></p>
    <p class="muted">Signed-in members can also raise a trackable support ticket from the <a href="{{ url('/contact-us/page') }}">Help Center</a>.</p></div>
</div></section>
@endsection
