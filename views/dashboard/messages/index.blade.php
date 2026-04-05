@extends('layouts.admin.app')

@section('title',translate('Messages'))

@push('css_or_js')
<style>
    .messages-ui {
        --msg-border: #e9edf5;
        --msg-soft: #f7f9fc;
        --msg-muted: #7a8699;
        --msg-active: #eaf3ff;
    }

    .messages-ui .messages-layout {
        min-height: calc(100vh - 220px);
    }

    .messages-ui .messages-panel {
        border: 1px solid var(--msg-border);
        border-radius: 14px;
        overflow: hidden;
    }

    .messages-ui .messages-panel .card-header {
        background: #fff;
    }

    .messages-ui .messages-search {
        border: 1px solid var(--msg-border);
        border-radius: 10px;
        overflow: hidden;
        background: #fff;
    }

    .messages-ui #conversation-list {
        max-height: calc(100vh - 330px);
        overflow: auto;
        background: #fff;
    }

    .messages-ui .message-contact-item {
        transition: background-color .2s ease;
    }

    .messages-ui .message-contact-item:hover {
        background: #fafcff;
    }

    .messages-ui .customer-list.conv-active {
        background: var(--msg-active);
        border-left: 3px solid #1366d6;
    }

    .messages-ui .message-preview {
        color: #4f5d73;
        font-size: 12px;
        line-height: 1.45;
    }

    .messages-ui .chat-thread-card .card-header {
        background: #fff;
    }

    .messages-ui .message-thread-wrap {
        max-height: calc(100vh - 450px);
        min-height: 360px;
        overflow: auto;
        padding-right: 4px;
    }

    .messages-ui .message-row .conv-reply-1,
    .messages-ui .message-row .conv-reply-2 {
        border-radius: 12px;
        box-shadow: 0 1px 2px rgba(9, 30, 66, .06);
        position: relative;
        padding-right: 36px;
    }

    .messages-ui .message-delete-btn {
        position: absolute;
        top: 6px;
        right: 6px;
        border: 0;
        width: 24px;
        height: 24px;
        line-height: 1;
        padding: 0;
        border-radius: 50%;
        opacity: .7;
        display: none;
    }

    .messages-ui .message-row:hover .message-delete-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .messages-ui .message-composer {
        background: var(--msg-soft);
        border: 1px solid var(--msg-border);
        border-radius: 12px;
        padding: 10px;
    }

    .messages-ui .message-composer textarea {
        border-radius: 10px;
        border: 1px solid #dce3ee;
        background: #fff;
    }

    .messages-ui .chat-empty-state {
        min-height: calc(100vh - 330px);
        border: 1px dashed var(--msg-border);
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        background: linear-gradient(180deg, #fff 0%, #f9fbff 100%);
    }

    .messages-ui .chat-empty-state .icon {
        width: 56px;
        height: 56px;
        border-radius: 50%;
        margin: 0 auto 12px;
        background: var(--msg-active);
        color: #1366d6;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
    }

    .messages-ui .chat-empty-state p {
        margin: 0;
        color: var(--msg-muted);
    }

    @media (max-width: 991px) {
        .messages-ui .messages-layout {
            min-height: auto;
        }

        .messages-ui #conversation-list,
        .messages-ui .chat-empty-state,
        .messages-ui .message-thread-wrap {
            min-height: 360px;
            max-height: 360px;
        }
    }
</style>
@endpush

@section('content')

    <div class="content container-fluid messages-ui">
        <!-- Page Header -->
        <div class="page-header d-flex align-items-center justify-content-between gap-2 mb-3">
            <div class="d-flex align-items-center gap-2">
            <img width="20" height="20" src="{{asset('public/assets/admin/img/icons/conversation-icon.png')}}" alt="">
            <h1 class="page-header-title mb-0">
                {{ translate('messages.conversation_list') }}
            </h1>
            </div>
        </div>
        <!-- End Page Header -->

        <div class="row g-3 messages-layout">
            <div class="col-lg-4 col-md-6">
                <div class="card h-100 messages-panel">
                    <div class="card-header border-bottom">
                        <div class="input-group input---group messages-search">
                            <div class="input-group-prepend border-inline-end-0">
                                <span class="input-group-text border-inline-end-0" id="basic-addon1"><i class="tio-search"></i></span>
                            </div>
                            <input type="text" class="form-control border-inline-start-0 pl-1" id="serach" placeholder="{{ translate('messages.search') }}" aria-label="Username"
                                aria-describedby="basic-addon1" autocomplete="off">
                        </div>
                    </div>
                    <div class="card-body p-0 initial-19" id="conversation-list">
                        @include('dashboard.messages.data')
                    </div>
                </div>
            </div>
            <div class="col-lg-8 col-md-6" id="admin-view-conversation">
                @if(!empty($conversationViewHtml))
                    {!! $conversationViewHtml !!}
                @else
                    <div class="chat-empty-state">
                        <div>
                            <div class="icon">
                                <i class="tio-chat"></i>
                            </div>
                            <h4 class="mb-2">{{ translate('messages.view_conversation') }}</h4>
                            <p>اختر محادثة من القائمة لعرض الرسائل والرد بشكل مباشر.</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>
        <!-- End Row -->
    </div>

@endsection

@push('script_2')
<script src="{{ asset('public/assets/admin/js/spartan-multi-image-picker.js') }}"></script>

    <script>
        "use strict";
        let selectedConversationId = null;
        let selectedUserId = null;
        let listPollTimeout = null;
        let conversationPollTimeout = null;
        let listRequestInFlight = false;
        let conversationRequestInFlight = false;
        let lastListSignature = '';
        let lastConversationSignature = '';
        const LIST_POLL_INTERVAL_ACTIVE = 1500;
        const CONVERSATION_POLL_INTERVAL_ACTIVE = 1200;
        const POLL_INTERVAL_HIDDEN_MULTIPLIER = 3;

        function getSelectedFromUrl() {
            const params = new URLSearchParams(window.location.search);
            selectedConversationId = params.get('conversation');
            selectedUserId = params.get('user');
        }

        function buildConversationViewUrl(conversationId, userId) {
            return "{{ route('admin.message.view', ['conversation_id' => '__CONV__', 'user_id' => '__USER__']) }}"
                .replace('__CONV__', conversationId)
                .replace('__USER__', userId);
        }

        function isComposingMessage() {
            const $form = $('#reply-form');
            if (!$form.length) {
                return false;
            }

            const textareaVal = ($form.find('#conv-textarea').val() || '').trim();
            const editorVal = ($form.find('.emojionearea-editor').first().text() || '').trim();
            const hasFocusedComposer = $form.find('textarea:focus, input:focus, .emojionearea-editor:focus').length > 0;
            return !!(textareaVal || editorVal || hasFocusedComposer);
        }

        function getPollInterval(baseInterval) {
            return document.hidden ? (baseInterval * POLL_INTERVAL_HIDDEN_MULTIPLIER) : baseInterval;
        }

        function scheduleListPoll(runSoon = false) {
            if (listPollTimeout) {
                clearTimeout(listPollTimeout);
            }
            listPollTimeout = setTimeout(function() {
                refreshConversationListAuto(true);
            }, runSoon ? 200 : getPollInterval(LIST_POLL_INTERVAL_ACTIVE));
        }

        function scheduleConversationPoll(runSoon = false) {
            if (conversationPollTimeout) {
                clearTimeout(conversationPollTimeout);
            }
            conversationPollTimeout = setTimeout(function() {
                refreshOpenConversationAuto(true);
            }, runSoon ? 200 : getPollInterval(CONVERSATION_POLL_INTERVAL_ACTIVE));
        }

        function refreshConversationListAuto(scheduleNext = false) {
            if (listRequestInFlight) {
                if (scheduleNext) {
                    scheduleListPoll();
                }
                return;
            }

            const query = $('#serach').val() || '';
            listRequestInFlight = true;
            $.ajax({
                url: "{{ route('admin.message.list') }}" + '?page=1&key=' + encodeURIComponent(query),
                type: "get",
                success: function(data) {
                    if (!data.html) {
                        return;
                    }

                    const incomingSignature = data.signature || '';
                    if (incomingSignature && incomingSignature === lastListSignature) {
                        return;
                    }

                    const $list = $('#conversation-list');
                    const scrollTop = $list.scrollTop();
                    $list.html(data.html);
                    if (scrollTop > 0) {
                        $list.scrollTop(scrollTop);
                    }

                    lastListSignature = incomingSignature || (Date.now() + '-' + Math.random());

                    if (selectedUserId) {
                        $('#customer-' + selectedUserId).addClass('conv-active');
                    }
                },
                complete: function() {
                    listRequestInFlight = false;
                    if (scheduleNext) {
                        scheduleListPoll();
                    }
                }
            });
        }

        function refreshOpenConversationAuto(scheduleNext = false) {
            if (!selectedConversationId || !selectedUserId) {
                return;
            }

            if (isComposingMessage()) {
                if (scheduleNext) {
                    scheduleConversationPoll();
                }
                return;
            }

            if (conversationRequestInFlight) {
                if (scheduleNext) {
                    scheduleConversationPoll();
                }
                return;
            }

            conversationRequestInFlight = true;
            $.get({
                url: buildConversationViewUrl(selectedConversationId, selectedUserId),
                success: function(data) {
                    if (data && data.view && data.signature !== lastConversationSignature) {
                        $('#admin-view-conversation').html(data.view);
                        lastConversationSignature = data.signature || '';
                        refreshConversationListAuto();
                    }
                },
                complete: function() {
                    conversationRequestInFlight = false;
                    if (scheduleNext) {
                        scheduleConversationPoll();
                    }
                }
            });
        }

        $(document).on('click', '.view-admin-conv', function (){
            let url = $(this).data('url');
            let id_to_active = $(this).data('active-id');
            let conv_id = $(this).data('conv-id');
            let sender_id = $(this).data('sender-id');
            if (!url || !id_to_active || !conv_id || !sender_id) {
                return;
            }
            viewAdminConvs(url, id_to_active, conv_id, sender_id);
        });

        function viewAdminConvs(url, id_to_active, conv_id, sender_id) {
            $('.customer-list').removeClass('conv-active');
            $('#' + id_to_active).addClass('conv-active');
            selectedConversationId = conv_id;
            selectedUserId = sender_id;
            lastConversationSignature = '';
            let new_url= "{{ route('admin.message.list') }}" + '?conversation=' + conv_id+ '&user=' + sender_id;
            $.get({
                url: url,
                success: function(data) {
                    window.history.pushState('', 'New Page Title', new_url);
                    $('#admin-view-conversation').html(data.view);
                    lastConversationSignature = data.signature || '';
                    refreshConversationListAuto();
                    scheduleConversationPoll(true);
                },
                error: function(xhr) {
                    if (xhr.responseJSON && xhr.responseJSON.view) {
                        $('#admin-view-conversation').html(xhr.responseJSON.view);
                        return;
                    }
                    $('#admin-view-conversation').html('<div class="text-center p-4">' + @json(translate('messages.something_went_wrong')) + '</div>');
                }
            });

        }
        let page = 1;
        $('#conversation-list').scroll(function() {
            if ($('#conversation-list').scrollTop() + $('#conversation-list').innerHeight() >= $('#conversation-list')[0].scrollHeight) {
                page++;
                loadMoreData(page);
            }
        });

        function loadMoreData(page) {
            $.ajax({
                    url: "{{ route('admin.message.list') }}" + '?page=' + page,
                    type: "get",
                    beforeSend: function() {

                    }
                })
                .done(function(data) {
                    if (!data.html || data.html.trim() === '') {
                        return;
                    }
                    $("#conversation-list").append(data.html);
                    lastListSignature = '';
                })
                .fail(function(jqXHR, ajaxOptions, thrownError) {
                    alert('server not responding...');
                });
        }

        function fetch_data(page, query) {
            $.ajax({
                url: "{{ route('admin.message.list') }}" + '?page=' + page + "&key=" + query,
                success: function(data) {
                    $('#conversation-list').empty();
                    $("#conversation-list").append(data.html);
                    lastListSignature = data.signature || '';
                }
            })
        }

        $(document).on('keyup', '#serach', function() {
            page = 1;
            let query = $('#serach').val();
            fetch_data(page, query);
        });

        // Keep reply submit handler here so it always works, even after AJAX view replacement.
        $(document).off('submit', '#reply-form').on('submit', '#reply-form', function(e) {
            e.preventDefault();

            const $form = $(this);
            const sendUrl = $form.data('send-url') || $form.attr('action');
            if (!sendUrl) {
                toastr.error('Send URL is missing', {
                    CloseButton: true,
                    ProgressBar: true
                });
                return;
            }

            const $submitButtons = $form.find('button[type=submit], input[type=submit]');
            $submitButtons.prop('disabled', true);

            const editorText = $form.find('.emojionearea-editor').first().text().trim();
            const $textarea = $form.find('#conv-textarea');
            if (editorText && $textarea.length && !$textarea.val().trim()) {
                $textarea.val(editorText);
            }

            const formData = new FormData(this);

            $.ajax({
                type: 'POST',
                url: sendUrl,
                data: formData,
                cache: false,
                contentType: false,
                processData: false,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(data) {
                    if (data.errors && data.errors.length > 0) {
                        var errorMessage = (data.errors[0] && data.errors[0].message) ? data.errors[0].message : 'Write something to send message!';
                        toastr.error(errorMessage, {
                            CloseButton: true,
                            ProgressBar: true
                        });
                        return;
                    }

                    if (!data.view) {
                        toastr.error('Unexpected response from server', {
                            CloseButton: true,
                            ProgressBar: true
                        });
                        return;
                    }

                    toastr.success('Message sent', {
                        CloseButton: true,
                        ProgressBar: true
                    });
                    $('#admin-view-conversation').html(data.view);
                    lastConversationSignature = data.signature || '';
                    refreshConversationListAuto();
                    scheduleConversationPoll(true);
                },
                error: function(xhr) {
                    var message = 'Failed to send message';
                    if (xhr && xhr.responseJSON) {
                        if (xhr.responseJSON.errors && xhr.responseJSON.errors[0] && xhr.responseJSON.errors[0].message) {
                            message = xhr.responseJSON.errors[0].message;
                        } else if (xhr.responseJSON.message) {
                            message = xhr.responseJSON.message;
                        }
                    }

                    toastr.error(message, {
                        CloseButton: true,
                        ProgressBar: true
                    });
                },
                complete: function() {
                    $submitButtons.prop('disabled', false);
                }
            });
        });

        // Extra safety: ensure send button always triggers form submit.
        $(document).off('click', '.con-reply-btn').on('click', '.con-reply-btn', function(e) {
            const $form = $(this).closest('form');
            if ($form.length) {
                e.preventDefault();
                $form.trigger('submit');
            }
        });

        $(document).off('click', '.message-delete-btn').on('click', '.message-delete-btn', function(e) {
            e.preventDefault();
            const deleteUrl = $(this).data('url');
            if (!deleteUrl) {
                return;
            }

            Swal.fire({
                title: @json(translate('messages.are_you_sure')),
                text: @json(translate('messages.Want_to_delete_this_item')),
                type: 'warning',
                showCancelButton: true,
                cancelButtonColor: 'default',
                confirmButtonColor: '#FC6A57',
                cancelButtonText: @json(translate('messages.no')),
                confirmButtonText: @json(translate('messages.yes')),
                reverseButtons: true
            }).then((result) => {
                if (!result.value) {
                    return;
                }

                $.ajax({
                    type: 'POST',
                    url: deleteUrl,
                    data: {
                        _token: $('meta[name="csrf-token"]').attr('content'),
                        user_id: selectedUserId
                    },
                    success: function(data) {
                        toastr.success((data && data.message) ? data.message : 'Message deleted successfully', {
                            CloseButton: true,
                            ProgressBar: true
                        });
                        lastConversationSignature = '';
                        lastListSignature = '';
                        refreshOpenConversationAuto();
                        refreshConversationListAuto();
                        scheduleConversationPoll(true);
                        scheduleListPoll(true);
                    },
                    error: function(xhr) {
                        let message = @json(translate('messages.something_went_wrong'));
                        if (xhr && xhr.responseJSON && xhr.responseJSON.errors && xhr.responseJSON.errors[0] && xhr.responseJSON.errors[0].message) {
                            message = xhr.responseJSON.errors[0].message;
                        }
                        toastr.error(message, {
                            CloseButton: true,
                            ProgressBar: true
                        });
                    }
                });
            });
        });

        $(document).ready(function() {
            getSelectedFromUrl();

            if (selectedUserId) {
                $('#customer-' + selectedUserId).addClass('conv-active');
            }

            scheduleListPoll(true);
            scheduleConversationPoll(true);
        });

        $(document).on('visibilitychange', function() {
            if (!document.hidden) {
                scheduleListPoll(true);
                scheduleConversationPoll(true);
            }
        });
    </script>
@endpush
