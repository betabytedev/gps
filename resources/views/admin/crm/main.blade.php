@extends('layouts.app')
@section('title', 'CRM Dashboard')

@section('content')

<style>
    div.dt-container .dt-paging .dt-paging-button.current,
    div.dt-container .dt-paging .dt-paging-button.current:hover {
        color: #fff !important;
        background: #132A56 !important;
        font-weight: 700 !important;
    }
</style>

<!-- Main content -->
<div class="row">
    <main class="col-md-10 ms-sm-auto main-main">

        <div class="container-fluid main-dash">

            <div class="d-flex flex-wrap justify-content-between align-items-center my-3">
                <h2 class="Add-heding mb-2 mb-md-0">Task Management</h2>

                <!-- Add Global Button -->
                <button class="btn btn-primary" type="button" data-bs-toggle="modal"
                        data-bs-target="#addCardModal" id="add-new-record-btn">
                    Add
                </button>
            </div>

            <div class="row">
                @foreach($stages as $stage)
                    <div class="col-md-3">
                        <div class="card shadow-sm border-0 mb-4">
                            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                <strong>{{ $stage->name }}</strong>
                                <span class="badge bg-secondary">{{ $stage->cards->count() }}</span>
                            </div>

                            <ul class="list-unstyled p-2 connectedSortable min-vh-50" data-stage="{{ $stage->id }}">
                                @foreach($stage->cards as $card)
                                    <li class="kanban-card mb-2 p-2 rounded shadow-sm bg-white"
                                        data-id="{{ $card->id }}"
                                        data-title="{{ $card->title }}"
                                        data-description="{{ $card->description }}"
                                        data-employee_id="{{ $card->employee_id }}"
                                        data-tags="{{ $card->tags }}"
                                        data-file_path="{{ $card->file_path }}"
                                        data-revenue="{{ $card->revenue }}"
                                        data-stage="{{ $stage->id }}">
                                        <div class="fw-bold">{{ $card->title }}</div>
                                        <div class="fw-bold">{{ $card->deadline_date }}</div>
                                        <div class="text-muted small">👤 {{ $card->employee->name ?? 'Unassigned' }}</div>
                                        @if($card->tags)
                                            <div class="text-info small">🏷️ {{ $card->tags }}</div>
                                        @endif
                                        @if($card->file_path)
                                            <div><a href="{{ asset('storage/app/public/'.$card->file_path) }}" target="_blank">📎 File</a></div>
                                        @endif
                                        <div class="text-success small">₹{{ number_format($card->revenue, 2) }}</div>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endforeach
            </div>

<!-- Global Add/Edit Card Modal -->
<div class="modal fade" id="addCardModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="global-add-card-form" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Add New Card</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <input type="hidden" name="id" id="modal_card_id">
                    <input type="hidden" name="stage_id" id="modal_stage_id">

                    <div class="mb-2">
                        <input type="text" name="title" id="modal_title" class="form-control" placeholder="Task Title..." required>
                    </div>

                    <div class="mb-2">
                        <textarea name="description" id="modal_description" class="form-control" placeholder="Task Description..."></textarea>
                    </div>

                    <div class="mb-2">
                        <select name="employee_id" id="modal_employee_id" class="form-select">
                            <option value="">Assign to Employee</option>
                            @foreach($employees as $emp)
                                <option value="{{ $emp->id }}">{{ $emp->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-2">
                        <input type="text" name="tags" id="modal_tags" class="form-control" placeholder="Tags (comma separated)">
                    </div>

                    <div class="mb-2">
                        <input type="number" name="revenue" id="modal_revenue" class="form-control" placeholder="Expected Revenue">
                    </div>
                    <div class="mb-2">
                        <input type="date" name="deadline_date" id="modal_deadline_date" class="form-control" placeholder="Deadline Date">
                    </div>

                    <div class="mb-2">
                        <input type="file" name="file" id="modal_file" class="form-control">
                    </div>
                </div>

                <div class="modal-footer d-flex justify-content-between">
                                        <button type="submit" class="btn btn-primary flex-grow-1 ms-2" id="save-card-btn">Save</button>
                    <button type="button" class="btn btn-danger d-none flex-grow-1 ms-2" id="delete-card-btn">Delete</button>

                </div>
            </form>
        </div>
    </div>
</div>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>

<script>
$(function() {
    // Drag & Drop
    $(".connectedSortable").sortable({
        connectWith: ".connectedSortable",
        placeholder: "ui-state-highlight",
        update: function(event, ui) {
            if (this === ui.item.parent()[0]) {
                let stageId = $(this).data('stage');
                let cardId = ui.item.data('id');

                $.ajax({
                    url: "{{ route('CRM.updateCard') }}",
                    type: "POST",
                    data: {
                        _token: "{{ csrf_token() }}",
                        id: cardId,
                        stage_id: stageId,
                    },
                    success: function(res) {
                        console.log("Card updated", res);
                        cleanupModal();
                    }
                });
            }
        }
    }).disableSelection();

    // Double-click card -> Edit modal
    $(document).on("dblclick", ".kanban-card", function() {
        let card = $(this);

        $("#modal_card_id").val(card.data("id"));
        $("#modal_stage_id").val(card.data("stage"));
        $("#modal_title").val(card.data("title"));
        $("#modal_description").val(card.data("description"));
        $("#modal_deadline_date").val(card.data("deadline_date"));
        $("#modal_employee_id").val(card.data("employee_id"));
        $("#modal_tags").val(card.data("tags"));
        $("#modal_revenue").val(card.data("revenue"));
        $("#addCardModal .modal-title").text("Edit Card");
        $("#save-card-btn").text("Update");
        $("#delete-card-btn").removeClass("d-none");

        $("#addCardModal").modal("show");
    });

    // Click "Add" button -> Reset modal
    $("#add-new-record-btn").on("click", function() {
        $("#global-add-card-form").trigger("reset");
        $("#modal_card_id").val("");
        $("#modal_stage_id").val("");
        $("#addCardModal .modal-title").text("Add New Card");
        $("#save-card-btn").text("Add");
        $("#delete-card-btn").addClass("d-none");
    });

    // Global Add/Edit Card Form
    $("#global-add-card-form").on("submit", function(e) {
        e.preventDefault();

        let formData = new FormData(this);
        let url = $("#modal_card_id").val()
                  ? "{{ route('CRM.updateCard') }}"
                  : "{{ route('CRM.storeCard') }}";

        $.ajax({
            url: url,
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(res) {
                if(res.success) {
                    $("#addCardModal").modal("hide");
                    location.reload(); // Reload for simplicity
                }
            }
        });
    });

    // Delete Card
    $("#delete-card-btn").on("click", function() {
        let cardId = $("#modal_card_id").val();
        if (!confirm("Are you sure you want to delete this card?")) return;

        $.ajax({
            url: "{{ route('CRM.deleteCard') }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                id: cardId
            },
            success: function(res) {
                if (res.success) {
                    $("#addCardModal").modal("hide");
                    $(`.kanban-card[data-id='${cardId}']`).remove();
                    cleanupModal();
                }
            }
        });
    });

    $('#addCardModal').on('hidden.bs.modal', function () {
        cleanupModal();
    });
});

function cleanupModal() {
    $(".modal-backdrop").remove();
    $("body").removeClass("modal-open");
    $("body").css({"overflow": "", "padding-right": ""});
}
</script>

<style>
.min-vh-50 { min-height: 200px; }
.kanban-card { cursor: move; }
.ui-state-highlight {
    height: 3em;
    background: #f8f9fa;
    border: 2px dashed #007bff;
}
</style>

@endsection
