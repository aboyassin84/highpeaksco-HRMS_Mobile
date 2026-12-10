window.$ = window.jQuery;
import './3d-character';

// استيراد باقي المكتبات
import './bootstrap';
import Alpine from 'alpinejs';
window.Alpine = Alpine;
Alpine.start();

// تفعيل Select2
$(document).ready(function () {
    $('.select2').select2({
        placeholder: "اختر من القائمة",
        allowClear: true,
        width: '100%' // لجعل القائمة بعرض الحقل
    });
});

// استعادة اللون المحفوظ عند تحميل الصفحة
document.addEventListener('DOMContentLoaded', function () {
    const savedColor = localStorage.getItem('background-color');
    if (savedColor) {
        document.body.style.backgroundColor = savedColor;
    }
});

// حفظ اللون وتغييره عند النقر
document.querySelectorAll('.color-point').forEach(function (item) {
    item.addEventListener('click', function (event) {
        event.preventDefault();
        const color = this.getAttribute('data-color');
        document.body.style.backgroundColor = color;
        localStorage.setItem('background-color', color); // حفظ اللون
    });
});

// تهيئة DataTables
$(document).ready(function () {
    $('#DataTable').DataTable({
        dom: 'Bfrtip',
        buttons: [
            {
                extend: 'print',
                text: '🖨 طباعة',
                className: 'btn btn-info'
            },
        ],
        language: {
            url: '//cdn.datatables.net/plug-ins/1.11.5/i18n/Arabic.json'
        },
        responsive: true,
        paging: true,
        searching: true,
        ordering: true,
        info: true
    });
});

// // تهيئة Toastr
// $(document).ready(function () {
//     // إعدادات Toastr
//     toastr.options = {
//         "closeButton": true,
//         "progressBar": true,
//         "positionClass": "toast-top-right",
//         "showDuration": "300",
//         "hideDuration": "1000",
//         "timeOut": "5000",
//         "extendedTimeOut": "1000",
//         "showEasing": "swing",
//         "hideEasing": "linear",
//         "showMethod": "fadeIn",
//         "hideMethod": "fadeOut"
//     };

// // التحقق من وجود رسائل Laravel وإظهارها باستخدام Toastr
// if (session('success')) toastr.success("{{ session('success') }}");
// if (session('error')) toastr.error("{{ session('error') }}");
// if (session('info')) toastr.info("{{ session('info') }}");
// if (session('warning')) toastr.warning("{{ session('warning') }}");

// });


document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.delete-category').forEach(button => {
        button.addEventListener('click', function () {
            let categoryId = this.getAttribute('data-id');

            Swal.fire({
                title: "هل أنت متأكد من الحذف؟",
                text: "لن يمكنك التراجع عن هذا!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#d33",
                cancelButtonColor: "#3085d6",
                confirmButtonText: "نعم، احذف!",
                cancelButtonText: "إلغاء"
            }).then((result) => {
                if (result.isConfirmed) {
                    let form = document.createElement('form');
                    form.method = "POST";
                    form.action = `/categories/${categoryId}`;
                    form.innerHTML = `
                            @csrf
                            @method('DELETE')
                        `;
                    document.body.appendChild(form);
                    form.submit();
                }
            });
        });
    });
});