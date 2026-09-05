

    <div class="modal fade"   id="exampleModalLive{{ $key }}" tabindex="-1" aria-labelledby="exampleModalLiveLabel" aria-hidden="true">
        <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLiveLabel">Message from (<span class="text-primary">{{ $user_info->user->user_name }}</span>)</h5>
            <button class="btn-close" type="button" data-coreui-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
            <p>{{ $user_info->message }}</p>
            </div>
            <div class="modal-footer">
            <button class="btn btn-secondary" type="button" data-coreui-dismiss="modal">Close</button>

            </div>
        </div>
        </div>
    </div>
    <button class="btn btn-primary ms_view" message_id = "{{ $user_info->id }}" type="button" data-coreui-toggle="modal" data-coreui-target="#exampleModalLive{{ $key }}">View Message</button>


