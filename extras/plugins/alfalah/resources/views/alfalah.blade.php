<div class="row payment-plugin" id="alfalahPayment" style="display: none;">
    <div class="col-md-10 col-sm-12 box-center center mt-4 mb-0">
        <div class="row">
            
            <div class="col-xl-12 text-center">
                <img class="img-fluid"
                     src="{{ url('plugins/alfalah/images/payment.jpg') }}"
                     title="{{ trans('alfalah::messages.payment_with') }}"
                     alt="{{ trans('alfalah::messages.payment_with') }}"
                >
            </div>
            
            <!-- ... -->
            
        </div>
    </div>
</div>

@section('after_scripts')
    @parent
    <script>
        onDocumentReady((event) => {
            const params = {hasForm: false, hasLocalAction: false};
            
            loadPaymentGateway('alfalah', params);
        });
    </script>
@endsection
