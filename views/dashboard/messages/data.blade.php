@forelse($conversations as $conv)
    @php($user =
        $conv->sender_type == 'customer' ? $conv->sender :
        ($conv->receiver_type == 'customer' ? $conv->receiver :
        ($conv->sender_type == 'admin' ? $conv->receiver : $conv->sender))
    )
    @if ($user)
    @php($unchecked=($conv->last_message?->sender_id == $user->id) ? $conv->unread_message_count : 0)
        <a
            class="chat-user-info d-flex border-bottom p-3 align-items-center customer-list view-admin-conv {{$unchecked ? 'new-msg ' : ''}} {{$unchecked ? 'conv-active' : ''}} message-contact-item"
            href="{{ route('admin.message.list', ['conversation' => $conv->id, 'user' => $user->id]) }}"
            onclick="viewAdminConvs('{{route('admin.message.view',['conversation_id'=>$conv->id,'user_id'=>$user->id])}}','customer-{{$user->id}}','{{ $conv->id }}','{{ $user->id }}'); return false;"
            data-url="{{ route('admin.message.view',['conversation_id'=>$conv->id,'user_id'=>$user->id]) }}"
            data-active-id="customer-{{$user->id}}"
            data-conv-id="{{ $conv->id }}"
            data-sender-id="{{ $user->id }}"
            id="customer-{{$user->id}}">
            <div class="chat-user-info-img d-none d-md-block">
                <img class="avatar-img onerror-image"
                src="{{ $user['image_full_url'] }}"
                        data-onerror-image="{{asset('public/assets/admin')}}/img/160x160/img1.jpg"
                        alt="Image Description">
            </div>
            <div class="chat-user-info-content">
                <h5 class="mb-1 d-flex justify-content-between align-items-center gap-1">
                    <span class="mr-2 text-truncate">{{$user['f_name'].' '.$user['l_name']}}</span>
                    <small class="text-muted">{{date(config('timeformat'),strtotime($conv->last_message?->created_at))}}</small>
                </h5>
                <div class="d-flex align-items-center justify-content-between gap-2">
                    <div class="message-preview text-truncate">{{ Str::limit($conv->last_message?->message ?? translate('messages.attachment'), 44, '...') }}</div>
                    @if($unchecked)
                        <span class="badge badge-info">{{$unchecked}}</span>
                    @endif
                </div>
                <small class="text-muted d-block mt-1">{{ $user['phone'] }}</small>
            </div>
        </a>
    @else
        <div
            class="chat-user-info d-flex border-bottom p-3 align-items-center customer-list message-contact-item">
            <div class="chat-user-info-img d-none d-md-block">
                <img class="avatar-img"
                        src='{{asset('public/assets/admin')}}/img/160x160/img1.jpg'
                        alt="Image Description">
            </div>
            <div class="chat-user-info-content">
                <h5 class="mb-0 d-flex justify-content-between">
                    <span class=" mr-3">{{translate('messages.user_not_found')}}</span>
                </h5>
            </div>
        </div>
    @endif
@empty
    <div class="p-4 text-center text-muted">
        <i class="tio-chat-outlined d-block mb-2" style="font-size: 24px;"></i>
        {{ translate('messages.no_data_found') }}
    </div>
@endforelse

<script src="{{asset('public/assets/admin')}}/js/view-pages/common.js"></script>
