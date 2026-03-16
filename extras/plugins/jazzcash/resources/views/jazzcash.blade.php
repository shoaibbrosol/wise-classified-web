@php
	$post ??= [];
	$jazzcashPaymentMethod ??= [];
@endphp

<div class="row payment-plugin" id="jazzcashPayment" style="display: none;">
	<div class="col-md-10 col-sm-12 box-center center mt-4 mb-0">
		<div class="row">

			<div class="col-xl-12 text-center">
				<img class="img-fluid"
					 src="{{ url('plugins/jazzcash/images/jazzcash.webp') }}"
					 title="{{ trans('jazzcash::messages.payment_with') }}"
					 alt="{{ trans('jazzcash::messages.payment_with') }}"
				>
			</div>

			<div class="col-xl-12 mt-3">
				<div id="jazzcashDescription">
					<div class="card card-default">

						<div class="card-header">
							<h3 class="panel-title">
								{{ trans('jazzcash::messages.payment_details') }}
							</h3>
						</div>

						<div class="card-body">
							<h3><strong>{{ trans('jazzcash::messages.Follow the steps below to complete your payment') }}:</strong></h3>
							<ul>
{{--								<li>--}}
{{--									<strong>{{ trans('jazzcash::messages.Reason for payment') }}: </strong>--}}
{{--									{{ trans('jazzcash::messages.Listing') }} #{{ data_get($post, 'id') ?? 'ID' }} - <span class="package-name"></span>--}}
{{--								</li>--}}
								<li>
									<strong>{{ trans('jazzcash::messages.Amount') }}: </strong>
									<span class="amount-currency currency-in-left" style="display: none;"></span>
									<span class="payable-amount">0</span>
									<span class="amount-currency currency-in-right" style="display: none;"></span>
								</li>
							</ul>

							<div class="mb-3">
								<label for="cnic_number" class="form-label">CNIC</label>
								<input type="text" name="cnic_number" id="cnic_number" class="form-control" placeholder="Last 6 Digits CNIC" required>
							</div>
							<div class="mb-3">
								<label for="phone_number" class="form-label">JazzCash Phone Number</label>
								<input type="text" name="phone_number" id="phone_number" class="form-control" placeholder="Phone Number" required>
							</div>
							<hr class="border-0 bg-secondary">

{{--							<p>{{ trans('jazzcash::messages.jazzcash_instructions') }}</p>--}}
							{!! data_get($jazzcashPaymentMethod, 'description') ?? '...' !!}
						</div>
					</div>
				</div>
			</div>

		</div>
	</div>
</div>

@section('after_scripts')
	@parent
	<script>
		onDocumentReady((event) => {
			const params = {hasForm: true, hasLocalAction: true};

			loadPaymentGateway('jazzcash', params);
		});
	</script>
@endsection
