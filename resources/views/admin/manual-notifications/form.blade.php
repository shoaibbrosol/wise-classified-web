<div class="row g-3">

    <div class="col-md-6 position-relative">
        <label for="segment_selector" class="form-label fw-bold">
            User Segment <span class="text-danger">*</span>
        </label>
        <div class="d-flex align-items-center">
            <select name="segment_slug" id="segment_selector" class="form-select me-2" required
                style="max-height: 200px; overflow-y: auto;">
                <optgroup label="System Segments">
                    <option value="all" {{ old('segment_slug', $notification->segment_slug ?? '') == 'all' ? 'selected' : '' }}>All User</option>
                    <option value="free" {{ old('segment_slug', $notification->segment_slug ?? '') == 'free' ? 'selected' : '' }}>Free User</option>
                    <option value="subscribed" {{ old('segment_slug', $notification->segment_slug ?? '') == 'subscribed' ? 'selected' : '' }}>Subscribed User</option>
                </optgroup>

                <optgroup label="Custom Segments">
                    <option value="create_custom_segment">+ Create New Segment</option>
                    @foreach($customSegments as $segment)
                        <option value="{{ $segment->slug }}" data-segment-id="{{ $segment->id }}"
                            data-segment-name="{{ $segment->name }}" {{ old('segment_slug', $notification->segment_slug ?? '') == $segment->slug ? 'selected' : '' }}>
                            {{ $segment->name }}
                        </option>
                    @endforeach
                </optgroup>
            </select>

        </div>
    </div>

    <div class="col-md-6">
        <label class="form-label">Title <span class="text-danger">*</span></label>
        <input type="text" name="title" class="form-control" maxlength="60"
            value="{{ old('title', $notification->title ?? '') }}" required>
    </div>

    <div class="col-md-6">
        <label class="form-label">Message <span class="text-danger">*</span></label>
        <input type="text" name="message" class="form-control" maxlength="150"
            value="{{ old('message', $notification->message ?? '') }}" required>
    </div>

    <div class="col-md-6">
        <label class="form-label">Redirect URL <span class="text-danger">*</span></label>
        <input type="url" name="redirect_url" class="form-control"
            value="{{ old('redirect_url', $notification->redirect_url ?? '') }}" required>
    </div>

    <div class="col-md-6 d-none">
        <label class="form-label">Target Platform <span class="text-danger">*</span></label>
        <select name="target_platform" class="form-select" required>
            <option value="app" {{ old('target_platform', $notification->target_platform ?? '') == 'app' ? 'selected' : '' }}>App</option>
            <option value="web" {{ old('target_platform', $notification->target_platform ?? '') == 'web' ? 'selected' : '' }}>Web</option>
            <option value="both" {{ old('target_platform', $notification->target_platform ?? '') == 'both' ? 'selected' : '' }}>Both</option>
        </select>
    </div>

    {{-- <div class="col-md-4">
        <label class="form-label">Priority</label>
        <select name="priority" class="form-select">
            <option value="">None</option>
            <option value="1st" {{ old('priority', $notification->priority ?? '') == '1st' ? 'selected' : '' }}>1st
            </option>
            <option value="2nd" {{ old('priority', $notification->priority ?? '') == '2nd' ? 'selected' : '' }}>2nd
            </option>
            <option value="3rd" {{ old('priority', $notification->priority ?? '') == '3rd' ? 'selected' : '' }}>3rd
            </option>
        </select>
    </div> --}}

    <div class="col-md-4">
        <label class="form-label">Repeat</label>
        <select name="repeat" class="form-select">
            <option value="none" {{ old('repeat', $notification->repeat ?? '') == 'none' ? 'selected' : '' }}>None
            </option>
            <option value="daily" {{ old('repeat', $notification->repeat ?? '') == 'daily' ? 'selected' : '' }}>Daily
            </option>
            <option value="weekly" {{ old('repeat', $notification->repeat ?? '') == 'weekly' ? 'selected' : '' }}>Weekly
            </option>
            <option value="monthly" {{ old('repeat', $notification->repeat ?? '') == 'monthly' ? 'selected' : '' }}>
                Monthly</option>
        </select>
    </div>

    <div class="col-md-4">
        <label class="form-label">Schedule</label>
        @php
            $sendNowValue = old('send_now', $notification->send_now ?? '1');
        @endphp

        <div class="form-check mb-1">
            <input class="form-check-input" type="radio" name="send_now" value="1" id="sendNow" {{ $sendNowValue == '1' ? 'checked' : '' }}>
            <label class="form-check-label" for="sendNow">Send Now</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="send_now" value="0" id="scheduleLater" {{ $sendNowValue == '0' ? 'checked' : '' }}>
            <label class="form-check-label" for="scheduleLater">Schedule for Later</label>
        </div>

    </div>

    <div class="col-md-6 schedule-input" style="{{ $sendNowValue == '0' ? '' : 'display:none;' }}">

        <label class="form-label">Trigger Date & Time</label>
        <input type="datetime-local" name="trigger_at" class="form-control"
            value="{{ old('trigger_at', isset($notification->trigger_at) ? $notification->trigger_at->format('Y-m-d\TH:i') : '') }}">
    </div>

    <div class="col-md-6">
        <label class="form-label">Media (Optional)</label>
        <input type="file" name="media" class="form-control">
        @if(!empty($notification->media))
        <img src="{{ asset('storage/' . $notification->media) }}" alt="Media" class="mt-2 rounded" width="100">
        @endif
    </div>

    @if(isset($notification))
        <div class="col-md-2">
            <label class="form-label d-block">Active</label>
            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $notification->is_active) ? 'checked' : '' }}>
        </div>
    @endif

    <div class="col-12 mt-3">
        <button type="submit" class="btn btn-success">Save Notification</button>
        <a href="{{ route('admin.manual-notifications.index') }}" class="btn btn-secondary">Cancel</a>
    </div>
</div>