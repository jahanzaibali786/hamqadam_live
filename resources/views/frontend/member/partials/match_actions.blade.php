@php
    $targetId = (int) $person->id;
    $status = $matchActions['status'];
    $thread = $matchActions['thread'];
@endphp
{{-- One reusable action layout for Dashboard, Matched Profiles and member discovery.
     Keep every existing destination and the chat-acceptance gate. --}}
<div class="hm-match-controls hm-appreciation-card-actions" aria-label="Actions for {{ $person->first_name }}">
    <a class="hm-match-send hm-card-action--profile" href="{{ $detailUrl }}"><i class="las la-eye" aria-hidden="true"></i> View Profile</a>
    <a class="hm-match-send hm-card-action--why hm-why-trigger" href="{{ route('member.match.why', $targetId) }}" data-why-url="{{ route('member.match.why.json', $targetId) }}" aria-label="Why This Match?" data-tip="Why This Match?"><i class="las la-magic" aria-hidden="true"></i> <span class="hm-act-label">Why This Match?</span></a>
    <a class="hm-match-send hm-card-action--interest" href="{{ route('member.workflow.show', $targetId) }}" aria-label="Send Interest" data-tip="Send Interest"><i class="las la-heart" aria-hidden="true"></i> <span class="hm-act-label">Send Interest</span></a>
    <a class="hm-match-send hm-card-action--proposal" href="{{ route('member.workflow.show', $targetId) }}" aria-label="Send Proposal" data-tip="Send Proposal"><i class="las la-envelope-open" aria-hidden="true"></i> <span class="hm-act-label">Send Proposal</span></a>
    <a class="hm-match-send hm-card-action--gift" href="{{ route('member.gifts.compose', $targetId) }}" aria-label="Send Gift" data-tip="Send Gift"><i class="las la-gift" aria-hidden="true"></i> <span class="hm-act-label">Send Gift</span></a>
    @if ($status === 1)
        <a class="hm-match-send hm-card-action--chat" href="{{ $thread ? route('chat_view', $thread->id) : route('all.messages') }}"><i class="las la-comment-dots" aria-hidden="true"></i> Chat</a>
    @endif
    @include('frontend.member.partials.profile_appreciations', ['person' => $person])
</div>
