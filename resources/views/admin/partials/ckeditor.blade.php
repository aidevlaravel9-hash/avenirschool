{{-- CKEditor 5 for every <textarea class="rich-editor"> on the page --}}
<script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>
<script>
    document.querySelectorAll('textarea.rich-editor').forEach(function (el) {
        ClassicEditor.create(el, {
            toolbar: ['heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', '|',
                      'blockQuote', 'insertTable', 'mediaEmbed', '|', 'undo', 'redo']
        }).catch(function (error) { console.error(error); });
    });
</script>
