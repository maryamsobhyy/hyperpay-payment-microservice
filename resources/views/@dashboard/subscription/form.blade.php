<div class="grid grid-cols-12 gap-4">
{{--{{dd($organizations)}}--}}
    <div class="mb-3  col-span-12 sm:col-span-6 xl:col-span-4">
        <label for="organization_uuid" class="form-label">{{ trans('subscription.organization') }}</label>
        <span class="asterisk" style="color: red;"> * </span>
        <select name="organization_uuid"  data-placeholder="Organization"  class="tom-select w-full tomselected tomselected1 form-control @error('organization_uuid') border-danger @enderror"
               required id="organization_uuid">
            <option value="">Choose</option>
            @foreach($organizations as $index)
                <option value="{{ $index->uuid }}">{{ $index->name}}</option>
            @endforeach
        </select>

        @error('organization_uuid')
        <div class="text-danger mt-2">
            {{ $message }}
        </div>
        @enderror
    </div>

    <div class="mb-3  col-span-12 sm:col-span-6 xl:col-span-4">
        <label for="package_uuid" class="form-label">{{ trans('subscription.package') }}</label>
        <span class="asterisk" style="color: red;"> * </span>
        <select name="package_uuid" placeholder="Organization" class="tom-select w-full tomselected tomselected1 form-control @error('package_uuid') border-danger @enderror" required id="package_uuid">
            <option value="">Choose</option>
            @foreach($packages as $index)
                <option value="{{ $index->uuid }}">{{ getTrans($index->name, lang()) }}</option>
            @endforeach
        </select>

        @error('package_uuid')
        <div class="text-danger mt-2">
            {{ $message }}
        </div>
        @enderror
    </div>
    <div class="mb-3  col-span-12 sm:col-span-6 xl:col-span-4">
        <label for="payment_method_uuid" class="form-label">{{ trans('subscription.paymentMethod') }}</label>
        <span class="asterisk" style="color: red;"> * </span>
        <select name="payment_method_uuid"
                class="tom-select w-full form-control @error('payment_method_uuid') border-danger @enderror" required
                id="payment_method_uuid">
            <option value="">Choose</option>
            @foreach($payment_methods as $payment_method)
                <option value="{{ $payment_method->uuid }}">{{ getTrans($payment_method->name, lang()) }}</option>
            @endforeach
        </select>

        @error('payment_method_uuid')
        <div class="text-danger mt-2">
            {{ $message }}
        </div>
        @enderror
    </div>

    <div class=" col-span-12 sm:col-span-6 xl:col-span-4">
        <label for="" class="form-label">{{ trans('subscription.subscription_status') }}</label>

        <div class="mt-2">
            <div class="form-check form-switch">
                <input id="is_active" name="is_active" checked class="form-check-input" value="1" type="checkbox">
                <label class="form-check-label" for="is_active">Active</label>
            </div>
        </div>

        @error('is_active')
        <div class="text-danger mt-2">
            {{ $message }}
        </div>
        @enderror
    </div>
</div>
<div class="mt-4">
    <button type="submit" class="btn btn-primary"><i data-lucide="save" class="w-4 h-4 mr-2"></i> {{ trans('general.save') }}</button>
</div>
