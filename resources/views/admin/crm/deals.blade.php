@extends('layouts.app')
@section('title', 'Deals')

@section('content')

<div class="row">
    <main class="col-md-10 ms-sm-auto main-main">
        <div class="container-fluid main-dash">

            <div class="d-flex flex-wrap justify-content-between align-items-center my-3">
                <h2 class="Add-heding mb-2 mb-md-0">Deals</h2>
                <button class="btn btn-primary" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight" id="add-new-deal-btn">
                    Add
                </button>
            </div>

            <div class="table-responsive">
                <table id="myTable" class="display">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Account</th>
                            <th>Contact</th>
                            <th>Stage</th>
                            <th>Amount</th>
                            <th>Close Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="dealList"></tbody>
                </table>
            </div>
        {{-- </div>
    </main>
</div> --}}
<div class="modal fade" id="dealDetailModal" tabindex="-1" aria-labelledby="dealDetailLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content shadow-lg border-0 rounded-4">
      <div class="modal-header  text-white py-3 px-4 rounded-top-4">
        <h4 class="modal-title fw-bold" id="dealDetailLabel">
          <i class="bi bi-briefcase-fill me-2"></i> Deal Details
        </h4>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body p-4">

        <!-- Deal Overview -->
        <div class="mb-4">
          <h3 id="dealName" class="fw-bold text-primary mb-2"></h3>
          <div class="d-flex flex-wrap gap-3 small text-muted">
            <span><i class="bi bi-calendar-event me-1"></i> Close Date: <strong id="dealCloseDate"></strong></span>
            <span><i class="bi bi-person-badge me-1"></i> Owner ID: <strong id="dealOwner"></strong></span>
            <span><i class="bi bi-cash-stack me-1"></i> Amount: ₹<strong id="dealAmount"></strong></span>
          </div>
        </div>

        <!-- Tabs for Sections -->
        <ul class="nav nav-tabs mb-3" id="dealTabs" role="tablist">
          <li class="nav-item" role="presentation">
            <button class="nav-link active" id="deal-tab" data-bs-toggle="tab" data-bs-target="#deal-info" type="button" role="tab">Deal Info</button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link" id="account-tab" data-bs-toggle="tab" data-bs-target="#account-info" type="button" role="tab">Account Info</button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link" id="contact-tab" data-bs-toggle="tab" data-bs-target="#contact-info" type="button" role="tab">Contact Info</button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link" id="stage-tab" data-bs-toggle="tab" data-bs-target="#stage-info" type="button" role="tab">Stage Info</button>
          </li>
        </ul>

        <div class="tab-content">
          <!-- Deal Info -->
          <div class="tab-pane fade show active" id="deal-info" role="tabpanel">
            <div class="row g-3">
              <div class="col-md-6">
                <div class="info-card"><strong>ID:</strong> <span id="dealId"></span></div>
                <div class="info-card"><strong>Amount:</strong> ₹<span id="dealAmount"></span></div>
                <div class="info-card"><strong>Close Date:</strong> <span id="dealCloseDate"></span></div>
              </div>
              <div class="col-md-6">
                <div class="info-card"><strong>Owner ID:</strong> <span id="dealOwner"></span></div>
                <div class="info-card"><strong>Created At:</strong> <span id="dealCreated"></span></div>
                <div class="info-card"><strong>Updated At:</strong> <span id="dealUpdated"></span></div>
              </div>
            </div>
          </div>

          <!-- Account Info -->
          <div class="tab-pane fade" id="account-info" role="tabpanel">
            <div class="row g-3">
              <div class="col-md-6">
                <div class="info-card"><strong>ID:</strong> <span id="accountId"></span></div>
                <div class="info-card"><strong>Name:</strong> <span id="accountName"></span></div>
                <div class="info-card"><strong>Domain:</strong> <span id="accountDomain"></span></div>
                <div class="info-card"><strong>Phone:</strong> <span id="accountPhone"></span></div>
              </div>
              <div class="col-md-6">
                <div class="info-card"><strong>Website:</strong> <span id="accountWebsite"></span></div>
                <div class="info-card"><strong>Billing:</strong> <span id="accountBilling"></span></div>
                <div class="info-card"><strong>Shipping:</strong> <span id="accountShipping"></span></div>
                <div class="info-card"><strong>Owner ID:</strong> <span id="accountOwner"></span></div>
                <div class="info-card"><strong>Created At:</strong> <span id="accountCreated"></span></div>
                <div class="info-card"><strong>Updated At:</strong> <span id="accountUpdated"></span></div>
              </div>
            </div>
          </div>

          <!-- Contact Info -->
          <div class="tab-pane fade" id="contact-info" role="tabpanel">
            <div class="row g-3">
              <div class="col-md-6">
                <div class="info-card"><strong>ID:</strong> <span id="contactId"></span></div>
                <div class="info-card"><strong>First Name:</strong> <span id="contactFirst"></span></div>
                <div class="info-card"><strong>Last Name:</strong> <span id="contactLast"></span></div>
              </div>
              <div class="col-md-6">
                <div class="info-card"><strong>Email:</strong> <span id="contactEmail"></span></div>
                <div class="info-card"><strong>Phone:</strong> <span id="contactPhone"></span></div>
                <div class="info-card"><strong>Title:</strong> <span id="contactTitle"></span></div>
              </div>
            </div>
          </div>

          <!-- Stage Info -->
          <div class="tab-pane fade" id="stage-info" role="tabpanel">
            <div class="row g-3">
              <div class="col-md-6">
                <div class="info-card"><strong>ID:</strong> <span id="stageId"></span></div>
                <div class="info-card"><strong>Name:</strong> <span id="stageName"></span></div>
              </div>
              <div class="col-md-6">
                <div class="info-card"><strong>Order:</strong> <span id="stageOrder"></span></div>
                <div class="info-card"><strong>Created At:</strong> <span id="stageCreated"></span></div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="modal-footer bg-light rounded-bottom-4">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- Offcanvas -->
<div class="offcanvas offcanvas-end offcanvas-size " tabindex="-1" id="offcanvasRight" aria-labelledby="offcanvasRightLabel">
    <div class="offcanvas-header">
        <h5 class="Add-heding" id="offcanvas-body-heading"></h5>
        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body" id="offcanvas-body-content">
        <!-- Dynamic form loads here -->
    </div>
</div>
<style>
  .info-card {
    background: #f8f9fa;
    border: 1px solid #e2e6ea;
    border-radius: 8px;
    padding: 8px 12px;
    font-size: 0.95rem;
  }
    h3#dealName {
        color: #162235 !important;
    }
  .nav-tabs .nav-link.active {
    background-color: #162235;
    color: #fff;
  }
  .nav-tabs .nav-link {
        color: #162235;
    }

  .modal-content {
    transition: all 0.3s ease;
  }

  .deal-details:hover {
    text-decoration: underline;
  }
  .modal-header {
    background-color: #162235 !important;
}
</style>
<script>
$(document).ready(async function() {

    // --------- Fetch form data ----------
    let formData = await callAjax({ formUrl: "{{ route('deals.formData') }}" });

    // --------- Fetch listing ----------
    let listingData = await callAjax({ formUrl: "{{ route('deals.list') }}" });
    appendListing(listingData);

    // --------- Add / Edit / View ----------
    $(document).on('click', '#add-new-deal-btn, .update-deal-btn, .view-deal-btn', function() {
        $('#offcanvas-body-heading').html('Deals');
        let FormAction = "{{ route('deals.add') }}";
        let disabled = false;
        let dataJson = {};
        let submitText = "Add";

        if ($(this).is('.update-deal-btn')) {
            FormAction = "{{ route('deals.edit') }}";
            dataJson = $(this).data('json');
            submitText = "Update";
        }

        if ($(this).is('.view-deal-btn')) {
            dataJson = $(this).data('json');
            disabled = true;
            submitText = "";
        }

        let html = `
            <form id="dealForm" method="POST" action="${FormAction}" enctype="multipart/form-data">
                ${dataJson.id ? `<input type="hidden" name="id" value="${dataJson.id}">` : ''}
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Deal Name</label>
                        <input type="text" name="name" class="form-control" value="${dataJson?.name ?? ''}" ${disabled ? 'disabled' : ''}>

                        </div>
                    <div class="col-md-6 mb-3">
                        <label>Account</label>
                        <select name="account_id" class="form-control" ${disabled ? 'disabled' : ''}>
                            ${formData.accounts.map(a => `<option value="${a.id}" ${a.id == dataJson?.account_id ? 'selected' : ''}>${a.name}</option>`).join('')}
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Contact</label>
                        <select name="contact_id" class="form-control" ${disabled ? 'disabled' : ''}>
                            ${formData.contacts.map(c => `<option value="${c.id}" ${c.id == dataJson?.contact_id ? 'selected' : ''}>${c.first_name} ${c.last_name}</option>`).join('')}
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Stage</label>
                        <select name="stage_id" class="form-control" ${disabled ? 'disabled' : ''}>
                            ${formData.stages.map(s => `<option value="${s.id}" ${s.id == dataJson?.stage_id ? 'selected' : ''}>${s.name}</option>`).join('')}
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Amount</label>
                        <input type="number" name="amount" class="form-control" value="${dataJson?.amount ?? ''}" ${disabled ? 'disabled' : ''} step="0.01">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Close Date</label>
                        <input type="date" name="close_date" class="form-control" value="${dataJson?.close_date ?? ''}" ${disabled ? 'disabled' : ''}>
                    </div>
                </div>
                ${submitText ? `<div class="mt-3 text-end"><button type="submit" class="btn btn-primary">${submitText}</button></div>` : ''}
            </form>
        `;

        $('#offcanvas-body-content').html(html);
    });

    // --------- Delete ----------
    $(document).on('click', '.delete-deal-btn', async function() {
        let dataJson = $(this).data('json');
        if (!confirm(`Are you sure you want to delete "${dataJson.name}"?`)) return;

        await callAjax({
            formUrl: "{{ route('deals.delete') }}",
            method: 'POST',
            formData: jsonToFormData({ id: dataJson.id }),
            notification: { beforeSend: 'Please wait...', success: '-1' },
            trigger: 'form:success'
        });
    });

    // --------- Append Listing ----------
    function appendListing(response) {
        let rows = '';
        if (response.status && response.data.length > 0) {
            $.each(response.data, function(index, item) {
                rows += `
                    <tr>
                        <td>${index + 1}</td>
                        <td> <a href="#" class="deal-details text-decoration-none text-primary fw-semibold"
                                   data-bs-toggle="modal"
                                   data-bs-target="#dealDetailModal"
                                   data-id=${item.id}"
                                   data-name="${item.name}"
                                   data-amount="${item.amount}"
                                   data-close_date="${item.close_date}"
                                   data-owner_id="${item.owner_id}"
                                   data-created_at="${item.created_at}"
                                   data-updated_at="${item.updated_at}"

                                   data-account_id="${item.account.id ?? '-'}"
                                   data-account_name="${item.account.name ?? '-'}"
                                   data-account_domain="${item.account.domain ?? '-'}"
                                   data-account_phone="${item.account.phone ?? '-'}"
                                   data-account_website="${item.account.website ?? '-'}"
                                   data-account_billing="${item.account.billing_address ?? '-'}"
                                   data-account_shipping="${item.account.shipping_address ?? '-'}"
                                   data-account_owner="${item.account.owner_id ?? '-'}"
                                   data-account_created="${item.account.created_at ?? '-'}"
                                   data-account_updated="${item.account.updated_at ?? '-'}"

                                   data-contact_id="${item.contact.id ?? '-'}"
                                   data-contact_first="${item.contact.first_name ?? '-'}"
                                   data-contact_last="${item.contact.last_name ?? '-'}"
                                   data-contact_email="${item.contact.email ?? '-'}"
                                   data-contact_phone="${item.contact.phone ?? '-'}"
                                   data-contact_title="${item.contact.title ?? '-'}"
                                   data-contact_owner="${item.contact.owner_id ?? '-'}"
                                   data-contact_created="${item.contact.created_at ?? '-'}"

                                   data-stage_id="${item.stage.id ?? '-'}"
                                   data-stage_name="${item.stage.name ?? '-'}"
                                   data-stage_order="${item.stage.order ?? '-'}"
                                   data-stage_created="${item.stage.created_at ?? '-'}">
                            ${item.name}
                                </a></td>
                        <td>${item.account.name ?? '-'}</td>
                        <td>${item.contact.phone ?? '-'}</td>
                        <td>${item.stage.name  ?? '-'}</td>
                        <td>${item.amount ?? '-'}</td>
                        <td>${item.close_date ?? '-'}</td>
                        <td>
                            <i class="fa fa-edit me-3 update-deal-btn" data-json='${JSON.stringify(item)}' data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight"></i>
                            <i class="fa fa-eye me-3 view-deal-btn" data-json='${JSON.stringify(item)}' data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight"></i>
                            <i class="fa fa-trash delete-deal-btn" data-json='${JSON.stringify(item)}'></i>
                        </td>
                    </tr>
                `;
            });
        }

        if ($.fn.DataTable.isDataTable('#myTable')) $('#myTable').DataTable().destroy();
        $('#dealList').html(rows);
        $('#myTable').DataTable({ pageLength: 10 });
    }

    // --------- Reload after form success ----------
    $(document).on('form:success', async function() {
        let listingData = await callAjax({ formUrl: "{{ route('deals.list') }}" });
        appendListing(listingData);
    });

    $('.deal-details').on('click', function () {
        // Deal
        $('#dealId').text($(this).data('id'));
        $('#dealName').text($(this).data('name'));
        $('#dealAmount').text(parseFloat($(this).data('amount') || 0).toFixed(2));
        $('#dealCloseDate').text($(this).data('close_date'));
        $('#dealOwner').text($(this).data('owner_id'));
        $('#dealCreated').text($(this).data('created_at'));
        $('#dealUpdated').text($(this).data('updated_at'));

        // Account
        $('#accountId').text($(this).data('account_id'));
        $('#accountName').text($(this).data('account_name'));
        $('#accountDomain').text($(this).data('account_domain'));
        $('#accountPhone').text($(this).data('account_phone'));
        $('#accountWebsite').text($(this).data('account_website'));
        $('#accountBilling').text($(this).data('account_billing'));
        $('#accountShipping').text($(this).data('account_shipping'));
        $('#accountOwner').text($(this).data('account_owner'));
        $('#accountCreated').text($(this).data('account_created'));
        $('#accountUpdated').text($(this).data('account_updated'));

        // Contact
        $('#contactId').text($(this).data('contact_id'));
        $('#contactFirst').text($(this).data('contact_first'));
        $('#contactLast').text($(this).data('contact_last'));
        $('#contactEmail').text($(this).data('contact_email'));
        $('#contactPhone').text($(this).data('contact_phone'));
        $('#contactTitle').text($(this).data('contact_title'));
        $('#contactOwner').text($(this).data('contact_owner'));
        $('#contactCreated').text($(this).data('contact_created'));

        // Stage
        $('#stageId').text($(this).data('stage_id'));
        $('#stageName').text($(this).data('stage_name'));
        $('#stageOrder').text($(this).data('stage_order'));
        $('#stageCreated').text($(this).data('stage_created'));
    });


});
</script>

@endsection
