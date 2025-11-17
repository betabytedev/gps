<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="title" content="@yield('title')">
    <title>
        @yield('title')
    </title>
    <link rel="stylesheet" href="{{ asset('public/front/assets/css/style.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">
    <!-- Head: Toastr CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet"/>
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.1/css/dataTables.dataTables.min.css">
       <!-- Body End: jQuery + Toastr JS -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/2.3.1/js/dataTables.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

    @stack('styles')
</head>

<style>
    nav.col-md-2.d-none.d-lg-block.sidebar{
        padding-bottom: 40px;
    }
    .profile-menu button.btn.btn-secondary.dropdown-toggle {
        background: none;
        border: none;
    }

    {{--  .header img {
    height: 40px;
    border-radius: 20px;
    object-fit: cover;
}  --}} #myTable {}

    table.dataTable.stripe>tbody>tr:nth-child(odd)>*,
    table.dataTable.display>tbody>tr:nth-child(odd)>* {
        /* box-shadow: inset 0 0 0 9999px rgba(0, 0, 0, 0.023); */
        box-shadow: inset 0 0 0 9999px rgb(255 255 255);
    }

    table.dataTable.stripe>tbody>tr>*,
    table.dataTable.display>tbody>tr>* {
        padding: 15px;
    }
    .select2-container {
    width: 100% !important
}

.select2-container .select2-selection--single {
    border: 1px solid var(--bs-border-color);
    height: calc(1.5em + .9rem + 2px);
    background-color: var(--bs-body-bg);
    outline: 0
}

.select2-container .select2-selection--single .select2-selection__rendered {
    line-height: 36px;
    padding-left: 12px;
    color: var(--bs-body-color)
}

.select2-container .select2-selection--single .select2-selection__arrow {
    height: 34px;
    width: 34px;
    right: 3px
}

.select2-container .select2-selection--single .select2-selection__arrow b {
    border-color: var(--bs-secondary-color) transparent transparent transparent;
    border-width: 6px 6px 0 6px
}

.select2-container--open .select2-selection--single .select2-selection__arrow b {
    border-color: transparent transparent var(--bs-secondary-color) transparent !important;
    border-width: 0 6px 6px 6px !important
}

.select2-results__option {
    padding: 6px 12px
}

.select2-dropdown {
    border: 1px solid var(--bs-border-color);
    -webkit-box-shadow: var(--bs-box-shadow);
    box-shadow: var(--bs-box-shadow);
    background-color: var(--bs-body-bg);
    z-index: 1056
}

.select2-results__options::-webkit-scrollbar {
    -webkit-appearance: none
}

.select2-results__options::-webkit-scrollbar:vertical {
    width: 5px;
    margin-right: 5px
}

.select2-results__options::-webkit-scrollbar:horizontal {
    height: 5px
}

.select2-results__options::-webkit-scrollbar-thumb {
    background-color: rgba(var(--bs-dark-rgb), .2);
    border-radius: 10px;
    margin-right: 5px;
    border: none
}

.select2-results__options::-webkit-scrollbar-track {
    border-radius: 10px;
    background-color: transparent
}

.select2-results__options::-webkit-scrollbar-corner {
    background-color: transparent
}

.select2-container--default .select2-results__option--selected {
    background-color: var(--bs-secondary-bg-subtle)
}

.select2-container--default .select2-search--dropdown {
    padding: 10px;
    background-color: var(--bs-body-bg)
}

.select2-container--default .select2-search--dropdown .select2-search__field {
    outline: 0;
    border: 1px solid var(--bs-border-color);
    background-color: var(--bs-body-bg);
    color: var(--bs-body-color);
    border-radius: var(--bs-border-radius)
}

.select2-container--default .select2-results__option--highlighted[aria-selected] {
    background-color: #346ee0
}

.select2-container--default .select2-results__option[aria-selected=true] {
    background-color: var(--bs-body-bg);
    color: var(--bs-dark)
}

.select2-container--default .select2-results__option[aria-selected=true]:hover {
    background-color: #346ee0;
    color: #fff
}

.select2-container--default .select2-selection--multiple .select2-selection__choice__display {
    padding-left: 36px;
    padding-right: 5px
}

.select2-container--default .select2-selection--single .select2-selection__arrow {
    right: 1px;
    left: auto
}

.select2-container .select2-selection--multiple {
    min-height: calc(1.5em + .9rem + 2px);
    border: 1px solid var(--bs-border-color) !important;
    background-color: var(--bs-body-bg)
}

.select2-container .select2-selection--multiple .select2-selection__rendered {
    padding: 1px 4px
}

.select2-container .select2-selection--multiple .select2-search__field {
    border: 0;
    color: var(--bs-body-color)
}

.select2-container .select2-selection--multiple .select2-selection__choice {
    background-color: #346ee0;
    border: none;
    color: #fff;
    border-radius: 3px;
    padding: 0 7px 0 0;
    margin-top: 6px
}

.select2-container .select2-selection--multiple .select2-selection__choice__remove {
    color: #fff;
    margin-right: 7px;
    border-color: #487de3;
    padding: 0 8px
}

.select2-container .select2-selection--multiple .select2-selection__choice__remove:hover {
    color: #fff;
    background-color: #346ee0
}

.select2-container .select2-search--inline .select2-search__field {
    margin-top: 7px;
    font-family: var(--bs-font-sans-serif)
}

.select2-container .select2-search textarea::-webkit-input-placeholder {
    color: var(--bs-secondary-color)
}

.select2-container .select2-search textarea::-moz-placeholder {
    color: var(--bs-secondary-color)
}

.select2-container .select2-search textarea:-ms-input-placeholder {
    color: var(--bs-secondary-color)
}

.select2-container .select2-search textarea::-ms-input-placeholder {
    color: var(--bs-secondary-color)
}

.select2-container .select2-search textarea::placeholder {
    color: var(--bs-secondary-color)
}

[dir=rtl] .select2-container--open .select2-dropdown {
    left: auto;
    right: 0
}

[data-simplebar] {
    position: relative;
    -webkit-box-orient: vertical;
    -webkit-box-direction: normal;
    -ms-flex-direction: column;
    flex-direction: column;
    -ms-flex-wrap: wrap;
    flex-wrap: wrap;
    -webkit-box-pack: start;
    -ms-flex-pack: start;
    justify-content: flex-start;
    -ms-flex-line-pack: start;
    align-content: flex-start;
    -webkit-box-align: start;
    -ms-flex-align: start;
    align-items: flex-start
}
</style>

<script>
const AdminConfig = @json(config('admin'));

function jsonToFormData(dataJson) {
    const formData = new FormData();

    for (const key in dataJson) {
        if (dataJson.hasOwnProperty(key)) {
            formData.append(key, dataJson[key]);
        }
    }
    return formData

}
async function callAjax({
    formUrl = null,
    content_Type = false,    // for FormData
    process_Data = false,    // for FormData
    method = "POST",
    dataType = 'json',
    formData = {},
    page = 1,
    notification = {},
    trigger = ''
}) {
    // if (!formUrl) {
    //     toastr.warning(`Url is ${formUrl}`);
    //     return false;
    // }
    return new Promise((resolve, reject) => {
        $.ajax({
            url: formUrl,
            type: method,
            data: formData,
            contentType: content_Type,
            processData: process_Data,
            dataType: dataType,
            beforeSend: function () {
                if (notification?.beforeSend) {
                    $(document).find('#toast-container').remove();
                    toastr.info(notification.beforeSend);
                }
            },
            success: function (response) {
                if (notification?.success) {
                    $(document).find('#toast-container').remove();
                    if (response.status) {
                        toastr.success(notification.success == -1 ? response.message : notification.success);
                        
                    } else {
                        toastr.warning(notification.success == -1 ? response.message : notification.success);
                    }
                }
                if(trigger != '') {
                    $(document).trigger(trigger, [response]);
                }
                resolve(response);
            },
            error: function (xhr) {
                let ErrorMessage = 'Error: ';
                if (xhr.responseJSON && xhr.responseJSON.errors) {
                    Object.entries(xhr.responseJSON.errors).forEach(([field, messages]) => {
                        messages.forEach(message => {
                            ErrorMessage += `${message}, `;
                        });
                    });
                }
                toastr.error(ErrorMessage || 'Error while submitting form!');
                reject(xhr);
            },
            complete: function () {
                if (notification?.complete) {
                    $(document).find('#toast-container').remove();
                    toastr.success(notification.complete);
                }
            }
        });
    });
}


</script>
<body>

        @include('layouts.header')
        @include('layouts.sidebar')
        @yield('content')
        @include('layouts.footer')





    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>



    <script>

        // $(document).on('click', function (event) {
        //     const $offcanvas = $('#offcanvasRight');
        //     const $mobileSidebar = $('#mobileSidebar');
        //     const $target = $(event.target);

        //     if ((
        //         $offcanvas.hasClass('show') &&                          // Check if it's visible
        //         !$offcanvas.is($target) &&                              // Not the offcanvas itself
        //         $offcanvas.has($target).length === 0                    // Not a child of offcanvas
        //     ) || (
        //         $mobileSidebar.hasClass('show') &&                          // Check if it's visible
        //         !$mobileSidebar.is($target) &&                              // Not the offcanvas itself
        //         $mobileSidebar.has($target).length === 0                    // Not a child of offcanvas
        //     )) {
        //         // Perform your action here
        //         if ($('.offcanvas-backdrop').length > 0) {
        //             $('.offcanvas-backdrop').remove()
        //         }
        //         // Example: Hide it (for custom offcanvas)
        //         // $offcanvas.removeClass('show');

        //         // For Bootstrap's offcanvas, trigger hide
        //         const bsOffcanvas = bootstrap.Offcanvas.getInstance($offcanvas[0]);
        //         if (bsOffcanvas) {
        //             bsOffcanvas.hide(); // Proper way to hide Bootstrap offcanvas
        //         }
        //     }
        // });

        document.querySelectorAll('[data-bs-toggle="custom-dropdown"]').forEach(toggle => {
            toggle.addEventListener('click', function(e) {
                e.preventDefault();
                const submenu = this.nextElementSibling;
                submenu.classList.toggle('show');
            });
        });
    </script>


    <script>

        let table = new DataTable('#myTable');
    </script>
    @stack('scripts')

</body>

</html>
