// External JS libraries
import * as bootstrap from 'bootstrap';
import Swal from 'sweetalert2';

window.bootstrap = bootstrap;
window.Swal = Swal;


// Show a confirmation dialog before deleting a conference
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.delete-form').forEach((form) => {
        form.addEventListener('submit', (event) => {
            event.preventDefault();

            Swal.fire({
                title: form.dataset.title,
                text: form.dataset.text,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: form.dataset.confirm,
                cancelButtonText: form.dataset.cancel,
                confirmButtonColor: '#dc3545',
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
});