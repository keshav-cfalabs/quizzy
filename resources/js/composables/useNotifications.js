import Swal from 'sweetalert2';

export function useNotifications() {
    const showAlert = (title, text = '', icon = 'info') => {
        return Swal.fire({
            title,
            text,
            icon,
            confirmButtonText: 'OK'
        });
    };

    const showConfirm = (title, text = '', confirmText = 'Yes', cancelText = 'No') => {
        return Swal.fire({
            title,
            text,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: confirmText,
            cancelButtonText: cancelText
        });
    };

    const showToast = (message, icon = 'success') => {
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer);
                toast.addEventListener('mouseleave', Swal.resumeTimer);
            }
        });

        return Toast.fire({
            icon,
            title: message
        });
    };

    const showError = (message) => {
        return showToast(message, 'error');
    };

    const showSuccess = (message) => {
        return showToast(message, 'success');
    };

    const showWarning = (message) => {
        return showToast(message, 'warning');
    };

    const showValidationErrors = (errors) => {
        const errorMessages = Object.values(errors).flat();
        const errorText = errorMessages.join('\n');
        
        return Swal.fire({
            title: 'Validation Error',
            text: errorText,
            icon: 'error',
            confirmButtonText: 'OK'
        });
    };

    const handleFormError = (error) => {
        if (error.response?.data?.errors) {
            showValidationErrors(error.response.data.errors);
        } else if (error.response?.data?.message) {
            showError(error.response.data.message);
        } else {
            showError('An unexpected error occurred. Please try again.');
        }
    };

    return {
        showAlert,
        showConfirm,
        showToast,
        showError,
        showSuccess,
        showWarning,
        showValidationErrors,
        handleFormError
    };
}