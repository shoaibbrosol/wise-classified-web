@extends('admin.layouts.master')
@section('title', 'Edit Push Notification')

@section('content')
    <div class="container mt-4">
        <h3>Edit Push Notification</h3>

        @include('admin.manual-notifications.segments')
        <form id="notificationForm" action="{{ route('admin.manual-notifications.update', $manualNotification) }}"
            method="POST" enctype="multipart/form-data" class="mt-4">
            @csrf
            @method('PUT')
            @include('admin.manual-notifications.form', ['notification' => $manualNotification])
        </form>
    </div>
@endsection
@section('after_scripts')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function () {
            document.querySelectorAll('input[name="send_now"]').forEach(el => {
                el.addEventListener('change', function () {
                    document.querySelector('.schedule-input').style.display = (this.value == '0') ? 'block' : 'none';
                });
            });
        });

        $('#notificationForm').on('submit', function (e) {
            const segmentValue = $('#segment_selector').val();
            const sendNow = $('input[name="send_now"]:checked').val();
            const triggerAt = $('input[name="trigger_at"]').val();

            $('#segment_selector').removeClass('is-invalid');
            $('#segment_selector_error').remove();
            $('input[name="trigger_at"]').removeClass('is-invalid');
            $('#trigger_at_error').remove();

            let hasError = false;

            if (segmentValue === 'create_custom_segment') {
                e.preventDefault();
                $('#segment_selector').addClass('is-invalid').after(`
                    <div class="invalid-feedback d-block" id="segment_selector_error">
                        Please create or select a valid custom segment.
                    </div>
                `);
                hasError = true;
            }

            if (sendNow === '0' && !triggerAt) {
                e.preventDefault();
                $('input[name="trigger_at"]').addClass('is-invalid').after(`
                    <div class="invalid-feedback d-block" id="trigger_at_error">
                        Please select a date and time for scheduled notifications.
                    </div>
                `);
                hasError = true;
            }

            if (hasError) return;
        });

        // Clear segment error on change
        $('#segment_selector').on('change', function () {
            $('#segment_selector').removeClass('is-invalid');
            $('#segment_selector_error').remove();
        });


        // Segment JS
        $(document).ready(function () {
            $('#segment_selector').on('change', function () {
                if ($(this).val() === 'create_custom_segment') {
                    $('#customSegmentModal').modal('show');
                }
            });

            $('#customSegmentModal').on('hide.bs.modal', function () {
                if ($('#segment_selector').val() === 'create_custom_segment' && !$('#custom_segment_name').val()) {
                    $('#segment_selector').val('');
                }
            });

            $('#custom_segment_users').select2({
                dropdownParent: $('#customSegmentModal'),
                placeholder: 'Search users...',
                minimumInputLength: 2,
                width: '100%',
                ajax: {
                    url: '{{ route('user.search') }}',
                    dataType: 'json',
                    delay: 250,
                    data: function (params) {
                        return {
                            search: params.term
                        };
                    },
                    processResults: function (data) {
                        return {
                            results: data.map(user => ({
                                id: user.id,
                                text: user.name + ' (' + user.email + ')'
                            }))
                        };
                    },
                    cache: true
                },
            });


            $('#customSegmentForm').on('submit', function (e) {
                e.preventDefault();

                const $form = $(this);
                const $btn = $('#saveCustomSegmentBtn');
                const name = $('#custom_segment_name').val().trim();
                const users = $('#custom_segment_users').val();

                let valid = true;

                $('#custom_segment_name').removeClass('is-invalid');
                $('#segment_name_error').addClass('d-none');
                $('#custom_segment_users').removeClass('is-invalid');
                $('#segment_users_error').addClass('d-none');

                if (!name) {
                    $('#custom_segment_name').addClass('is-invalid');
                    $('#segment_name_error').removeClass('d-none');
                    valid = false;
                }

                if (!users || users.length === 0) {
                    $('#custom_segment_users').addClass('is-invalid');
                    $('#segment_users_error').removeClass('d-none');
                    valid = false;
                }

                if (!valid) return;

                $btn.prop('disabled', true).html(`
                                    <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>
                                    Saving...
                                `);

                $.ajax({
                    url: '{{ route("admin.manual-notifications.customsegment.store") }}',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        custom_segment_name: name,
                        custom_segment_users: users,
                    },
                    success: function (response) {
                        const segmentId = response.id;
                        const segmentName = response.name;
                        const segmentSlug = response.slug;

                        let group = $('#segment_selector optgroup[label="Custom Segments"]');
                        if (group.length === 0) {
                            group = $('<optgroup label="Custom Segments"></optgroup>').appendTo('#segment_selector');
                        }

                        group.append(`<option value="${segmentSlug}" selected>${segmentName}</option>`);
                        $('#segment_selector').val(segmentSlug).trigger('change');
                        console.log('Setting segment value to slug:', segmentSlug);


                        if ($('input[name="segment_slug"]').length === 0) {
                            $('<input>').attr({
                                type: 'hidden',
                                name: 'segment_slug',
                                value: segmentSlug
                            }).appendTo('form');
                        } else {
                            $('input[name="segment_slug"]').val(segmentSlug);
                        }

                        $('#customSegmentModal').modal('hide');
                        $('#custom_segment_name').val('');
                        $('#custom_segment_users').val(null).trigger('change');
                        $btn.prop('disabled', false).html('Save Segment');
                    },
                    error: function (xhr) {
                        $btn.prop('disabled', false).html('Save Segment');

                        const response = xhr.responseJSON;

                        if (xhr.status === 422) {
                            if (response?.message) {
                                $('#custom_segment_name').addClass('is-invalid');
                                $('#segment_name_error').removeClass('d-none').text(response.message);
                            }
                        } else if (response?.errors) {
                            if (response.errors.custom_segment_name) {
                                $('#custom_segment_name').addClass('is-invalid');
                                $('#segment_name_error').removeClass('d-none').text(response.errors.custom_segment_name[0]);
                            }

                            if (response.errors.custom_segment_users) {
                                $('#custom_segment_users').addClass('is-invalid');
                                $('#segment_users_error').removeClass('d-none').text(response.errors.custom_segment_users[0]);
                            }
                        } else {
                            alert('Failed to create custom segment. Please try again.');
                        }
                    }
                });
            });

        });

    </script>
@endsection