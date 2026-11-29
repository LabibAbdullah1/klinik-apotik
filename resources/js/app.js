import './bootstrap';
import Alpine from 'alpinejs';
import Swal from 'sweetalert2';

window.Alpine = Alpine;
Alpine.start();

window.Swal = Swal;

// Global Rose Medical Themed SweetAlert Toast Helper
window.medicalToast = (type, title, message = '') => {
    return Swal.fire({
        toast: true,
        position: 'top-end',
        icon: type,
        title: title,
        text: message,
        showConfirmButton: false,
        timer: 4000,
        timerProgressBar: true,
        customClass: {
            popup: 'medical-toast-popup rounded-2xl shadow-xl border border-rose-100 font-sans',
        },
        background: '#FFFFFF',
        color: '#4C0519',
        iconColor: type === 'success' ? '#10B981' : (type === 'warning' ? '#F59E0B' : '#E11D48'),
    });
};

// Global Rose Medical Themed Confirmation Dialog Helper
window.medicalConfirm = (title, text, confirmButtonText = 'Ya, Lanjutkan', cancelButtonText = 'Batal') => {
    return Swal.fire({
        title: title,
        text: text,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#E11D48',
        cancelButtonColor: '#6B7280',
        confirmButtonText: confirmButtonText,
        cancelButtonText: cancelButtonText,
        reverseButtons: true,
        customClass: {
            popup: 'rounded-2xl border border-rose-100 p-6 shadow-2xl font-sans',
            title: 'text-xl font-bold text-rose-950 font-sans',
            htmlContainer: 'text-sm text-slate-600 font-sans',
            confirmButton: 'px-5 py-2.5 rounded-xl font-medium bg-rose-600 hover:bg-rose-700 text-white shadow-sm transition',
            cancelButton: 'px-5 py-2.5 rounded-xl font-medium bg-slate-100 hover:bg-slate-200 text-slate-700 transition mr-2',
        },
        buttonsStyling: false,
    });
};
