@switch($status)
  @case('pending_payment') <span class="badge bg-secondary-lt">Awaiting payment</span> @break
  @case('paid_escrow')     <span class="badge bg-yellow-lt">Paid — in escrow</span> @break
  @case('delivered')       <span class="badge bg-teal-lt">Delivered — confirm?</span> @break
  @case('completed')       <span class="badge bg-green-lt">Completed</span> @break
  @case('disputed')        <span class="badge bg-red-lt">Disputed</span> @break
  @case('refunded')        <span class="badge bg-secondary-lt">Refunded</span> @break
@endswitch
