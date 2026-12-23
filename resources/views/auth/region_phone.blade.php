{{-- The region on the provider sign-up pages (user, 23 Dec): a full-width Select2, and choosing a region sets the phone's country
     code (regions/{id}.countryCode -> countriesdata.json). The code can still be changed: a number may be from another country.
     Needs $countries (countriesdata.json), jQuery, Select2, #region_id and #country_selector. --}}
@php
    $isoPhoneCodes = [];
    foreach ((array)$countries as $c) {
        if (!empty($c->code) && !empty($c->phoneCode)) { $isoPhoneCodes[strtoupper($c->code)] = (string)$c->phoneCode; }
    }
@endphp
<style>
    /* style.css makes every .select2-container absolute, its width auto and its text 107px wide (for the phone's country
       picker, laid over the phone field). Undone here for the region only. */
    .region-field .select2.select2-container { position: relative; left: auto; top: auto; width: 100% !important; display: block; }
    .region-field .select2.select2-container .select2-selection--single { height: 38px; border: 1px solid #ced4da; border-radius: 4px; background-color: #f5f5f5; }
    .region-field .select2.select2-container.select2-container--open .select2-selection--single,
    .region-field .select2.select2-container.select2-container--focus .select2-selection--single { border-color: #80bdff; outline: none; }
    .region-field .select2-container--default .select2-selection--single .select2-selection__rendered { max-width: 100%; line-height: 36px; padding-left: 12px; padding-right: 30px; color: #495057; text-align: left; }
    .region-field .select2-container--default .select2-selection--single .select2-selection__placeholder { color: #868e96; }
    .region-field .select2-container--default .select2-selection--single .select2-selection__arrow { height: 36px; right: 6px; }
    .region-field .select2-container--open .select2-dropdown { min-width: 0; top: 0; border: 1px solid #ced4da; box-shadow: 0 6px 16px rgba(0, 0, 0, .12); }
    .region-field .select2-search--dropdown .select2-search__field { border: 1px solid #ced4da; border-radius: 4px; padding: 6px 8px; }
    .region-field .select2-results__option { padding: 8px 12px; text-align: left; }
</style>
<script type="text/javascript">
    var spdIsoPhoneCodes = @json($isoPhoneCodes);
    var spdRegionCountries = {};   /* regionId -> ISO country code */

    /* Fills #region_id with the published regions (from loadRegions()) and links it to the phone's country code. */
    function spideliRegionField(regions) {
        (regions || []).forEach(function (r) { spdRegionCountries[r.id] = String(r.countryCode || '').toUpperCase(); });
        var $region = jQuery('#region_id');
        $region.select2({ placeholder: @json(trans('lang.select_region')), width: '100%', dropdownParent: $region.closest('.region-field') });
        $region.on('change', spideliPhoneCodeFromRegion);
        spideliPhoneCodeFromRegion();
    }

    /* The country code of the chosen region; true when it was set (a region without a country leaves the code as it is). */
    function spideliPhoneCodeFromRegion() {
        var code = spdIsoPhoneCodes[spdRegionCountries[jQuery('#region_id').val()] || ''];
        var known = code && jQuery('#country_selector option').filter(function () { return this.value === code; }).length > 0;
        if (known && jQuery('#country_selector').val() !== code) {
            jQuery('#country_selector').val(code).trigger('change');
        }
        return !!known;
    }
</script>
