@extends('admin.layouts.master')

@section('after_styles')
    <!-- Select2 -->
    <link href="{{ asset('assets/plugins/select2/css/select2.min.css') }}" rel="stylesheet" />
    <!-- Dropzone -->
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
                    <h4 class="m-0">Create Auction Sheet Quota</h4>
                    <a href="{{ route('quota.index') }}" class="btn btn-light btn-sm">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>
                </div>

                <div class="card-body p-4">
                    <form action="{{ route('quota.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="row g-3">
                            <!-- User Selection -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="required-field">User</label>
{{--                                    <select name="user_id" id="user_id" class="form-control select2" required>--}}
{{--                                        <option value="">Select User</option>--}}
{{--                                        @foreach($users as $user)--}}
{{--                                            @if($user?->id&&$user?->name&&$user?->email&&$user?->phone_national)--}}
{{--                                                <option value="{{ $user?->id }}" {{ old('user_id') == $user?->id ? 'selected' : '' }}>--}}
{{--                                                    {{ $user?->name }} ({{ $user?->email }}) ({{$user?->phone_national}})--}}
{{--                                                </option>--}}
{{--                                            @endif--}}

{{--                                        @endforeach--}}
{{--                                    </select>--}}
                                    <select name="user_id" id="user_id" class="form-control select2-ajax" required>
                                    </select>
                                    @error('user_id')
                                    <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            <!-- Quantity Field -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="required-field">Quota</label>
                                    <input type="number" name="quota" class="form-control" value="{{ old('quota') }}" required min="1" placeholder="Enter quota">
                                    @error('quantity')
                                    <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            <!-- Payment Method -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="required-field">Payment Method</label>
                                    <select name="payment_method" class="form-control" required>
                                        <option value="">Select Payment Method</option>
                                        <option value="credit_card" {{ old('payment_method') == 'credit_card' ? 'selected' : '' }}>Credit Card</option>
                                        <option value="bank_transfer" {{ old('payment_method') == 'bank_transfer' ? 'selected' : '' }}>Bank Transfer</option>
                                        <option value="cash" {{ old('payment_method') == 'cash' ? 'selected' : '' }}>Cash</option>
                                    </select>
                                    @error('payment_method')
                                    <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            <!-- Transaction Number -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="required-field">Transaction Number</label>
                                    <input type="text" name="transaction_number" class="form-control" value="{{ old('transaction_number') }}" required placeholder="Enter transaction reference">
                                    @error('transaction_number')
                                    <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <!-- Date Field -->

                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="required-field">Validity of Quota</label>
                                    <input type="date" name="valid_date" id="date" class="form-control"
                                           value="{{ old('valid_date') }}"
                                           required
                                           min="{{ date('Y-m-d') }}">
                                    @error('valid_date')
                                    <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>


                            <!-- Image 1 Upload -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="required-field">Image 1 (Proof)</label>
                                    <div class="custom-file">
                                        <input type="file" name="image1" id="image1" class="custom-file-input" accept="image/*">
                                        <label class="custom-file-label" for="image1">Choose file</label>
                                    </div>
                                    <img id="image1Preview" src="#" alt="Preview" class="file-input-preview img-thumbnail mt-2" style="display:none;">
                                    @error('image1')
                                    <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            <!-- Image 2 Upload -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Image 2 (Optional)</label>
                                    <div class="custom-file">
                                        <input type="file" name="image2" id="image2" class="custom-file-input" accept="image/*">
                                        <label class="custom-file-label" for="image2">Choose file</label>
                                    </div>
                                    <img id="image2Preview" src="#" alt="Preview" class="file-input-preview img-thumbnail mt-2" style="display:none;">
                                    @error('image2')
                                    <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-12 d-flex justify-content-end gap-2">
                                <button type="reset" class="btn btn-outline-secondary">
                                    <i class="fas fa-redo"></i> Reset
                                </button>
                                <button type="submit" class="btn btn-primary ladda-button" data-style="expand-right">
                                    <i class="fas fa-save"></i> Submit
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
    <!-- Select2 -->
    <script src="{{ asset('assets/plugins/select2/js/select2.min.js') }}"></script>
    <!-- Ladda Buttons -->
    <script src="{{ asset('assets/plugins/ladda/spin.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/ladda/ladda.min.js') }}"></script>

    <script>

        document.addEventListener('DOMContentLoaded', function () {
            const dateInput = document.getElementById('date');
            const today = new Date().toISOString().split('T')[0]; // Get today's date in YYYY-MM-DD
            dateInput.setAttribute('min', today); // Set minimum selectable date to today
        });
        $(document).ready(function() {
            // Initialize Select2
            // $('.select2').select2({
            //     placeholder: "Select a user",
            //     allowClear: true
            // });
            $('.select2-ajax').select2({
                placeholder: 'Search for a user',
                ajax: {
                    url: '{{ route('user.search') }}',
                    dataType: 'json',
                    delay: 250,
                    data: function (params) {
                        return {
                            search: params.term // search term
                        };
                    },
                    processResults: function (data) {
                        return {
                            results: data.map(user => ({
                                id: user.id,
                                text: `${user.name} (${user.email}) (${user.phone_national})`
                            }))
                        };
                    },
                    cache: true
                }
            });

            // Initialize Ladda buttons
            Ladda.bind('.ladda-button');

            // File input change handler for preview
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

            // Reset form handler
            $('button[type="reset"]').click(function() {
                $('.file-input-preview').hide();
                $('.custom-file-label').html('Choose file');
            });
        });
    </script>
@endsection