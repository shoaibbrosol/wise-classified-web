@extends('admin.layouts.master')

@section('after_styles')
    <link href="{{ asset('assets/plugins/select2/css/select2.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/plugins/dropzone/min/dropzone.min.css') }}" rel="stylesheet" />
    <style>
        .file-input-preview {
            max-width: 200px;
            max-height: 200px;
            margin-top: 10px;
            display: none;
        }
        .required-field::after {
            content: " *";
            color: red;
        }
    </style>
@endsection

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-10 col-md-12">
            <div class="card rounded shadow-sm">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h4 class="m-0">Update Auction Sheet Quota</h4>
                    <a href="{{ route('quota.index') }}" class="btn btn-light btn-sm">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>
                </div>

                <div class="card-body p-4">
                    <form action="{{ route('quota.update', $quota->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row g-3">
                            <!-- User Display (not editable) -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="required-field">User</label>
                                    <input type="text" class="form-control" value="{{ $quota->user_snapshot['name'] ?? '-' }} ({{ $quota->user_snapshot['email'] ?? '-' }})" disabled>
                                    <input type="hidden" name="user_id" value="{{ $quota->user_id }}">
                                </div>
                            </div>

                            <!-- Quota -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="required-field">Quota</label>
                                    <input type="number" name="quota" class="form-control" value="{{ old('quota', $quota->quota) }}" required min="1">
                                    @error('quota') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>
                            </div>

                            <!-- Payment Method -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="required-field">Payment Method</label>
                                    <select name="payment_method" class="form-control" required>
                                        <option value="">Select Payment Method</option>
                                        <option value="credit_card" {{ old('payment_method', $quota->payment_method) == 'credit_card' ? 'selected' : '' }}>Credit Card</option>
                                        <option value="bank_transfer" {{ old('payment_method', $quota->payment_method) == 'bank_transfer' ? 'selected' : '' }}>Bank Transfer</option>
                                        <option value="cash" {{ old('payment_method', $quota->payment_method) == 'cash' ? 'selected' : '' }}>Cash</option>
                                    </select>
                                    @error('payment_method') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>
                            </div>

                            <!-- Transaction Number -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="required-field">Transaction Number</label>
                                    <input type="text" name="transaction_number" class="form-control" value="{{ old('transaction_number', $quota->transaction_number) }}" required>
                                    @error('transaction_number') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>
                            </div>

                            <!-- Validity Date -->
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="required-field">Validity of Quota</label>
                                    <input type="date" name="valid_date" id="date" class="form-control"
                                           value="{{ old('valid_date', $quota->valid_date) }}"
                                           required>
                                    @error('valid_date') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>
                            </div>

                            <!-- Image 1 -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="required-field">Image 1 (Proof)</label>
                                    <div class="custom-file">
                                        <input type="file" name="image1" id="image1" class="custom-file-input" accept="image/*">
                                        <label class="custom-file-label" for="image1">Choose file</label>
                                    </div>
                                    <img id="image1Preview" src="#" alt="Preview" class="file-input-preview img-thumbnail mt-2" style="display:none;">
                                    @error('image1') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>
                            </div>

                            <!-- Image 2 -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Image 2 (Optional)</label>
                                    <div class="custom-file">
                                        <input type="file" name="image2" id="image2" class="custom-file-input" accept="image/*">
                                        <label class="custom-file-label" for="image2">Choose file</label>
                                    </div>
                                    <img id="image2Preview" src="#" alt="Preview" class="file-input-preview img-thumbnail mt-2" style="display:none;">
                                    @error('image2') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-12 d-flex justify-content-end gap-2">
                                <a href="{{ route('quota.index') }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-times"></i> Cancel
                                </a>
                                <button type="submit" id="updateBtn" class="btn btn-success ladda-button" data-style="expand-right">
                                    <i class="fas fa-save"></i> Update
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('after_scripts')
    <script src="{{ asset('assets/plugins/select2/js/select2.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/ladda/spin.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/ladda/ladda.min.js') }}"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const dateInput = document.getElementById('date');
            const today = new Date().toISOString().split('T')[0];
            dateInput.setAttribute('min', today);
        });
        $(document).ready(function () {
            const form = $('form');
            const dateInput = $('#date');
            const today = new Date().toISOString().split('T')[0];
            const updateBtn = document.querySelector('#updateBtn');
            const laddaBtn = Ladda.create(updateBtn);

            dateInput.attr('min', today); // Set min date

            // Handle form submission manually
            form.on('submit', function (e) {
                const selectedDate = dateInput.val();

                laddaBtn.start(); // start spinner manually

                if (selectedDate && selectedDate < today) {
                    e.preventDefault();

                    alert('Validity date cannot be in the past.');

                    laddaBtn.stop(); // stop spinner on invalid date
                }
            });

            $('.select2').select2();

           // Ladda.bind('.ladda-button');

            function readURL(input, previewId) {
                if (input.files && input.files[0]) {
                    var reader = new FileReader();
                    reader.onload = function(e) {
                        $(previewId).attr('src', e.target.result).show();
                    }
                    reader.readAsDataURL(input.files[0]);
                }
            }

            $("#image1").change(function() {
                readURL(this, '#image1Preview');
                $(this).next('.custom-file-label').html(this.files[0].name);
            });

            $("#image2").change(function() {
                readURL(this, '#image2Preview');
                $(this).next('.custom-file-label').html(this.files[0].name);
            });

            $('button[type="reset"]').click(function() {
                $('.file-input-preview').hide();
                $('.custom-file-label').html('Choose file');
            });
        });
    </script>
@endsection
