@extends('layouts.app')
{{-- The provider's documents (user, 23 Dec). Asked for: documents where type = provider and enable. Sent:
     documents_verify/{provider}.documents[] {documentId, frontImage, backImage, status}, the shape the app writes and the admin's
     documents/holder_list reviews. A document can be sent, or sent again while it waits or was refused; an approved one is locked.
     users.isDocumentVerify is written by the admin's review only. --}}
@php
    $pdocStatusTexts = ['uploaded' => trans('lang.document_waiting_review'), 'approved' => trans('lang.approved'),
        'rejected' => trans('lang.rejected'), 'missing' => trans('lang.document_not_sent')];
@endphp
@section('content')
<style>
    .pdoc { border: 1px solid #e5e7eb; border-radius: 10px; padding: 18px; margin-bottom: 18px; background: #fff; }
    .pdoc-head { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 8px; margin-bottom: 14px; }
    .pdoc-head h4 { margin: 0; font-size: 17px; }
    .pdoc-sides { display: flex; flex-wrap: wrap; gap: 24px; }
    .pdoc-side { flex: 1 1 260px; max-width: 420px; }
    .pdoc-side label { display: block; font-weight: 600; margin-bottom: 6px; }
    .pdoc-img { display: flex; align-items: center; justify-content: center; height: 170px; border: 1px dashed #cbd5e1; border-radius: 8px; background: #f8fafc; color: #94a3b8; overflow: hidden; margin-bottom: 8px; }
    .pdoc-img img { max-width: 100%; max-height: 100%; object-fit: contain; }
    .pdoc input[type=file] { width: 100%; }
</style>
<div class="page-wrapper">
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h3 class="text-themecolor">{{ trans('lang.provider_documents') }}</h3>
        </div>
        <div class="col-md-7 align-self-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">{{ trans('lang.dashboard') }}</a></li>
                <li class="breadcrumb-item active">{{ trans('lang.provider_documents') }}</li>
            </ol>
        </div>
    </div>
    <div class="container-fluid">
        <div id="data-table_processing" class="dataTables_processing panel panel-default" style="display: none;">{{ trans('lang.processing') }}</div>
        <div class="card">
            <div class="card-body">
                <p class="text-muted">{{ trans('lang.provider_documents_help') }}</p>
                <div class="alert alert-danger" id="pdoc_error" style="display:none"></div>
                <div class="alert alert-success" id="pdoc_ok" style="display:none"></div>
                <p class="font-weight-bold" id="pdoc_summary"></p>
                <div id="pdoc_list"></div>
                <div id="pdoc_extras"></div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('scripts')
<script type="text/javascript">
    var database = firebase.firestore();
    var providerId = @json((string)$providerId);
    var verifyRef = database.collection('documents_verify').doc(providerId);
    var PDOC_TYPES = ['image/jpeg', 'image/png', 'image/webp'], PDOC_MAX = 8 * 1024 * 1024;
    var pdocText = @json($pdocStatusTexts);
    var pdocBadge = {uploaded: 'badge-primary', approved: 'badge-success', rejected: 'badge-danger', missing: 'badge-warning'};
    var pdocFiles = {};   // documentId -> {front: File, back: File}, chosen and not sent yet

    function pdocEsc(value) {
        return String(value == null ? '' : value).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;').replace(/'/g, '&#39;');
    }

    function pdocMessage(ok, text) {
        $('#pdoc_ok, #pdoc_error').hide();
        if (text) {
            $(ok ? '#pdoc_ok' : '#pdoc_error').text(text).show();
            window.scrollTo(0, 0);
        }
    }

    function pdocStatus(sent) {
        return sent && ['uploaded', 'approved', 'rejected'].indexOf(sent.status) !== -1 ? sent.status : 'missing';
    }

    function pdocStatusHtml(status) {
        return '<span class="badge ' + pdocBadge[status] + ' py-2 px-3">' + pdocEsc(pdocText[status]) + '</span>';
    }

    function pdocSide(doc, side, url, locked) {
        var name = side === 'front' ? @json(trans('lang.front_image')) : @json(trans('lang.back_image'));
        var id = 'pdoc_' + side + '_' + doc.id;
        return '<div class="pdoc-side" data-side="' + side + '"><label for="' + pdocEsc(id) + '">' + pdocEsc(name) + (locked ? '' : ' <span class="text-danger">*</span>') + '</label>' +
            '<div class="pdoc-img">' + (url ? '<a href="' + pdocEsc(url) + '" target="_blank" rel="noopener"><img alt="" src="' + pdocEsc(url) + '"></a>' : '<i class="mdi mdi-image" style="font-size:40px"></i>') + '</div>' +
            (locked ? '' : '<input type="file" id="' + pdocEsc(id) + '" accept="image/jpeg,image/png,image/webp">') + '</div>';
    }

    /* A type with neither side ticked in the admin still takes one photo. */
    function pdocSides(doc) {
        return doc.backSide === true ? (doc.frontSide === true ? ['front', 'back'] : ['back']) : ['front'];
    }

    function pdocCard(doc, sent) {
        var status = pdocStatus(sent), locked = status === 'approved';
        return '<div class="pdoc" data-id="' + pdocEsc(doc.id) + '"><div class="pdoc-head"><h4>' + pdocEsc(doc.title) + '</h4>' + pdocStatusHtml(status) + '</div>' +
            (status === 'rejected' ? '<p class="text-danger">' + pdocEsc(@json(trans('lang.document_send_again_help'))) + '</p>' : '') +
            '<div class="pdoc-sides">' + pdocSides(doc).map(function (side) { return pdocSide(doc, side, sent ? sent[side + 'Image'] : '', locked); }).join('') + '</div>' +
            (locked ? '' : '<button type="button" class="btn btn-primary mt-3 pdoc-send"><i class="fa fa-upload"></i> ' +
                pdocEsc(status === 'missing' ? @json(trans('lang.document_send')) : @json(trans('lang.document_send_again'))) + '</button>') + '</div>';
    }

    var pdocRequired = [];

    async function pdocSentList() {
        var snapshot = await verifyRef.get();
        var data = snapshot.exists ? snapshot.data() : null;
        return data && Array.isArray(data.documents) ? data.documents.filter(Boolean) : [];
    }

    async function pdocLoad() {
        jQuery('#data-table_processing').show();
        try {
            var types = await database.collection('documents').where('type', '==', 'provider').where('enable', '==', true).get();
            pdocRequired = types.docs.map(function (d) { return Object.assign({}, d.data(), {id: String(d.data().id || d.id)}); });
            pdocRequired.sort(function (a, b) { return String(a.title || '').localeCompare(String(b.title || '')); });
            var sent = await pdocSentList(), approved = 0;
            var html = pdocRequired.map(function (doc) {
                var own = sent.filter(function (s) { return s.documentId === doc.id; })[0] || null;
                approved += pdocStatus(own) === 'approved' ? 1 : 0;
                return pdocCard(doc, own);
            }).join('');
            $('#pdoc_list').html(html || '<p class="text-muted">' + pdocEsc(@json(trans('lang.document_none_asked'))) + '</p>');
            $('#pdoc_summary').text(pdocRequired.length ? @json(trans('lang.document_approved_count')).replace(':done', approved).replace(':all', pdocRequired.length) : '');
            /* The app sends some documents under names of its own (commercialRegister...): shown, not changed here. */
            var ids = pdocRequired.map(function (d) { return d.id; });
            var extras = sent.filter(function (s) { return s.documentId && ids.indexOf(s.documentId) === -1; });
            $('#pdoc_extras').html(extras.length ? '<h5 class="mt-4">' + pdocEsc(@json(trans('lang.document_from_app'))) + '</h5>' + extras.map(function (s) {
                var name = String(s.documentId).replace(/[_-]+/g, ' ').replace(/([a-z0-9])([A-Z])/g, '$1 $2').toLowerCase();
                return '<div class="d-flex align-items-center mb-2" style="gap:10px"><span>' + pdocEsc(name.charAt(0).toUpperCase() + name.slice(1)) + '</span>' + pdocStatusHtml(pdocStatus(s)) + '</div>';
            }).join('') : '');
        } catch (e) {
            console.error('provider documents', e);
            pdocMessage(false, @json(trans('lang.document_read_failed')));
        }
        jQuery('#data-table_processing').hide();
    }

    async function pdocUpload(file, docId, side) {
        var ext = {'image/png': 'png', 'image/webp': 'webp'}[file.type] || 'jpg';
        var name = 'provider_' + docId.replace(/[^A-Za-z0-9_-]/g, '') + '_' + side + '_' + Date.now() + '_' + Math.random().toString(36).slice(2, 8) + '.' + ext;
        var task = await firebase.storage().ref('images').child(name).put(file, {contentType: file.type});
        return await task.ref.getDownloadURL();
    }

    $(document).on('change', '.pdoc input[type=file]', function () {
        var file = this.files[0], $side = $(this).closest('.pdoc-side'), id = $(this).closest('.pdoc').attr('data-id'), side = $side.attr('data-side');
        pdocFiles[id] = pdocFiles[id] || {};
        delete pdocFiles[id][side];
        if (!file) {
            return;
        }
        if (PDOC_TYPES.indexOf(file.type) === -1 || file.size > PDOC_MAX) {
            this.value = '';
            pdocMessage(false, @json(trans('lang.document_file_error')));
            return;
        }
        pdocMessage(true, '');
        pdocFiles[id][side] = file;
        $side.find('.pdoc-img').empty().append($('<img alt="">').attr('src', URL.createObjectURL(file)));
    });

    $(document).on('click', '.pdoc-send', async function () {
        var $button = $(this), id = $button.closest('.pdoc').attr('data-id');
        var doc = pdocRequired.filter(function (d) { return d.id === id; })[0], chosen = pdocFiles[id] || {};
        if (!doc) {
            return;
        }
        $button.prop('disabled', true);
        try {
            var old = (await pdocSentList()).filter(function (s) { return s.documentId === id; })[0] || {};
            var sides = pdocSides(doc);
            if (sides.some(function (s) { return !chosen[s] && !old[s + 'Image']; })) {
                $button.prop('disabled', false);
                pdocMessage(false, @json(trans('lang.document_photos_needed')));
                return;
            }
            if (!sides.some(function (s) { return chosen[s]; })) {
                $button.prop('disabled', false);
                pdocMessage(false, @json(trans('lang.document_choose_new')));
                return;
            }
            jQuery('#data-table_processing').show();
            var entry = {documentId: id, frontImage: old.frontImage || '', backImage: old.backImage || '', status: 'uploaded'};
            for (var i = 0; i < sides.length; i++) {
                if (chosen[sides[i]]) {
                    entry[sides[i] + 'Image'] = await pdocUpload(chosen[sides[i]], id, sides[i]);
                }
            }
            /* Read again just before writing: the admin may have reviewed another document meanwhile. */
            var locked = await database.runTransaction(async function (tx) {
                var snapshot = await tx.get(verifyRef), data = snapshot.exists ? snapshot.data() : {};
                var list = Array.isArray(data.documents) ? data.documents.slice() : [];
                var at = list.findIndex(function (s) { return s && s.documentId === id; });
                if (at !== -1 && list[at].status === 'approved') {
                    return true;
                }
                if (at === -1) { list.push(entry); } else { list[at] = Object.assign({}, list[at], entry); }
                tx.set(verifyRef, {id: providerId, type: 'provider', documents: list}, {merge: true});
                return false;
            });
            delete pdocFiles[id];
            await pdocLoad();
            pdocMessage(!locked, locked ? @json(trans('lang.document_already_approved')) : @json(trans('lang.document_sent')));
        } catch (e) {
            console.error('provider document not sent', e);
            jQuery('#data-table_processing').hide();
            $button.prop('disabled', false);
            pdocMessage(false, @json(trans('lang.document_send_failed')));
        }
    });

    $(document).ready(function () { pdocLoad(); });
</script>
@endsection
