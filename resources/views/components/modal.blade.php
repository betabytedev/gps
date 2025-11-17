<style>
    .modal-info {
    border-radius: 20px !important;
    color: #fff !important;
    background: #0dcaf0 !important;
    border: none !important;
}

.modal-info-secondary {
    border: none !important;
    border-radius: 20px !important;
}
.modal-footer, .modal-header {
    border: none !important;
}
{{--  add category  --}}

{{--  div#customModalBody form {
    display: flex;
    justify-content: space-around;
    flex-wrap: wrap;
    row-gap: 5px;
}  --}}
div#customModalBody {
    padding: 20px 5px;
}
.category_name_class input, select {
    border: 1px solid #beb9b9;
    padding: 4px;
    border-radius: 3px;
    color: #636363;
    text-transform: unset;
}
{{--  #category_name_id::before {
    content: " ✖";
    color: red;
    font-size: 16px;
    margin-left: 8px;
    cursor: pointer;
    padding: 0px 6px;
    font-size: 20px;
}  --}}
div#category_name_id {
    font-size: 18px;
    text-transform: capitalize;
    color: #585858;
}



</style>



<!-- Modal -->
<div class="modal fade" id="customModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="customModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="customModalTitle">Modal Title</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div id="customModalBody" class="modal-body">
        {{--  Custom Modal Body Content  --}}
      </div>
      <div id="customModalFooter" class="modal-footer">
        <button id="customModalCloseButton" type="button" class="btn btn-secondary modal-info-secondary" data-bs-dismiss="modal">Close</button>
        <button id="customModalSubmitButton" type="submit" class="btn btn-primary modal-info">Submit</button>
      </div>
    </div>
  </div>
</div>

<script>
    $(document).ready(function () {
        $(document).on('click', '#customModalSubmitButton', function(e) {
          const customModalBody = $('#customModalBody');
          const formTag = customModalBody.find('form');

          formTag.trigger('submit'); // This will call the form's jQuery submit handler
        })
        $('#customModal').on('hidden.bs.modal', function () {
        $('#customModalSubmitButton')
            .text('Submit')
            .removeClass('btn-danger')
            .addClass('btn-primary')
            .off('click'); // Remove any bound click handlers
        });

    })

</script>
