{{-- The provider's region and its currency (user, 23 Dec): prices are shown in the currency of the provider's region
     (users/{uid}.regionId -> regions/{id}.currencyId -> currencies/{id}), as storeCurrencyRef() does in the store panel;
     the platform's active currency is only the fallback (no region, or a region without a currency).
     Needs $rcUid (the provider's users/{uid}), jQuery and Firebase already loaded. --}}
<script type="text/javascript">
    var spdRegionInfoPromise = null;

    /* {regionId, region, currency}, read once per page. Never rejects. */
    function spideliProviderRegionInfo() {
        if (!spdRegionInfoPromise) {
            spdRegionInfoPromise = (async function () {
                var db = firebase.firestore(), info = {regionId: '', region: null, currency: null};
                try {
                    var user = await db.collection('users').doc(@json((string)($rcUid ?? ''))).get();
                    info.regionId = user.exists ? (user.data().regionId || '') : '';
                    if (info.regionId) {
                        var region = await db.collection('regions').doc(info.regionId).get();
                        info.region = region.exists ? region.data() : null;
                    }
                    if (info.region && info.region.currencyId) {
                        var own = await db.collection('currencies').doc(info.region.currencyId).get();
                        info.currency = own.exists ? own.data() : null;
                    }
                } catch (e) {
                    console.error('provider region', e);
                }
                if (!info.currency) {
                    try {
                        var active = await db.collection('currencies').where('isActive', '==', true).get();
                        info.currency = active.docs.length ? active.docs[0].data() : null;
                    } catch (e) {
                        console.error('active currency', e);
                    }
                }
                return info;
            })();
        }
        return spdRegionInfoPromise;
    }

    /* Spideli's own plans (Change Subscription) by region (user, 23 Dec), the website's rule: `regionIds` (set in the admin)
     * empty or absent = sold everywhere; else only there. A provider without a region sees every plan. */
    function spideliPlanSoldInRegion(plan, regionId) {
        var ids = plan && Array.isArray(plan.regionIds) ? plan.regionIds.filter(Boolean) : [];
        return ids.length === 0 || !regionId || ids.indexOf(regionId) !== -1;
    }

    var spdReadyWaits = false;

    /* The page's $(document).ready() handlers added from here on wait until the currency is known (5 s at most): otherwise
     * a list could be drawn before it and show amounts without a symbol. (jQuery 3.2.0, used here, has no holdReady().) */
    function spideliReadyAfterCurrency() {
        if (spdReadyWaits || !window.jQuery) {
            return;
        }
        spdReadyWaits = true;
        var ready = jQuery.fn.ready;
        jQuery.fn.ready = function (handler) {
            return ready.call(this, function () {
                spideliCurrencyReady().then(function () { handler.call(document, jQuery); });
            });
        };
    }

    /* Resolves once the page has its currency (the page's own refCurrency handler has run), after 5 s at most. For the code
     * that reads its data outside $(document).ready() (the receipt, the plan pages): await it before writing an amount. */
    function spideliCurrencyReady() {
        return Promise.race([spideliProviderRegionInfo(), new Promise(function (resolve) { setTimeout(resolve, 5000); })])
            .then(function () { return new Promise(function (resolve) { setTimeout(resolve, 0); }); });
    }

    /* Shaped like the Firestore query the pages used, so each one only swaps its refCurrency line. */
    function spideliRegionCurrencyRef() {
        spideliReadyAfterCurrency();
        return {
            where: function () { return this; },
            limit: function () { return this; },
            orderBy: function () { return this; },
            get: async function () {
                var currency = (await spideliProviderRegionInfo()).currency;
                return currency
                    ? {docs: [{id: currency.id || '', data: function () { return currency; }}], empty: false, size: 1}
                    : {docs: [], empty: true, size: 0};
            }
        };
    }
</script>
