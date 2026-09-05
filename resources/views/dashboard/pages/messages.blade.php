@extends("dashboard.layout.main")

@section("body")


<div class="card m-3">
    <div class="card-header">
        <strong>Messages</strong>
        <span class="small ms-1">Hoverable rows</span>
    </div>
    <div class="card-body">
                <div class="alert alert-danger">Number of unseen messages : <span class="unseen_ms">{{ $num_unseen_ms }}</span></div>

              <div class="example">

                <div class="tab-content rounded-bottom">
                  <div class="tab-pane p-3 active preview" role="tabpanel" id="preview-1005">
                    <table class="table table-hover ">
                      <thead>
                        <tr>
                          <th scope="col">#</th>
                          <th scope="col">USER NAME</th>
                          <th scope="col">EMAIL</th>
                          <th scope="col">PHONE</th>
                          <th scope="col">VIEW</th>
                          <th scope="col">MESSAGE</th>
                          <th scope="col">DELETE</th>
                        </tr>
                      </thead>
                      <tbody>
                        @foreach ($user_messages as $key => $user_info)

                            <tr>
                            <th scope="row">{{ ++$key }}</th>
                            <td>{{ $user_info->user->user_name }}</td>
                            <td>{{ $user_info->user->user_email }}</td>
                            <td>{{ $user_info->user->user_phone }}</td>
                            <td style="font-weight: 500; font-style: italic" class="_view">{{ $user_info->view == "1" ? "SEEN" : "UNSEEN" }}</td>
                            <td>@include("dashboard.layout.message_modal")</td>
                            <td>
                                <form action="{{ route("delete.message" , $user_info->id) }}" method="post">
                                    @csrf
                                    @method("delete")

                                    <button class="btn btn-danger">Delete</button>
                                </form>
                            </td>

                            </tr>

                        @endforeach

                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
     </div>


@endsection
