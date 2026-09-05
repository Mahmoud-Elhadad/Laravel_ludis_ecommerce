       <!-- Button trigger modal -->


<!-- Modal -->
<div class="modal fade" id="staticBackdrop{{ $product->id }}" data-coreui-backdrop="static" data-coreui-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="staticBackdropLabel">Delete product</h5>
        <button type="button" class="btn-close" data-coreui-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        Are you sure to delete <span class="text-danger">({{ $product->product_name }})</span> ?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-coreui-dismiss="modal">Close</button>
         <form action="{{ route("product.destroy" , $product->id) }}" method="post" class="d-flex justify-content-center align-items-center m-0">
            @csrf
            @method("delete")
                <button type="submit" class="btn btn-danger text-light">Delete</button>
         </form>
      </div>
    </div>
  </div>
</div>
