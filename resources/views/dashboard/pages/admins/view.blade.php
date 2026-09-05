@extends("dashboard.layout.main")

</style>
@section("body")
    <a href="{{ route("admin.create") }}" class="btn btn-primary d-block" style="width: max-content; margin: 10px" >Add Admin</a>

      <div class="grid-margin stretch-card m-3">
                <div class="card">
                  <div class="card-body">
                    <h4 class="card-title" style="font-style: italic">All Admins</h4>
                    <p class="card-description"> Add class <code>.table-striped</code>
                    </p>
                    <table class="table table-striped text-center" style="font-style: italic">
                      <thead>
                        <tr class="table-active">
                          <th>#</th>
                          <th> User </th>
                          <th> Name </th>
                          <th> Email </th>
                          <th> Gender </th>
                          <th> Phone </th>
                          <th> Age </th>
                          <th> Edit </th>
                          <th> Delete </th>
                        </tr>
                      </thead>
                      <tbody>

                        @foreach ($admins as $key => $admin)

                            <tr>
                            <td class="align-middle" style="font-weight: bolder">{{ ++$key }}</td>
                            <td class="py-1" class="align-middle">
                                <img style="width: 80px; border-radius: 50% 50%" src="{{ asset("storage/images/admins/$admin->image") }}" alt="image" />
                            </td>
                            <td class="align-middle">{{$admin->name}}</td>
                            <td class="align-middle">{{$admin->email}}</td>
                            <td class="align-middle">{{$admin->gender}}</td>
                            <td class="align-middle">{{$admin->phone}}</td>
                            <td class="align-middle">{{$admin->age}}</td>
                            <td class="align-middle"><a href="{{ route("admin.edit" , $admin->id) }}" class="btn btn-primary">Edit</a></td>
                            <td class="align-middle">
                                 <button class="btn btn-danger text-light btn-sm" style="padding: 4px 12px; font-size: 0.85rem;" data-coreui-toggle="modal" data-coreui-target="#staticBackdrop{{ $admin->id }}">Delete</button>
                            </td>
                            </tr>

                            @include("dashboard.layout.modal_delete_admin")
                        @endforeach

                      </tbody>
                    </table>
                  </div>
                </div>
              </div>

@endsection
