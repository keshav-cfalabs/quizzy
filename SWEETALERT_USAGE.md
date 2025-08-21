# SweetAlert2 Implementation Guide

This project now uses SweetAlert2 instead of native browser alerts for a better user experience.

## Available Functions

### Basic Notifications
```javascript
import { useNotifications } from './composables/useNotifications';

const { showAlert, showConfirm, showToast, showError, showSuccess, showWarning } = useNotifications();

// Basic alert
showAlert('Title', 'Message text', 'info');

// Confirmation dialog
const result = await showConfirm('Delete Item', 'Are you sure?', 'Yes, delete it!', 'Cancel');
if (result.isConfirmed) {
    // User confirmed
}

// Toast notifications
showSuccess('Operation completed successfully!');
showError('Something went wrong!');
showWarning('Please check your input');
```

### Form Validation Errors
```javascript
// Handle validation errors from backend
const { showValidationErrors, handleFormError } = useNotifications();

// For Inertia.js forms
form.post('/endpoint', {
    onError: () => {
        showError('Failed to save. Please check the form and try again.');
    }
});

// For Axios requests
try {
    await axios.post('/api/endpoint', data);
} catch (error) {
    handleFormError(error); // Automatically handles validation errors
}
```

## Implementation Examples

### Delete Confirmation (Replaced native confirm)
```javascript
// Before (native confirm)
const deleteItem = (item) => {
    if (confirm(`Are you sure you want to delete "${item.name}"?`)) {
        router.delete(`/items/${item.id}`);
    }
};

// After (SweetAlert)
const deleteItem = async (item) => {
    const result = await showConfirm(
        'Delete Item',
        `Are you sure you want to delete "${item.name}"? This action cannot be undone.`,
        'Yes, delete it!',
        'Cancel'
    );
    
    if (result.isConfirmed) {
        router.delete(`/items/${item.id}`);
    }
};
```

### Form Submission with Feedback
```javascript
const submit = () => {
    form.post('/admin/quizzes', {
        onSuccess: () => {
            showSuccess('Quiz created successfully!');
        },
        onError: () => {
            showError('Failed to create quiz. Please check the form and try again.');
        }
    });
};
```

## Features Implemented

1. **Replaced all native alerts** with SweetAlert2
2. **Consistent styling** across the application
3. **Better error handling** for form validation
4. **Toast notifications** for non-blocking feedback
5. **Confirmation dialogs** with custom buttons
6. **Automatic error parsing** from backend responses

## Files Updated

- `resources/js/composables/useNotifications.js` - Enhanced with validation error handling
- `resources/js/Pages/Admin/Quizzes/Index.vue` - Replaced confirm() with SweetAlert
- `resources/js/Pages/Admin/Quizzes/Create.vue` - Added success/error notifications
- `resources/js/Pages/Admin/Quizzes/Edit.vue` - Added success/error notifications
- `resources/js/Pages/Admin/Questions/Create.vue` - Added success/error notifications
- `resources/js/Pages/Admin/Questions/Edit.vue` - Added success/error notifications
- `resources/js/Pages/Auth/Login.vue` - Added error notifications
- `resources/js/Pages/Quizzes/Take.vue` - Enhanced error handling

All native browser dialogs have been replaced with SweetAlert2 for a consistent and professional user experience.