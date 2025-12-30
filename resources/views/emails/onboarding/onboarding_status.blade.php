{{--indentation matter--}}
@component('mail::message', ['name' => $userSnapshot['name']])
Below is the summary of the onboarding emails sent to associated users for {{ $customerBusinessName }}.
---

@foreach ($deliveryResults as $entry)
@if ($entry['status'])
### ✅ {{ $entry['email'] }} — Successfully sent
@else
### ❌ {{ $entry['email'] }} — Failed to send
@endif
@endforeach

---

@if(collect($deliveryResults)->contains(fn ($r) => $r['status'] === false))
❗ Some emails failed. Please contact the IT Department for assistance.
@else
✅ All onboarding emails were delivered successfully. For any queries, please contact the IT Department.
@endif

Best regards,
IT Department

@endcomponent
