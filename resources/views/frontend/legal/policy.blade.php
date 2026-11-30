@extends('frontend.layouts.app')
@php $isC = $page === 'complaints'; @endphp
@section('meta_title', $isC ? 'Complaints Policy | HamQadam' : 'Service Delivery & Cancellation Policy | HamQadam')
@section('meta_description', $isC ? 'How to make a complaint to HamQadam and how long it takes to resolve.' : 'How HamQadam delivers its digital packages and how to cancel.')
@section('content')
@include('frontend.legal._style')
<section class="hql"><div class="wrap">
@if($isC)
  <h1>Complaints Policy</h1>
  <p class="lead">{{ $c['name'] }} wants every member to be treated fairly. This policy explains how to raise a complaint about HamQadam and how quickly we deal with it.</p>
  <div class="card"><h2>1. How to make a complaint</h2><ul>
    <li><strong>Phone / WhatsApp:</strong> <a href="tel:+{{ $c['whatsapp'] }}">{{ $c['phone'] }}</a> ({{ $c['hours'] }})</li>
    <li><strong>Email:</strong> <a href="mailto:{{ $c['email'] }}">{{ $c['email'] }}</a> — please use the subject “Complaint”</li>
    <li><strong>In the app or website:</strong> Help Center → Support Ticket (for signed-in members)</li>
    <li><strong>By post / in person:</strong> {{ $c['address'] }}</li></ul></div>
  <div class="card"><h2>2. What to include</h2><p>Your name, registered phone or email, a short description of the problem and, for payment issues, the transaction ID, date and amount. Do not send your card number, PIN or password.</p></div>
  <div class="card"><h2>3. Timelines</h2><table>
    <tr><td>Acknowledgement</td><td>Within 24 hours (1 working day) of receiving your complaint, with a reference number.</td></tr>
    <tr><td>Resolution</td><td>Within 7 working days. If we need more time (for example, a bank or payment-gateway investigation), we will tell you why and give an expected date; this will not exceed 30 days.</td></tr>
    <tr><td>Refunds (if approved)</td><td>Initiated within 7 working days of approval, as set out in our <a href="{{ url('/refund-policy') }}">Refund Policy</a>. The time for the money to reach your account depends on your bank or wallet.</td></tr></table></div>
  <div class="card"><h2>4. Escalation</h2><p>If you are not satisfied with our answer, reply to the same email or call us and ask for the complaint to be escalated to management. A senior team member will review it and respond within 5 working days. You may also contact your bank or card issuer about a disputed card payment.</p></div>
  <div class="card"><h2>5. Reporting a member</h2><p>To report a profile for fake information, harassment or misuse, use the Report option on that profile in the app or website. Our moderation team reviews reports and may suspend or remove accounts that break our <a href="{{ url('/terms-conditions') }}">Terms &amp; Conditions</a>.</p></div>
@else
  <h1>Service Delivery &amp; Cancellation Policy</h1>
  <p class="lead">HamQadam sells <strong>digital services only</strong> — membership packages and in-app coins used in the HamQadam app and website. We do not ship any physical goods, so no courier or shipping charges apply, locally or internationally.</p>
  <div class="card"><h2>1. How packages are delivered</h2><ul>
    <li>Packages and coins are delivered electronically to your HamQadam account.</li>
    <li>Delivery is normally instant once the payment is confirmed by the payment gateway, and at the latest within 24 hours.</li>
    <li>You can see your active package under <em>Package Purchase History</em> in your account. If it has not appeared within 24 hours, contact us on <a href="tel:+{{ $c['whatsapp'] }}">{{ $c['phone'] }}</a> or <a href="mailto:{{ $c['email'] }}">{{ $c['email'] }}</a>.</li>
    <li>Our services are available to members in Pakistan and overseas; prices are charged in Pakistani Rupees (PKR).</li></ul></div>
  <div class="card"><h2>2. Cancelling before activation</h2><p>If your payment was taken but the package has not yet been activated, you may cancel by contacting us within 24 hours. We will cancel the order and refund the full amount under our <a href="{{ url('/refund-policy') }}">Refund Policy</a> (refund initiated within 7 working days).</p></div>
  <div class="card"><h2>3. Cancelling after activation</h2><p>Once a package is active you can stop using it at any time, and it will not renew automatically. Because the digital service has already been delivered, used or partly used packages are not refundable, except where the <a href="{{ url('/refund-policy') }}">Refund Policy</a> applies (for example duplicate charges, failed activation, or a service fault on our side).</p></div>
  <div class="card"><h2>4. Dissatisfaction with the service</h2><p>If you are unhappy with the service you received, contact us within 7 days of purchase. We will investigate and, where the service did not work as described, either fix the issue, extend your package, or refund you in line with the Refund Policy. See also our <a href="{{ url('/complaints-policy') }}">Complaints Policy</a>.</p></div>
  <div class="card"><h2>5. Account deletion</h2><p>You can delete your account at any time from your account settings. Deleting your account ends any active package without a refund for the unused period.</p></div>
@endif
  <p class="muted">Operated by {{ $c['name'] }} (SECP CUIN {{ $c['cuin'] }}, NTN {{ $c['ntn'] }}), {{ $c['address'] }}. Last updated: {{ date('F Y') }}.</p>
</div></section>
@endsection
