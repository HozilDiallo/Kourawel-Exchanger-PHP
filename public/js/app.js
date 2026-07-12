document.addEventListener('DOMContentLoaded', function() {
    setTimeout(function() {
        document.querySelectorAll('.alert-dismissible').forEach(function(el) {
            var bs = new bootstrap.Alert(el);
            setTimeout(function() { bs.close(); }, 5000);
        });
    }, 100);
});
