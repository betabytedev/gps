 {{--  end offcanvas  --}}
            <!-- Footer -->

            <footer class="text-center">
                <p class="footer-cont m-0">2025, Designed and Developed by <span>Beta Byte Technologies</span></p>
            </footer>

            @include('components.modal')
            @include('components.form')
    </div>
    </main>
    </div>
<script>
    $(document).ready(function () {


        $(document).on('click', '#logout_button', function (e) {
            e.preventDefault();

            $.ajax({
                url: '{{ route('admin.logout') }}',
                type: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                success: function (response) {
                    if (response.status) {
                        toastr.success(response.message || "Logout successfully Redirecting...");
                        setTimeout(() => {
                             const APP_URL = "{{ config('app.url') }}";
                            window.location.href = APP_URL ;
                        }, 300);
                    } else {
                        toastr.error(response.message || "Logout failed.");
                    }
                },
                error: function (xhr) {
                    console.error(xhr.responseText);
                    toastr.error(xhr.responseText);
                }
            });
        });

        // $(document).on('submit', 'form', async function(e) {
        //     e.preventDefault(); // Prevent normal form submission

        //     const customModal = $(this);
        //     const customModalBody = $('#offcanvas-body-content');
        //     const formTag = customModalBody.find('form');

        //     const Action = formTag.attr('action');

        //     // if (!Action) {
        //     //     toastr.warning(`Error: Form Url is ${Action}`);
        //     //     return false;
        //     // }

        //     const formData = new FormData(formTag[0]); // ✅ use the form DOM element directly
        //     console.log(`formDataformData: `,formData)
        //     let SubmitFormAjax = await callAjax({
        //         formUrl: Action,
        //         method: "POST",
        //         content_Type: false, // ✅ do not override content-type
        //         process_Data: false, // ✅ prevent jQuery from processing data
        //         dataType: 'json',
        //         formData: formData,
        //         notification: {
        //             success: `-1`
        //         },
        //         trigger: `form:success`
        //     })
        //     if(SubmitFormAjax.status) {
        //         $('#offcanvasRight').removeClass('show');
        //         $('.offcanvas-backdrop').remove();
        //         $('body').css({
        //             'overflow': '',
        //             'padding-right': ''
        //         });
        //     }
        // });


    });

// Recursive function to add options
function TreeOptions(treedata, prefix = '', $select_parent_id, is_selected_id = 0, self_id = 0) {

    console.log(`is_selected_id ${is_selected_id}` ,treedata)
    for(const tree of treedata) {
        console.log(tree.name)
        $select_parent_id.append(
            $('<option>', {
                value: tree.id,
                text: prefix + '→' + tree.name,
                selected: is_selected_id == tree.id,
                disabled: self_id == tree.id,
            })
        );

        // Recurse if children exist
        if (tree.children && tree.children.length > 0) {
            TreeOptions(tree.children, prefix + `→ ${tree.name} `, $select_parent_id, is_selected_id);
        }
    }
    return $select_parent_id
}

function ConstantsTreeOptions(treedata, prefix = '', $select_parent_id, is_selected_id = null, self_id = null) {
    const statusOptions = Object.keys(treedata).map(key => ({
        id: parseInt(key),
        name: treedata[key]
    }));

    return TreeOptions(statusOptions, prefix = '', $select_parent_id, is_selected_id, self_id)
}

function ConstantsTreeOptionsJson({treedata, prefix = '', is_selected_id = 1, self_id = null}) {

    const statusOptions = Object.keys(treedata).map(key => ({
        id: parseInt(key),
        name: treedata[key]
    }));
    return TreeOptionsJson({treedata: statusOptions, is_selected_id})
}

function TreeOptionsJson({treedata, prefix = '', is_selected_id = null, self_id = null, level = 0, keyname = 'name'}) {
    console.log(`level ${level} :: TreeOptionsJson treedataL `, treedata, `prefix: `, prefix, `is_selected_id: `, is_selected_id)
    const options = [];
    if(level == 0) {
        options.push({
            tag: 'option',
            value: '',
            text: `Select Option`,
        });
    }

    for (const tree of treedata) {
        options.push({
            tag: 'option',
            value: tree.id,
            text: prefix + '→' + tree[keyname],
            selected: is_selected_id == "" ? false : (is_selected_id == 0 &&  tree.id == 0) ? true : is_selected_id == tree.id,
            disabled: self_id == tree.id,
        });

        if (tree.children && tree.children.length > 0) {
            const childOptions = TreeOptionsJson({treedata: tree.children, prefix: prefix + `→ ${tree[keyname]} `, is_selected_id, self_id, level: level+1, keyname});
            options.push(...childOptions);
        }
    }

    return options;
}

function generateForm(nodes, {parent = null, position = 1} = {}) {
    let root = null;
    console.log(`nodes:`,nodes)
    for (const node of nodes) {
        const $el = $(`<${node.tag}>`, {
            method: node.method,
            action: node.action,
            class: node.class,
            for: node.for,
            id: node.id,
            type: node.type,
            text: node.text,
            name: node.name,
            value: node.value,
            selected: node.selected,
            disabled: node.disabled,
            checked: node.checked,
            readonly: node.readonly,
            'data-json': node['data-json'],
            'data-url': node['data-url'],
        });

        // Set the root element if this is the topmost call
        if (!parent) {
            root = $el;
        } else {
            if(position == 1) {
                parent.append($el);
            }else if(position == 2) {
                parent.before($el);
            }
            else if(position == 3) {
                parent.after($el);
            }
        }

        if (node.child && Array.isArray(node.child)) {
            generateForm(node.child, { parent: $el, position: 1}); // Recursively append children
        }
    }
    console.log("parent parent:", parent);
    return root ?? parent;
}

function getCodePart(parts = []) {
    const extractSmartInitials = str => {
        if (!str) return 'XX';

        // Use last "→"-separated part if present, otherwise whole string
        let finalText = str.includes('→')
            ? str.split('→').map(s => s.trim()).filter(Boolean).pop()
            : str.trim();

        // Extract first 2 alphabetic characters
        return finalText.replace(/[^a-z]/gi, '').substring(0, 2).toUpperCase().padEnd(2, 'X');
    };

    const randomDigits = Math.floor(1000 + Math.random() * 9000); // 4-digit random number
    const codeParts = parts.map(extractSmartInitials).join('');
    return `${codeParts}-${randomDigits}`;
}

const vehicle_status = @json(config('admin.vehicle_status'));
const vehicle_type = @json(config('admin.vehicle_type'));
const fuel_type = @json(config('admin.fuel_type'));

function initializeSelect2Local() {
    $('#offcanvas-body-content .select2-local').each(function () {
        const $select = $(this);

        // Avoid re-initializing if already set up
        if (!$select.hasClass('select2-hidden-accessible')) {
            $select.select2({
                placeholder: 'Select or Search',
                allowClear: true,
                dropdownParent: $select.closest('form'), // Or change to any container
                width: '100%'
            });
        }
    });

}

function initializeSelect2Ajax(context = 'body') {
    $(`${context} .select2-ajax`).each(function () {
        const $select = $(this);
        const Action = $select.attr('action');

        // if (!Action || Action === 'undefined') {
        // toastr.warning(`Error: Form URL is ${Action}`);
        // return;
        // }

        // Prevent re-initialization
        if ($select.hasClass('select2-hidden-accessible')) return;

        $select.select2({
        placeholder: 'Search product by name',
        allowClear: true,
        width: '100%',
        ajax: {
            url: Action,
            dataType: 'json',
            delay: 300,
            data: function (params) {
            let dataInfo = $select.attr('data-info');
            if (dataInfo) {
                try {
                dataInfo = JSON.parse(dataInfo);
                } catch (e) {
                console.warn('Invalid data-info JSON');
                dataInfo = null;
                }
            }

            return {
                name: params.term,
                limit: 20,
                ...(dataInfo ? { data_info: dataInfo } : {})
            };
            },
            processResults: function (data) {
            return {
                results: data?.data?.map(item => ({
                id: item.id,
                text: item.name
                })) || []
            };
            },
            cache: true
        }
        });
    });
}




</script>
