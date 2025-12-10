<!-- Vendor JS -->
<script src="<?=base_url('assets/js/vendors.min.js') ?>"></script>
<script src="<?=base_url('assets/js/pages/chat-popup.js') ?>"></script>
<script src="<?=base_url('assets/icons/feather-icons/feather.min.js') ?>"></script>

<script src="<?=base_url('assets/vendor_components/apexcharts-bundle/dist/apexcharts.js') ?>"></script>
<script src="<?=base_url('assets/vendor_components/moment/min/moment.min.js') ?>"></script>
<script src="<?=base_url('assets/vendor_components/fullcalendar/fullcalendar.js') ?>"></script>

<!-- EduAdmin App -->
<script src="<?=base_url('assets/js/template.js') ?>"></script>
<script src="<?=base_url('assets/js/pages/dashboard.js') ?>"></script>
<script src="<?=base_url('assets/js/pages/calendar.js') ?>"></script>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php if ($this->session->flashdata('success')) : ?>
<script>
    Swal.fire({
        icon: 'success',
        title: 'Berhasil',
        text: '<?= $this->session->flashdata("success") ?>',
        timer: 3000,
        showConfirmButton: false
    });
</script>
<?php endif; ?>

<script>
    // Global Logout Confirmation
    $(document).on('click', '#btnLogout, .logout-link', function(e) {
        e.preventDefault();
        var href = '<?= base_url('auth/logout') ?>';
        Swal.fire({
            title: 'Konfirmasi Logout',
            text: "Apakah Anda yakin ingin keluar?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, Keluar!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = href;
            }
        })
    });
</script>
