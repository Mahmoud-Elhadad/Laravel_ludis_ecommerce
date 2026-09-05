<!-- Modal -->
<div class="modal fade" id="staticBackdrop{{ $cart_product->id }}" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="staticBackdropLabel">Delete product</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        Are you sure to delete <span class="text-danger">({{ $cart_product->product->product_name }})</span> ?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
         <div  class="d-flex justify-content-center align-items-center m-0">


                <button cart_id = "{{ $cart_product->id }}" class="btn btn-danger text-light rm_cart">Delete</button>
         </div>
      </div>
    </div>
  </div>
</div>
