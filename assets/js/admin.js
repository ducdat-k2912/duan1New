document.addEventListener('DOMContentLoaded', function() {
    // Xác nhận xóa
    const deleteButtons = document.querySelectorAll('.btn-danger');
    deleteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            if (!confirm('Bạn có chắc muốn xóa mục này?')) {
                e.preventDefault();
            }
        });
    });

    // Active menu item
    const navLinks = document.querySelectorAll('.nav-link');
    navLinks.forEach(link => {
        if (link.href === window.location.href) {
            link.classList.add('active');
            link.style.backgroundColor = '#334155';
        }
    });

    // Preview ảnh
    const imageInput = document.querySelector('input[type="file"]');
    if (imageInput) {
        imageInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const preview = document.createElement('img');
                    preview.src = e.target.result;
                    preview.style.maxWidth = '200px';
                    preview.style.borderRadius = '5px';
                    preview.style.marginTop = '10px';
                    const existingPreview = document.querySelector('.image-preview');
                    if (existingPreview) {
                        existingPreview.remove();
                    }
                    imageInput.parentNode.appendChild(preview);
                    preview.classList.add('image-preview');
                };
                reader.readAsDataURL(file);
            }
        });
    }
});