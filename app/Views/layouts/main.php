<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">

<head>
    <?= $this->include('layouts/header') ?>
</head>

<body class="vertical-layout vertical-menu-collapsible page-header-dark vertical-modern-menu preload-transitions">

    <!-- Konten Utama -->
    <div class="app-content content">
        <div class="content-wrapper">
            <div class="content-body">
                <?= $this->renderSection('content') ?>
            </div>
        </div>
    </div>

    <!-- Footer dan script -->
    <?= $this->include('layouts/footer') ?>
    <?= $this->renderSection('custom_js') ?>
    <script>
        document.querySelectorAll('.form-hapus').forEach(form => {
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                Swal.fire({
                    title: 'Yakin ingin menghapus?',
                    text: 'Data tidak dapat dikembalikan!',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    </script>

</body>

</html>