<!-- Vendor js -->
<script src="\swam\assets\js\vendor.min.js"></script>

<script src="\swam\assets\libs\jquery-knob\jquery.knob.min.js"></script>
<script src="\swam\assets\libs\peity\jquery.peity.min.js"></script>

<!-- Plugins js -->
<script src="\swam\assets\libs\dropzone\dropzone.min.js"></script>

<!-- Init js-->
<script src="\swam\assets\js\pages\form-fileuploads.init.js"></script>
<!-- Sweet Alerts js -->
<script src="\swam\assets\libs\sweetalert2\sweetalert2.min.js"></script>

<!-- Sweet alert init js-->
<script src="\swam\assets\js\pages\sweet-alerts.init.js"></script>

<!-- Sparkline charts -->
<script src="\swam\assets\libs\jquery-sparkline\jquery.sparkline.min.js"></script>
<!-- Modal-Effect -->
<script src="\swam\assets\libs\custombox\custombox.min.js"></script>
<!-- init js -->
<script src="\swam\assets\js\pages\dashboard-1.init.js"></script>
<script src="\swam\assets\js\pages\form-advanced.init.js"></script>

<!-- App js -->
<script src="\swam\assets\js\app.min.js"></script>

<!-- plugin js -->
<script src="\swam\assets\libs\moment\moment.min.js"></script>
<script src="\swam\assets\libs\jquery-ui\jquery-ui.min.js"></script>
<!-- <script src="\swam\assets\libs\fullcalendar\fullcalendar.min.js"></script> -->

<!-- Calendar init -->
<!-- <script src="\swam\assets\js\pages\calendar.init.js"></script> -->

<!-- Plugins Js -->
<script src="\swam\assets\libs\bootstrap-tagsinput\bootstrap-tagsinput.min.js"></script>
<script src="\swam\assets\libs\switchery\switchery.min.js"></script>
<script src="\swam\assets\libs\multiselect\jquery.multi-select.js"></script>
<script src="\swam\assets\libs\jquery-quicksearch\jquery.quicksearch.min.js"></script>
<script src="\swam\assets\libs\select2\select2.min.js"></script>
<script src="\swam\assets\libs\bootstrap-select\bootstrap-select.min.js"></script>
<script src="\swam\assets\libs\bootstrap-touchspin\jquery.bootstrap-touchspin.min.js"></script>
<script src="\swam\assets\libs\jquery-mask-plugin\jquery.mask.min.js"></script>


<!-- third party js -->
<script src="\swam\assets\libs\datatables\jquery.dataTables.min.js"></script>
<script src="\swam\assets\libs\datatables\dataTables.bootstrap4.js"></script>
<script src="\swam\assets\libs\datatables\dataTables.responsive.min.js"></script>
<script src="\swam\assets\libs\datatables\responsive.bootstrap4.min.js"></script>
<script src="\swam\assets\libs\datatables\dataTables.buttons.min.js"></script>
<script src="\swam\assets\libs\datatables\buttons.bootstrap4.min.js"></script>
<script src="\swam\assets\libs\datatables\buttons.html5.min.js"></script>
<script src="\swam\assets\libs\datatables\buttons.flash.min.js"></script>
<script src="\swam\assets\libs\datatables\buttons.print.min.js"></script>
<script src="\swam\assets\libs\datatables\dataTables.keyTable.min.js"></script>
<script src="\swam\assets\libs\datatables\dataTables.select.min.js"></script>
<script src="\swam\assets\libs\pdfmake\pdfmake.min.js"></script>
<script src="\swam\assets\libs\pdfmake\vfs_fonts.js"></script>
<!-- third party js ends -->

<!-- Datatables init -->
<script src="\swam\assets\js\pages\datatables.init.js"></script>

<script>

    window.start_load = function () {
        $('body').prepend('<button class="btn btn-primary" id="preloader2" type="button" disabled=""><span class="spinner-border spinner-border-sm mr-1" role="status" aria-hidden="true"></span>Loading...</button>')
    }
    window.end_load = function () {
        $('#preloader2').fadeOut('fast', function () {
            $(this).remove();
        })
    }
    window.uni_modal = function ($title = '', $url = '', $size = "") {
        // start_load()
        $.ajax({
            url: $url,
            error: err => {
                console.log()
                alert("An error occured")
            },
            success: function (resp) {
                if (resp) {
                    $('#uni_modal .modal-title').html($title)
                    $('#uni_modal .modal-body').html(resp)
                    if ($size != '') {
                        $('#uni_modal .modal-dialog').addClass($size)
                    } else {
                        $('#uni_modal .modal-dialog').removeAttr("class").addClass("modal-dialog modal-md")
                    }
                    $('#uni_modal').modal({
                        show: true,
                        backdrop: 'static',
                        keyboard: false,
                        focus: true
                    })
                    // end_load()
                }
            }
        })
    }

    window.uni_modal = function ($title = '', $url = '', $size = "") {
        start_load()
        $.ajax({
            url: $url,
            error: err => {
                console.log()
                alert("An error occured")
            },
            success: function (resp) {
                if (resp) {
                    $('#uni_modal .modal-title').html($title)
                    $('#uni_modal .modal-body').html(resp)
                    if ($size != '') {
                        $('#uni_modal .modal-dialog').addClass($size)
                    } else {
                        $('#uni_modal .modal-dialog').removeAttr("class").addClass("modal-dialog modal-md")
                    }
                    $('#uni_modal').modal({
                        show: true,
                        backdrop: 'static',
                        keyboard: false,
                        focus: true
                    })
                    end_load()
                }
            }
        })
    }

    window._conf = function ($msg = '', $func = '', $params = []) {
        $('#confirm_modal #confirm').attr('onclick', $func + "(" + $params.join(',') + ")")
        $('#confirm_modal .modal-body').html($msg)
        $('#confirm_modal').modal('show')
    }
</script>