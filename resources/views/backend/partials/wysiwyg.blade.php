@section('js')
    <script src="{{ asset('backend/tinymce/tinymce.min.js') }}"></script>
    <script>
        tinymce.init({
            language: '{{ App::getLocale() }}',
            selector: '.wysiwyg',
            height: 350,
            toolbar: 'undo redo | styleselect removeformat | bold italic underline | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image | code',
            relative_urls: false,
            menu: {
                file: {title: 'File', items: 'newdocument'},
                table: {title: 'Table', items: 'inserttable tableprops deletetable | cell row column'}
            },
            plugins: [
                'advlist autolink lists link image code table paste'
            ],
            paste_as_text: true,
            file_browser_callback: function(field_name, url, type, win) {
                fileManagerTinyMCE(field_name, url, type, win);
            },
            link_list: '/helper/links',
            image_dimensions: false,
            style_formats: [
                { title: 'Paragraph', block: 'p', classes: '' },
                { title: 'Lead', block: 'p', classes: 'lead' },
                { title: 'Blockquote', block: 'blockquote' },
                { title: 'Header 1', block: 'h1' },
                { title: 'Header 2', block: 'h2' },
                { title: 'Header 3', block: 'h3' },
                { title: 'Header 4', block: 'h4' },
                { title: 'Header 5', block: 'h5' },
                { title: 'Header 6', block: 'h6' }
            ],
        });
    </script>
@append