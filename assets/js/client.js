document.addEventListener('DOMContentLoaded', function() {
    const commentForm = document.querySelector('#comment-form');
    if (commentForm) {
        commentForm.addEventListener('submit', function(e) {
            const content = document.querySelector('#comment-content').value.trim();
            if (content.length < 5) {
                e.preventDefault();
                alert('Bình luận phải từ 5 ký tự');
            }
        });
    }
});