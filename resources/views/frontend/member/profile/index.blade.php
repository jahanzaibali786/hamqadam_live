@extends('frontend.layouts.member_panel')
@section('panel_content')
<link rel="stylesheet" href="{{ static_asset('assets/css/hamqadam-member-reference-v2.css') }}?v=f20261202">
<div class="hm-profile-ref hm-profile-fixed-rails">
<div class="hm-profile-ref-hero">
 @include('frontend.member.partials.badge_ring_open')<img class="hm-profile-ref-avatar" src="{{ $member->photo ? uploaded_asset($member->photo) : static_asset('assets/img/avatar-place.png') }}" alt="Profile photo">@include('frontend.member.partials.badge_ring_close')
 <div><div class="hm-eyebrow">Profile Management</div><h2>{{ $member->first_name }} {{ $member->last_name }}</h2><div class="hm-profile-ref-meta">Manage your introduction, personal details, family, education, career and partner preferences.</div><a href="{{ route('member_profile', $member->id) }}" class="btn btn-outline-primary btn-sm mt-2">View Public Profile</a></div>
</div>
<div class="hm-profile-ref-tabs" role="tablist" aria-label="Profile information sections">
<button type="button" class="hm-profile-ref-tab" role="tab" data-group="overview" aria-selected="true">Personal Details</button>
<button type="button" class="hm-profile-ref-tab" role="tab" data-group="education" aria-selected="false">Education & Career</button>
<button type="button" class="hm-profile-ref-tab" role="tab" data-group="lifestyle" aria-selected="false">Lifestyle & Background</button>
<button type="button" class="hm-profile-ref-tab" role="tab" data-group="preferences" aria-selected="false">Partner Preferences</button>
<button type="button" class="hm-profile-ref-tab" role="tab" data-group="security" aria-selected="false">Account & Security</button>
</div>
<div class="hm-profile-parity-grid">
<nav class="hm-profile-parity-steps" aria-label="Profile completion steps">
@foreach([['About Me','Basic Information'],['Personal Details','Religion, Caste, Family'],['Education & Career','Professional Life'],['Lifestyle','Habits & Preferences'],['Family Details','About Your Family'],['Photos & Media','Add Photos & Videos'],['Preferences','Partner Expectations'],['Verification','Identity & Selfie'],['Review & Submit','Check & Publish']] as $step)
<button type="button" class="hm-profile-parity-step" data-step="{{ $loop->index }}" aria-current="{{ $loop->first?'step':'false' }}"><span>{{ $loop->iteration }}</span><div><b>{{ $step[0] }}</b><small>{{ $step[1] }}</small></div></button>
@endforeach
</nav>
<div class="hm-profile-parity-center">
<div id="hm-profile-ref-content">

@include('frontend.member.partials.design_header', ['title' => "My Profile", 'subtitle' => "Tell your story and keep your details up to date.", 'icon' => "la-user"])

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0 h6">{{translate('Introduction')}}</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('member.introduction.update', $member->member->id) }}" method="POST">
                @csrf
                <div class="form-group row">
                    <label class="col-md-2 col-form-label">{{translate('Introduction')}}</label>
                    <div class="col-md-10">
                        <textarea type="text" name="introduction" class="form-control" maxlength="2500" rows="6" placeholder="{{translate('Introduction')}}" required>{{ $member->member->introduction }}</textarea>
                    </div>
                </div>
                <div class="text-right">
                    <button type="submit" class="btn btn-primary btn-sm">{{translate('Update')}}</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Email Change -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0 h6">{{ translate('Change your email')}}</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('user.change.email') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-2">
                        <label>{{ translate('Your Email') }}</label>
                    </div>
                    <div class="col-md-10">
                        <div class="input-group mb-3">
                          <input type="email" class="form-control" placeholder="{{ translate('Your Email')}}" name="email" value="{{ Auth::user()->email }}" />
                          <div class="input-group-append">
                             <button type="button" class="btn btn-outline-secondary new-email-verification" disabled>
                                 <span class="d-none loading">
                                     <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                     {{ translate('Sending Email...') }}
                                 </span>
                                 <span class="default">{{ translate('Verify') }}</span>
                             </button>
                          </div>
                        </div>
                        <div class="form-group mb-0 text-right">
                            <button type="submit" class="btn btn-sm btn-primary">{{translate('Update')}}</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Basic Information -->
    @include('frontend.member.profile.basic_info')

    <!-- Registration Details -->
    @include('frontend.member.profile.registration_details')

    <!-- Present Address -->
    @php
        $default_country_id    = \App\Models\Country::where('name', 'Pakistan')->value('id');
        $present_address      = \App\Models\Address::where('type','present')->where('user_id',$member->id)->first();
        $present_country_id   = $present_address->country_id ?? $default_country_id ?? "";
        $present_state_id     = $present_address->state_id ?? "";
        $present_city_id      = $present_address->city_id ?? "";
        $present_postal_code  = $present_address->postal_code ?? "";
    @endphp
    @if(get_setting('member_present_address_section') == 'on')
      @include('frontend.member.profile.present_address')
    @endif

    <!-- Education -->
    @if(get_setting('member_education_section') == 'on')
      @include('frontend.member.profile.education.index')
    @endif

    <!-- Career -->
    @if(get_setting('member_career_section') == 'on')
      @include('frontend.member.profile.career.index')
    @endif

    <!-- Physical Attributes -->
    @if(get_setting('member_physical_attributes_section') == 'on')
      @include('frontend.member.profile.physical_attributes')
    @endif

    <!-- Language -->
    @if(get_setting('member_language_section') == 'on')
      @include('frontend.member.profile.language')
    @endif

    <!-- Hobbies  -->
    @if(get_setting('member_hobbies_and_interests_section') == 'on')
      @include('frontend.member.profile.hobbies_interest')
    @endif

    <!-- Personal Attitude & Behavior -->
    @if(get_setting('member_personal_attitude_and_behavior_section') == 'on')
      @include('frontend.member.profile.attitudes_behavior')
    @endif

    <!-- Residency Information -->
    @if(get_setting('member_residency_information_section') == 'on')
      @include('frontend.member.profile.residency_information')
    @endif

    <!-- Spiritual & Social Background -->
    @php
        $default_religion_id  = \App\Models\Religion::where('name', 'Islam')->value('id');
        $member_religion_id   =  $member->spiritual_backgrounds->religion_id ?? $default_religion_id ?? "";
        $member_caste_id      =  $member->spiritual_backgrounds->caste_id ?? "";
        $member_sub_caste_id  =  $member->spiritual_backgrounds->sub_caste_id ?? "";
    @endphp
    @if(get_setting('member_spiritual_and_social_background_section') == 'on')
      @include('frontend.member.profile.spiritual_backgrounds')
    @endif

    <!-- Life Style -->
    @if(get_setting('member_life_style_section') == 'on')
      @include('frontend.member.profile.lifestyle')
    @endif

    <!-- Astronomic Information  -->
    @if(get_setting('member_astronomic_information_section') == 'on')
      @include('frontend.member.profile.astronomic_information')
    @endif

    <!-- Permanent Address -->
    @php
        $permanent_address      = \App\Models\Address::where('type','permanent')->where('user_id',$member->id)->first();
        $permanent_country_id   = $permanent_address->country_id ?? $default_country_id ?? "";
        $permanent_state_id     = $permanent_address->state_id ?? "";
        $permanent_city_id      = $permanent_address->city_id ?? "";
        $permanent_postal_code  = $permanent_address->postal_code ?? "";
    @endphp
    @if(get_setting('member_permanent_address_section') == 'on')
      @include('frontend.member.profile.permanent_address')
    @endif

    <!-- Family Information -->
    @if(get_setting('member_family_information_section') == 'on')
      @include('frontend.member.profile.family_information')
    @endif

    <!-- Partner Expectation -->
    @php
        $partner_religion_id   = $member->partner_expectations->religion_id ?? $default_religion_id ?? "";
        $partner_caste_id      = $member->partner_expectations->caste_id ?? "";
        $partner_sub_caste_id  = $member->partner_expectations->sub_caste_id ?? "";
        $partner_country_id    = $member->partner_expectations->preferred_country_id ?? $default_country_id ?? "";
        $partner_state_id      = $member->partner_expectations->preferred_state_id ?? "";
    @endphp
    @if(get_setting('member_partner_expectation_section') == 'on')
      @include('frontend.member.profile.partner_expectation')
    @endif

    @if(get_setting('additional_profile_section') == 'on')
      @include('frontend.member.profile.additional_attributes')
    @endif

</div>
<div class="hm-profile-parity-bottom"><button type="button" class="hm-profile-step-back btn btn-outline-primary">← Back</button><button type="button" class="hm-profile-step-next btn btn-primary">Save &amp; Continue →</button></div>
</div>
<aside class="hm-profile-parity-side">
<section class="hm-profile-parity-preview"><div class="hm-profile-parity-aside-header"><b><i class="las la-eye"></i> Profile Preview</b><a href="{{ route('member_profile',$member->id) }}">View Public Profile</a></div>
<img src="{{ $member->photo?uploaded_asset($member->photo):static_asset('assets/img/avatar-place.png') }}" alt="Your profile" loading="lazy">
<h3>{{ $member->first_name }} {{ $member->last_name }}</h3><p>{{ \Illuminate\Support\Str::limit((string)($member->member?->introduction??'Complete your introduction to tell your story.'),140) }}</p>
</section>
<section class="hm-profile-parity-tips"><h3>💡 Profile Tips</h3><p>✓ Add a clear profile photo</p><p>✓ Write a meaningful bio</p><p>✓ Complete all profile steps</p><p>✓ Verify your identity</p><p>✓ Update partner preferences</p></section>
</aside>
</div>
</div>
@endsection

@section('modal')
    @include('modals.create_edit_modal')
    @include('modals.delete_modal')
@endsection

@section('script')
<script type="text/javascript">

    $(document).ready(function(){
        mark_required_profile_fields();
        get_states_by_country_for_present_address();
        get_cities_by_state_for_present_address();
        get_states_by_country_for_permanent_address();
        get_cities_by_state_for_permanent_address();
        get_castes_by_religion_for_member();
        get_sub_castes_by_caste_for_member();
        get_castes_by_religion_for_partner();
        get_sub_castes_by_caste_for_partner();
        get_states_by_country_for_partner();
    });

    function mark_required_profile_fields() {
        $('.card form').find('input[required], select[required], textarea[required]').each(function () {
            var field = $(this);
            var id = field.attr('id');
            var label = id ? $('label[for="' + id + '"]').first() : $();

            if (!label.length) {
                label = field.closest('.form-group, .col-md-6, .col-md-10').find('label').first();
            }

            var hasRequiredMark = label.find('.required-asterisk').length ||
                label.find('.text-danger').filter(function () {
                    return $(this).text().trim() === '*';
                }).length;

            if (label.length && !hasRequiredMark) {
                label.append(' <span class="text-danger required-asterisk">*</span>');
            }
        });
    }

    // For Present address
    function get_states_by_country_for_present_address(){
        var present_country_id = $('#present_country_id').val();
            $.post('{{ route('states.get_state_by_country') }}',{_token:'{{ csrf_token() }}', country_id:present_country_id}, function(data){
                $('#present_state_id').html(null);
                for (var i = 0; i < data.length; i++) {
                    $('#present_state_id').append($('<option>', {
                        value: data[i].id,
                        text: data[i].name
                    }));
                }
                $("#present_state_id > option").each(function() {
                    if(this.value == '{{$present_state_id}}'){
                        $("#present_state_id").val(this.value).change();
                    }
                });

                AIZ.plugins.bootstrapSelect('refresh');

                get_cities_by_state_for_present_address();
            });
        }

    function get_cities_by_state_for_present_address(){
		var present_state_id = $('#present_state_id').val();
    		$.post('{{ route('cities.get_cities_by_state') }}',{_token:'{{ csrf_token() }}', state_id:present_state_id}, function(data){
    		    $('#present_city_id').html(null);
    		    for (var i = 0; i < data.length; i++) {
    		        $('#present_city_id').append($('<option>', {
    		            value: data[i].id,
    		            text: data[i].name
    		        }));
    		    }
    		    $("#present_city_id > option").each(function() {
    		        if(this.value == '{{$present_city_id}}'){
    		            $("#present_city_id").val(this.value).change();
    		        }
    		    });

    		    AIZ.plugins.bootstrapSelect('refresh');
    		});
    	}

    $('#present_country_id').on('change', function() {
  	    get_states_by_country_for_present_address();
  	});

    $('#present_state_id').on('change', function() {
  	    get_cities_by_state_for_present_address();
  	});

    // For permanent address
    function get_states_by_country_for_permanent_address(){
        var permanent_country_id = $('#permanent_country_id').val();
            $.post('{{ route('states.get_state_by_country') }}',{_token:'{{ csrf_token() }}', country_id:permanent_country_id}, function(data){
                $('#permanent_state_id').html(null);
                for (var i = 0; i < data.length; i++) {
                    $('#permanent_state_id').append($('<option>', {
                        value: data[i].id,
                        text: data[i].name
                    }));
                }
                $("#permanent_state_id > option").each(function() {
                    if(this.value == '{{$permanent_state_id}}'){
                        $("#permanent_state_id").val(this.value).change();
                    }
                });

                AIZ.plugins.bootstrapSelect('refresh');

                get_cities_by_state_for_permanent_address();
            });
    }

    function get_cities_by_state_for_permanent_address(){
        var permanent_state_id = $('#permanent_state_id').val();
            $.post('{{ route('cities.get_cities_by_state') }}',{_token:'{{ csrf_token() }}', state_id:permanent_state_id}, function(data){
                $('#permanent_city_id').html(null);
                for (var i = 0; i < data.length; i++) {
                    $('#permanent_city_id').append($('<option>', {
                        value: data[i].id,
                        text: data[i].name
                    }));
                }
                $("#permanent_city_id > option").each(function() {
                    if(this.value == '{{$permanent_city_id}}'){
                        $("#permanent_city_id").val(this.value).change();
                    }
                });

                AIZ.plugins.bootstrapSelect('refresh');
            });
    }

    $('#permanent_country_id').on('change', function() {
        get_states_by_country_for_permanent_address();
    });

    $('#permanent_state_id').on('change', function() {
        get_cities_by_state_for_permanent_address();
    });

    // get castes and subcastes For member
    function get_castes_by_religion_for_member(){
        var member_religion_id = $('#member_religion_id').val();
            $.post('{{ route('castes.get_caste_by_religion') }}',{_token:'{{ csrf_token() }}', religion_id:member_religion_id}, function(data){
                $('#member_caste_id').html(null);
                for (var i = 0; i < data.length; i++) {
                    $('#member_caste_id').append($('<option>', {
                        value: data[i].id,
                        text: data[i].name
                    }));
                }
                $("#member_caste_id > option").each(function() {
                    if(this.value == '{{$member_caste_id}}'){
                        $("#member_caste_id").val(this.value).change();
                    }
                });
                AIZ.plugins.bootstrapSelect('refresh');

                get_sub_castes_by_caste_for_member();
            });
        }

    function get_sub_castes_by_caste_for_member(){
        var member_caste_id = $('#member_caste_id').val();
            $.post('{{ route('sub_castes.get_sub_castes_by_religion') }}',{_token:'{{ csrf_token() }}', caste_id:member_caste_id}, function(data){
                $('#member_sub_caste_id').html(null);
                for (var i = 0; i < data.length; i++) {
                    $('#member_sub_caste_id').append($('<option>', {
                        value: data[i].id,
                        text: data[i].name
                    }));
                }
                $("#member_sub_caste_id > option").each(function() {
                    if(this.value == '{{$member_sub_caste_id}}'){
                        $("#member_sub_caste_id").val(this.value).change();
                    }
                });
                AIZ.plugins.bootstrapSelect('refresh');
            });
        }

    $('#member_religion_id').on('change', function() {
        get_castes_by_religion_for_member();
    });

    $('#member_caste_id').on('change', function() {
        get_sub_castes_by_caste_for_member();
    });

    // get castes and subcastes For partner
    function get_castes_by_religion_for_partner(){
        var partner_religion_id = $('#partner_religion_id').val();
            $.post('{{ route('castes.get_caste_by_religion') }}',{_token:'{{ csrf_token() }}', religion_id:partner_religion_id}, function(data){
                $('#partner_caste_id').html(null);
                for (var i = 0; i < data.length; i++) {
                    $('#partner_caste_id').append($('<option>', {
                        value: data[i].id,
                        text: data[i].name
                    }));
                }
                $("#partner_caste_id > option").each(function() {
                    if(this.value == '{{$partner_caste_id}}'){
                        $("#partner_caste_id").val(this.value).change();
                    }
                });
                AIZ.plugins.bootstrapSelect('refresh');

                get_sub_castes_by_caste_for_partner();
            });
        }

    function get_sub_castes_by_caste_for_partner(){
        var partner_caste_id = $('#partner_caste_id').val();
            $.post('{{ route('sub_castes.get_sub_castes_by_religion') }}',{_token:'{{ csrf_token() }}', caste_id:partner_caste_id}, function(data){
                $('#partner_sub_caste_id').html(null);
                for (var i = 0; i < data.length; i++) {
                    $('#partner_sub_caste_id').append($('<option>', {
                        value: data[i].id,
                        text: data[i].name
                    }));
                }
                $("#partner_sub_caste_id > option").each(function() {
                    if(this.value == '{{$partner_sub_caste_id}}'){
                        $("#partner_sub_caste_id").val(this.value).change();
                    }
                });
                AIZ.plugins.bootstrapSelect('refresh');
            });
        }

    $('#partner_religion_id').on('change', function() {
        get_castes_by_religion_for_partner();
    });

    $('#partner_caste_id').on('change', function() {
        get_sub_castes_by_caste_for_partner();
    });

    // For partner address
    function get_states_by_country_for_partner(){
        var partner_country_id = $('#partner_country_id').val();
            $.post('{{ route('states.get_state_by_country') }}',{_token:'{{ csrf_token() }}', country_id:partner_country_id}, function(data){
                $('#partner_state_id').html(null);
                for (var i = 0; i < data.length; i++) {
                    $('#partner_state_id').append($('<option>', {
                        value: data[i].id,
                        text: data[i].name
                    }));
                }
                $("#partner_state_id > option").each(function() {
                    if(this.value == '{{$partner_state_id}}'){
                        $("#partner_state_id").val(this.value).change();
                    }
                });

                AIZ.plugins.bootstrapSelect('refresh');
            });
    }

    $('#partner_country_id').on('change', function() {
        get_states_by_country_for_partner();
    });

    //  education Add edit , status change
    function education_add_modal(id){
       $.post('{{ route('education.create') }}',{_token:'{{ @csrf_token() }}', id:id}, function(data){
           $('.create_edit_modal_content').html(data);
           $('.create_edit_modal').modal('show');
       });
    }

    function education_edit_modal(id){
        $.post('{{ route('education.edit') }}',{_token:'{{ @csrf_token() }}', id:id}, function(data){
            $('.create_edit_modal_content').html(data);
            $('.create_edit_modal').modal('show');
        });
    }

    function update_education_present_status(el) {
        if (el.checked) {
            var status = 1;
        } else {
            var status = 0;
        }
        $.post('{{ route('education.update_education_present_status') }}', {
            _token: '{{ csrf_token() }}',
            id: el.value,
            status: status
        }, function (data) {
            if (data == 1) {
                location.reload();
            } else {
                AIZ.plugins.notify('danger', 'Something went wrong');
            }
        });
    }

    function update_highest_degree(el) {
        if (el.checked) {
            var status = 1;
        } else {
            var status = 0;
        }
        $.post('{{ route('education.update_highest_degree') }}', {
            _token: '{{ csrf_token() }}',
            id: el.value,
            status: status
        }, function(data) {
            if (data == 1) {
                AIZ.plugins.notify('success', 'Data updated successfully');
                location.reload();
            } else {
                AIZ.plugins.notify('danger', 'Something went wrong');
            }
        });
    }


    //  Career Add edit , status change
    function career_add_modal(id){
       $.post('{{ route('career.create') }}',{_token:'{{ @csrf_token() }}', id:id}, function(data){
           $('.create_edit_modal_content').html(data);
           $('.create_edit_modal').modal('show');
       });
    }

    function career_edit_modal(id){
        $.post('{{ route('career.edit') }}',{_token:'{{ @csrf_token() }}', id:id}, function(data){
            $('.create_edit_modal_content').html(data);
            $('.create_edit_modal').modal('show');
        });
    }

    function update_career_present_status(el) {
        if (el.checked) {
            var status = 1;
        } else {
            var status = 0;
        }
        $.post('{{ route('career.update_career_present_status') }}', {
            _token: '{{ csrf_token() }}',
            id: el.value,
            status: status
        }, function (data) {
            if (data == 1) {
                location.reload();
            } else {
                AIZ.plugins.notify('danger', 'Something went wrong');
            }
        });
    }

    var currentEmail = $("input[name=email]").val();
    var verifyBtn = $('.new-email-verification');

    function toggleVerifyButton() {
        var newEmail = $("input[name=email]").val();
        if (newEmail === currentEmail) {
            verifyBtn.prop('disabled', true);
        } else {
            verifyBtn.prop('disabled', false);
        }
    }

    toggleVerifyButton();

    $("input[name=email]").on('keyup change', function() {
        toggleVerifyButton();
    });

    $('.new-email-verification').on('click', function() {
        $(this).find('.loading').removeClass('d-none');
        $(this).find('.default').addClass('d-none');
        var email = $("input[name=email]").val();

        $.post('{{ route('user.new.verify') }}', {_token:'{{ csrf_token() }}', email: email}, function(data){
            data = JSON.parse(data);
            $('.default').removeClass('d-none');
            $('.loading').addClass('d-none');
            if(data.status == 2)
                AIZ.plugins.notify('warning', data.message);
            else if(data.status == 1)
                AIZ.plugins.notify('success', data.message);
            else
                AIZ.plugins.notify('danger', data.message);
        });
    });

    document.addEventListener('DOMContentLoaded', function() {
        const select = document.getElementById('gender');
        const dobInput = document.getElementById("date_of_birth"); 
        function initDatepicker(maxDate) {
            let existingDate = dobInput.value;
            if ($(dobInput).data('daterangepicker')) {
                $(dobInput).data('daterangepicker').remove();
            }
            $(dobInput).daterangepicker({
                singleDatePicker: true,
                showDropdowns: true,
                maxDate: maxDate,
                startDate: existingDate ? existingDate : maxDate, 
                autoUpdateInput: true,
                locale: {
                    format: 'YYYY-MM-DD'
                },
            });
        }
        initDatepicker(select.options[select.selectedIndex].getAttribute('startdate'));
        select.addEventListener('change', function() {
            const maxDate = this.options[this.selectedIndex].getAttribute('startdate');
            initDatepicker(maxDate);
        });
    });
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
 const root=document.querySelector('.hm-profile-ref');
 if (!root) return;
 const content=root.querySelector('#hm-profile-ref-content');
 const cards=[...content.children].filter(el=>el.classList.contains('card'));
 const mapping=[
 ['introduction','basic information'],
 ['registration details','present address','physical attributes','spiritual background'],
 ['education','career'],['language','hobbies','attitude','residency','lifestyle'],
 ['family information','permanent address'],['gallery','photos'],
 ['partner','expectation'],['email','verification'],['additional attributes']
 ];
 const steps=[...root.querySelectorAll('.hm-profile-parity-step')];
 const footerBack=root.querySelector('.hm-profile-step-back'),footerNext=root.querySelector('.hm-profile-step-next');
 cards.forEach(card=>{
  const title=(card.querySelector('.card-header')?.textContent||'').toLowerCase().trim();
  let index=mapping.findIndex(words=>words.some(term=>title.includes(term)));
  if(index<0)index=1;
  card.dataset.profileStep=String(index);
 });
 const display=(n)=>{
   const selected=Math.max(0,Math.min(mapping.length-1,n));
   cards.forEach(card=>{card.hidden=Number(card.dataset.profileStep)!==selected;});
   steps.forEach((step,i)=>{step.classList.toggle('selected',i===selected);step.setAttribute('aria-current',i===selected?'step':'false');});
   footerBack.disabled=selected===0;footerNext.textContent=selected===steps.length-1?'Review Complete':'Save & Continue →';
   root.dataset.currentStep=String(selected);
 };
 steps.forEach((step,i)=>step.addEventListener('click',()=>display(i)));
 footerBack.addEventListener('click',()=>display(Number(root.dataset.currentStep||0)-1));
 footerNext.addEventListener('click',()=>{
  const index=Number(root.dataset.currentStep||0);
  const visible=cards.filter(card=>Number(card.dataset.profileStep)===index);
  const dirty=visible.find(card=>[...card.querySelectorAll('input,select,textarea')].some(el=>el.dataset.initialValue!==undefined&&el.dataset.initialValue!==el.value));
  if(dirty){dirty.querySelector('button[type=submit]')?.focus();dirty.querySelector('button[type=submit]')?.scrollIntoView({block:'nearest'});return;}
  display(index+1);
 });
 display(0);
});
</script>
@endsection
