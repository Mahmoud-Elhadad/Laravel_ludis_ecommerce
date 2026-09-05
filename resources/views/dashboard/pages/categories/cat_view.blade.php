@extends("dashboard.layout.main")

@section("body")


    <div class="tab-content rounded-bottom">


        <div class="tab-pane p-3 active preview" role="tabpanel" id="preview-1007">
                     <a href="{{ route("cat.create") }}" class="btn btn-primary d-block" style="width: max-content; margin: 10px" >Add category</a>
                    <table class="table table-striped table-hover text-center mt-2">
                      <thead>
                        <tr>
                          <th scope="col">#</th>
                          <th scope="col">Category Name</th>
                          <th scope="col">Delete</th>
                        </tr>
                      </thead>
                      <tbody>

                        @foreach ($cats as $key => $cat)

                            <tr>
                            <th scope="row">{{ ++$key }}</th>
                            <td>{{ $cat->cat_name }}</td>
                            <td>
                                <form action="{{ route("cat.destroy" , $cat->id) }}" method="post">
                                    @csrf
                                    @method("delete")

                                    <button class="btn btn-danger text-light" type="submit">Delete</button>
                                </form>
                            </td>
                            </tr>

                        @endforeach

                      </tbody>
                    </table>
                  </div>
         </div>


@endsection
