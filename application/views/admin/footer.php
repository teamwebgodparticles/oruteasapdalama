<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="<?= base_url(); ?>assets/admin/vendor/apexcharts/apexcharts.min.js"></script>
<script src="<?= base_url(); ?>assets/admin/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="<?= base_url(); ?>assets/admin/vendor/chart.js/chart.min.js"></script>
<script src="<?= base_url(); ?>assets/admin/vendor/echarts/echarts.min.js"></script>
<script src="<?= base_url(); ?>assets/admin/vendor/quill/quill.min.js"></script>
<script src="<?= base_url(); ?>assets/admin/vendor/simple-datatables/simple-datatables.js"></script>
<script src="<?= base_url(); ?>assets/admin/vendor/tinymce/tinymce.min.js"></script>
<script src="<?= base_url(); ?>assets/admin/vendor/php-email-form/validate.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script src="<?= base_url(); ?>assets/admin/js/main.js"></script>
<script src="<?= base_url(); ?>assets/admin/js/custom.js"></script>

<script>
    $(document).ready(function() {
        toastr.options = {
            "closeButton": true,
            "debug": false,
            "newestOnTop": false,
            "progressBar": false,
            "positionClass": "toast-top-right",
            "preventDuplicates": false,
            "onclick": null,
            "showDuration": "300",
            "hideDuration": "1000",
            "timeOut": "5000",
            "extendedTimeOut": "1000",
            "showEasing": "swing",
            "hideEasing": "linear",
            "showMethod": "fadeIn",
            "hideMethod": "fadeOut",
        };

        <?php if ($this->session->flashdata('success')): ?>
            toastr.success("<?= $this->session->flashdata('success') ?>", "Success!");
        <?php endif; ?>

        <?php if ($this->session->flashdata('error')): ?>
            toastr.error("<?= $this->session->flashdata('error') ?>", "Error!");
        <?php endif; ?>

        <?php if ($this->session->flashdata('warning')): ?>
            toastr.warning("<?= $this->session->flashdata('warning') ?>", "Warning!");
        <?php endif; ?>

        <?php if ($this->session->flashdata('info')): ?>
            toastr.info("<?= $this->session->flashdata('info') ?>", "Help!");
        <?php endif; ?>
        var forms = document.querySelectorAll('.needs-validation');
        Array.prototype.slice.call(forms).forEach(function(form) {
            form.addEventListener('submit', function(event) {
                if (!form.checkValidity()) {
                    event.preventDefault();
                    event.stopPropagation();
                }
                form.classList.add('was-validated');
            }, false);
        });
    });

    document.addEventListener("DOMContentLoaded", () => {
        function getCurrentPageSegment() {
            const path = window.location.pathname;
            const segments = path.split('/').filter(s => s);
            if (segments.length >= 2 && segments[segments.length - 2] === 'admin') {
                return segments[segments.length - 1];
            }
            return segments[segments.length - 1] || 'dashboard';
        }

        const currentPage = getCurrentPageSegment();
        const sidebarLinks = document.querySelectorAll('#sidebar-nav .nav-link');

        sidebarLinks.forEach(link => {
            link.classList.add('collapsed');
            link.classList.remove('active');
            const linkPage = link.getAttribute('data-page');
            if (linkPage === currentPage) {
                link.classList.remove('collapsed');
                link.classList.add('active-red');
            }
        });
    });
</script>

<script>
    $(document).ready(function() {
        $('.attendance-toggle').on('change', function() {
            const toggleButton = $(this);
            const bookingId = toggleButton.data('booking-id');
            const participantId = toggleButton.data('participant-id');
            const isPresent = toggleButton.is(':checked') ? 1 : 0;
            const label = toggleButton.next('.form-check-label');
            label.text(isPresent ? 'Present' : 'Absent');
            $.ajax({
                url: '<?= base_url('admin/mark_attendance'); ?>',
                type: 'POST',
                dataType: 'json',
                data: {
                    booking_id: bookingId,
                    participant_id: participantId,
                    is_present: isPresent,
                    <?= $this->security->get_csrf_token_name(); ?>: '<?= $this->security->get_csrf_hash(); ?>' // CSRF token
                },
                success: function(response) {
                    if (response.status === 'success') {
                        toastr.success(response.message);
                    } else {
                        toastr.error(response.message);
                        toggleButton.prop('checked', !isPresent);
                        label.text(!isPresent ? 'Present' : 'Absent');
                    }
                },
                error: function(xhr, status, error) {
                    toastr.error('An error occurred: ' + error);
                    toggleButton.prop('checked', !isPresent);
                    label.text(!isPresent ? 'Present' : 'Absent');
                    console.error("AJAX Error: ", status, error, xhr.responseText);
                }
            });
        });
    });
</script>
<script>
    document.addEventListener('click', function(e) {
        const btn = e.target.closest('.send-ticket-btn');
        if (!btn) return;
        const bookingId = btn.dataset.id;
        btn.disabled = true;
        btn.innerHTML = 'Sending...';
        fetch(`<?= base_url('admin/direct_booking/resend-ticket/'); ?>${bookingId}`, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(res => res.json())
            .then(data => {
                if (data.status) {
                    alert('✅ Ticket email sent successfully');
                } else {
                    alert('❌ ' + data.message);
                }
            })
            .catch(() => {
                alert('❌ Something went wrong');
            })
            .finally(() => {
                btn.disabled = false;
                btn.innerHTML = '<i class="bi bi-envelope"></i>';
            });
    });
</script>
<script>
    $(document).on('click', '.editCalendar', function() {
        let id = $(this).data('id');

        $.post("<?= base_url('admin/calendar/get_calendar_row'); ?>", {
            id: id
        }, function(res) {
            let d = JSON.parse(res);

            $('#cal_id').val(d.id);
            $('#episode').val(d.episode);
            $('#event_date').val(d.event_date);
            $('#day').val(d.day);
            $('#topic').val(d.topic);
            $('#event_type').val(d.event_type);
            $('#booking_link').val(d.booking_link);
            $('#status').val(d.status);

            $('#calendarModal').modal('show');
        });
    });

    $('#calendarForm').submit(function(e) {
        e.preventDefault();

        $.post("<?= base_url('admin/calendar/update_ajax'); ?>", $(this).serialize(), function() {
            location.reload();
        });
    });
</script>

<script>
    var markAttendanceUrl = "<?= base_url('admin/attendance/mark_attendance'); ?>";
</script>

<script src="<?= base_url(); ?>assets/admin/js/attendance.js"></script>

<script>
    var BASE_URL = "<?= base_url(); ?>";
</script>

<script src="<?= base_url('assets/admin/js/user-management.js'); ?>"></script>
<script src="<?= base_url('assets/admin/js/ots-user-management.js'); ?>"></script>
<script>
    if (document.getElementById('searchOnlyTable')) {
        new simpleDatatables.DataTable('#searchOnlyTable', {
            paging: false,
            sortable: false,
            labels: {
                placeholder: 'Search products...',
                noRows: 'No products found'
            }
        });
    }
</script>
</body>

</html>