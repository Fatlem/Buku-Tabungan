<!-- Footer -->
<footer class="mt-5 py-4 bg-dark text-white">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <h5><i class="fas fa-piggy-bank"></i> Sistem Buku Tabungan</h5>
                <p class="mb-0">El</p>
                <p class="text-muted">Jl. el No. 123, Jakarta</p>
            </div>
            <div class="col-md-6 text-md-end">
                <p class="mb-1"><i class="fas fa-phone"></i> (021) 12345678</p>
                <p class="mb-1"><i class="fas fa-envelope"></i> info@el.ac.id</p>
                <p class="text-muted mb-0">
                    © <?= date('Y') ?> El. All Rights Reserved.
                </p>
            </div>
        </div>
    </div>
</footer>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- DataTables JS (optional) -->
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>

<!-- Custom JS -->
<script>
// Auto-hide alert after 5 seconds
setTimeout(function() {
    $('.alert').fadeOut('slow');
}, 5000);

// Initialize DataTables if exists
$(document).ready(function() {
    if ($('.datatable').length) {
        $('.datatable').DataTable({
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.13.4/i18n/id.json"
            },
            "pageLength": 25
        });
    }
});

// Confirm delete
$('.btn-delete').on('click', function(e) {
    if (!confirm('Yakin ingin menghapus data ini?')) {
        e.preventDefault();
    }
});

// Format Rupiah
function formatRupiah(angka) {
    var number_string = angka.toString().replace(/[^,\d]/g, ''),
        split = number_string.split(','),
        sisa = split[0].length % 3,
        rupiah = split[0].substr(0, sisa),
        ribuan = split[0].substr(sisa).match(/\d{3}/gi);

    if (ribuan) {
        separator = sisa ? '.' : '';
        rupiah += separator + ribuan.join('.');
    }

    rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
    return 'Rp ' + rupiah;
}
</script>
</body>

</html>