{{-- SweetAlert2 + AJAX form handler (used on pages that have a website form) --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('assets/js/avenir-forms.js') }}"></script>
{{-- messages after a normal (non-JavaScript) form post --}}
@if (session('form_success'))
<script>
    Swal.fire({ icon: 'success', title: 'Thank You!', text: @json(session('form_success')), confirmButtonColor: '#6B2E55' });
</script>
@elseif ($errors->any())
<script>
    Swal.fire({ icon: 'error', title: 'Please check the form', html: @json('<ul style="text-align:left;margin:0;padding-left:1.2em"><li>' . implode('</li><li>', array_map('e', $errors->all())) . '</li></ul>'), confirmButtonColor: '#6B2E55' });
</script>
@endif
